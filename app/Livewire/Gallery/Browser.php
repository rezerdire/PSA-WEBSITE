<?php

namespace App\Livewire\Gallery;

use App\Models\GalleryAlbum;
use App\Models\GalleryDay;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Browser extends Component
{
    use WithPagination;

    public ?int $albumId = null;

    public ?string $year = null;

    public ?int $dayId = null;

    public ?int $categoryId = null;

    #[Url(as: 'photo')]
    public ?int $activePhotoId = null;

    public function updatedAlbumId(): void
    {
        $this->dayId = null;
        $this->categoryId = null;

        if ($this->albumId) {
            $albumYear = GalleryAlbum::query()->whereKey($this->albumId)->value('year');
            $this->year = $albumYear ? (string) $albumYear : null;
        }

        $this->resetPage();
    }

    public function updatedYear(): void
    {
        if ($this->year && $this->albumId) {
            $albumYear = GalleryAlbum::query()->whereKey($this->albumId)->value('year');

            if ((string) $albumYear !== (string) $this->year) {
                $this->albumId = null;
                $this->dayId = null;
                $this->categoryId = null;
            }
        }

        $this->resetPage();
    }

    public function updatedDayId(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->albumId = null;
        $this->year = null;
        $this->dayId = null;
        $this->categoryId = null;
        $this->resetPage();
    }

    public function openPhoto(int $photoId): void
    {
        $this->activePhotoId = $this->photoQuery()->whereKey($photoId)->value('id');
    }

    public function closePhoto(): void
    {
        $this->activePhotoId = null;
    }

    public function nextPhoto(): void
    {
        $ids = $this->photoQuery()->pluck('id')->values();
        $index = $ids->search($this->activePhotoId);
        $this->activePhotoId = $index !== false ? ($ids->get($index + 1) ?: $ids->first()) : $ids->first();
    }

    public function previousPhoto(): void
    {
        $ids = $this->photoQuery()->pluck('id')->values();
        $index = $ids->search($this->activePhotoId);
        $this->activePhotoId = $index !== false ? ($ids->get($index - 1) ?: $ids->last()) : $ids->last();
    }

    public function render()
    {
        $albums = GalleryAlbum::query()
            ->published()
            ->with('coverPhoto')
            ->withCount('photos')
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();
        $selectedAlbum = $this->albumId ? $albums->firstWhere('id', $this->albumId) : null;
        $days = $selectedAlbum
            ? GalleryDay::query()->where('gallery_album_id', $selectedAlbum->id)->orderBy('sort_order')->orderBy('name')->get()
            : collect();
        $categories = $selectedAlbum
            ? $selectedAlbum->categories()->get()
            : collect();
        $years = GalleryAlbum::query()->published()->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year');
        $photos = $this->photoQuery()->with(['day', 'category'])->paginate(24);
        $activePhoto = $this->activePhotoId
            ? GalleryPhoto::query()->with('album')->find($this->activePhotoId)
            : null;

        return view('livewire.gallery.browser', compact('albums', 'selectedAlbum', 'years', 'days', 'categories', 'photos', 'activePhoto'));
    }

    private function photoQuery(): Builder
    {
        return GalleryPhoto::query()
            ->whereHas('album', fn (Builder $query): Builder => $query->published())
            ->when($this->albumId, fn (Builder $query): Builder => $query->where('gallery_album_id', $this->albumId))
            ->when($this->year, fn (Builder $query): Builder => $query->whereHas('album', fn (Builder $album): Builder => $album->where('year', $this->year)))
            ->when($this->dayId, fn (Builder $query): Builder => $query->where('gallery_day_id', $this->dayId))
            ->when($this->categoryId, fn (Builder $query): Builder => $query->where('gallery_category_id', $this->categoryId))
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
