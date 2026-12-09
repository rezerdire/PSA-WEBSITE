<?php

namespace App\Livewire\Admin\Events;

use App\Models\Event;
use App\Services\EventPosterStorage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class ManageEvents extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $editingId = null;

    public string $title = '';

    public string $category = '';

    public string $description = '';

    public string $eventDate = '';

    public string $deadline = '';

    public string $location = '';

    public string $ctaLabel = '';

    public string $ctaUrl = '';

    public string $posterAlt = '';

    public bool $featured = false;

    public int $sortOrder = 0;

    public string $status = 'draft';

    public $poster = null;

    public function mount(): void
    {
        Gate::authorize('viewAny', Event::class);
    }

    public function edit(int $id): void
    {
        $event = Event::findOrFail($id);
        Gate::authorize('update', $event);
        $this->resetValidation();
        $this->editingId = $event->id;
        $this->title = $event->title;
        $this->category = $event->category;
        $this->description = $event->description ?? '';
        $this->eventDate = $event->event_date?->format('Y-m-d') ?? '';
        $this->deadline = $event->deadline?->format('Y-m-d') ?? '';
        $this->location = $event->location ?? '';
        $this->ctaLabel = $event->cta_label ?? '';
        $this->ctaUrl = $event->cta_url ?? '';
        $this->posterAlt = $event->poster_alt ?? '';
        $this->featured = $event->is_featured;
        $this->sortOrder = $event->sort_order;
        $this->status = $event->status;
        $this->poster = null;
    }

    public function clearForm(): void
    {
        $this->reset(['editingId', 'title', 'category', 'description', 'eventDate', 'deadline', 'location', 'ctaLabel', 'ctaUrl', 'posterAlt', 'featured', 'sortOrder', 'status', 'poster']);
        $this->resetValidation();
    }

    public function save(EventPosterStorage $posters): void
    {
        $event = $this->editingId ? Event::findOrFail($this->editingId) : new Event;
        Gate::authorize($event->exists ? 'update' : 'create', $event->exists ? $event : Event::class);
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'eventDate' => ['nullable', 'date_format:Y-m-d'],
            'deadline' => ['nullable', 'date_format:Y-m-d'],
            'location' => ['nullable', 'string', 'max:255'],
            'ctaLabel' => ['nullable', 'required_with:ctaUrl', 'string', 'max:80'],
            'ctaUrl' => ['nullable', 'required_with:ctaLabel', 'url:http,https', 'max:2048'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'posterAlt' => [($this->poster || $event->poster_path) ? 'required' : 'nullable', 'string', 'max:255'],
            'featured' => ['boolean'],
            'sortOrder' => ['required', 'integer', 'between:-100000,100000'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ]);
        $newPoster = null;
        $oldPoster = [$event->poster_path, $event->poster_display_path];
        if ($this->poster) {
            try {
                $newPoster = $posters->store($this->poster);
            } catch (\InvalidArgumentException $exception) {
                $this->addError('poster', $exception->getMessage());

                return;
            }
        }
        try {
            $event->fill([
                'title' => trim($this->title), 'category' => trim($this->category),
                'description' => $this->description ?: null, 'event_date' => $this->eventDate ?: null,
                'deadline' => $this->deadline ?: null, 'location' => $this->location ?: null,
                'cta_label' => $this->ctaLabel ?: null, 'cta_url' => $this->ctaUrl ?: null,
                'poster_alt' => ($this->poster || $event->poster_path) ? $this->posterAlt : null,
                'is_featured' => $this->featured, 'sort_order' => $this->sortOrder, 'status' => $this->status,
                ...($newPoster ?? []),
            ])->save();
        } catch (\Throwable $exception) {
            if ($newPoster) {
                $posters->delete($newPoster['poster_path'], $newPoster['poster_display_path']);
            }
            throw $exception;
        }
        if ($newPoster) {
            $posters->delete(...$oldPoster);
        }
        $this->clearForm();
        session()->flash('message', 'Event saved.');
    }

    public function setStatus(int $id, string $status): void
    {
        $event = Event::findOrFail($id);
        Gate::authorize('update', $event);
        validator(['status' => $status], ['status' => ['required', Rule::in(['draft', 'published', 'archived'])]])->validate();
        $event->update(['status' => $status]);
        if ($this->editingId === $event->id) {
            $this->status = $status;
        }
        session()->flash('message', 'Event status updated.');
    }

    public function delete(int $id, EventPosterStorage $posters): void
    {
        $event = Event::findOrFail($id);
        Gate::authorize('delete', $event);
        $paths = [$event->poster_path, $event->poster_display_path];
        $event->delete();
        $posters->delete(...$paths);
        if ($this->editingId === $id) {
            $this->clearForm();
        }
        session()->flash('message', 'Event deleted.');
    }

    public function render()
    {
        Gate::authorize('viewAny', Event::class);

        return view('livewire.admin.events.manage-events', [
            'events' => Event::query()->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')->get(),
            'editingEvent' => $this->editingId ? Event::find($this->editingId) : null,
        ]);
    }
}
