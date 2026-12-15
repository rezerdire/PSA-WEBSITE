<?php

namespace App\Livewire;

use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class EventHighlights extends Component
{
    use WithPagination;

    public int $limit = 6;

    public bool $archive = false;

    #[Url(as: 'highlight')]
    public ?int $selectedVideoId = null;

    public function mount(int $limit = 6, bool $archive = false): void
    {
        $this->limit = $limit;
        $this->archive = $archive;
        $this->selectedVideoId ??= $this->videoQuery()->value('id');
    }

    public function selectVideo(int $eventId): void
    {
        $this->selectedVideoId = $this->videoQuery()->whereKey($eventId)->value('id');
    }

    public function render(): View
    {
        $videos = $this->archive
            ? $this->videoQuery()->paginate(12)
            : $this->videoQuery()->limit($this->limit)->get();
        $selected = $this->videoQuery()->when($this->selectedVideoId, fn (Builder $query): Builder => $query->whereKey($this->selectedVideoId))->first()
            ?? $videos->first();

        return view('livewire.event-highlights', compact('videos', 'selected'));
    }

    private function videoQuery(): Builder
    {
        return Event::query()
            ->published()
            ->whereNotNull('video_path')
            ->orderByDesc('is_featured')
            ->orderByDesc('event_date')
            ->orderByDesc('id');
    }
}
