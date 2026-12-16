<?php

namespace App\Services;

use App\Models\ChapterPresident;
use App\Models\LeadershipCategory;
use App\Models\LeadershipOfficer;
use App\Models\LeadershipTerm;
use Illuminate\Database\DatabaseManager;
use Illuminate\Support\Collection;
use RuntimeException;

class LeadershipStructure
{
    public function __construct(private readonly DatabaseManager $database) {}

    public function syncRegionalDirector(LeadershipOfficer $officer): void
    {
        $categoryName = $officer->category()->value('name');

        if (! $categoryName || ! str_contains(strtolower($categoryName), 'regional director') || blank($officer->region)) {
            return;
        }

        $profile = $officer->profile()->first();

        if (! $profile) {
            return;
        }

        ChapterPresident::query()->updateOrCreate(
            [
                'leadership_term_id' => $officer->leadership_term_id,
                'region' => $officer->region,
                'chapter_name' => $officer->region.' Regional Director',
            ],
            [
                'president_name' => $profile->full_name,
                'photo_path' => $profile->photo_path,
                'is_regional_lead' => true,
                'is_published' => $officer->is_visible,
                'sort_order' => $officer->sort_order,
            ],
        );
    }

    public function validateOfficer(LeadershipOfficer $officer): void
    {
        if ($officer->parent_id !== null && $officer->parent_id === $officer->getKey()) {
            throw new RuntimeException('An officer cannot be their own parent.');
        }

        if (! $officer->officer_profile_id) {
            throw new RuntimeException('An appointment must reference an officer profile.');
        }

        $category = LeadershipCategory::query()->find($officer->leadership_category_id);
        if (! $category || (int) $category->leadership_term_id !== (int) $officer->leadership_term_id) {
            throw new RuntimeException('The officer category must belong to the same leadership term.');
        }

        if (! $officer->parent_id) {
            return;
        }

        $parent = LeadershipOfficer::query()->find($officer->parent_id);
        if (! $parent || (int) $parent->leadership_term_id !== (int) $officer->leadership_term_id) {
            throw new RuntimeException('The parent officer must belong to the same leadership term.');
        }

        $visited = [$officer->getKey() => true];
        while ($parent) {
            if (isset($visited[$parent->getKey()])) {
                throw new RuntimeException('Circular parent relationships are not allowed.');
            }

            $visited[$parent->getKey()] = true;
            $parent = $parent->parent_id ? LeadershipOfficer::query()->find($parent->parent_id) : null;
        }
    }

    public function publish(LeadershipTerm $term): LeadershipTerm
    {
        return $this->database->transaction(function () use ($term): LeadershipTerm {
            LeadershipTerm::query()
                ->whereKeyNot($term->getKey())
                ->where('status', 'published')
                ->update(['status' => 'archived']);

            $term->forceFill(['status' => 'published', 'published_at' => now()])->save();

            return $term->refresh();
        });
    }

    public function duplicate(LeadershipTerm $source): LeadershipTerm
    {
        return $this->database->transaction(function () use ($source): LeadershipTerm {
            $source->load(['categories.officers']);
            $term = $source->replicate(['published_at']);
            $term->name = $source->name.' Copy';
            $term->status = 'draft';
            $term->published_at = null;
            $term->save();

            $categoryMap = [];
            foreach ($source->categories as $category) {
                $copy = $category->replicate();
                $copy->leadership_term_id = $term->getKey();
                $copy->save();
                $categoryMap[$category->getKey()] = $copy->getKey();
            }

            $officerMap = [];
            foreach ($source->officers as $officer) {
                $copy = $officer->replicate();
                $copy->leadership_term_id = $term->getKey();
                $copy->leadership_category_id = $categoryMap[$officer->leadership_category_id];
                $copy->parent_id = null;
                $copy->saveQuietly();
                $officerMap[$officer->getKey()] = $copy->getKey();
            }

            foreach ($source->officers as $officer) {
                if ($officer->parent_id) {
                    LeadershipOfficer::query()->whereKey($officerMap[$officer->getKey()])->update([
                        'parent_id' => $officerMap[$officer->parent_id],
                    ]);
                }
            }

            return $term;
        });
    }

    public function importChapterPresidents(LeadershipTerm $source, LeadershipTerm $destination): int
    {
        return $this->database->transaction(function () use ($source, $destination): int {
            $records = $source->chapterPresidents()->get();

            foreach ($records as $record) {
                $copy = $record->replicate();
                $copy->leadership_term_id = $destination->getKey();
                $copy->save();
            }

            return $records->count();
        });
    }

    /**
     * @return Collection<int, LeadershipOfficer>
     */
    public function descendants(LeadershipOfficer $officer): Collection
    {
        $children = $officer->children()->get();

        return $children->concat($children->flatMap(fn (LeadershipOfficer $child): Collection => $this->descendants($child)));
    }

    /**
     * @return Collection<int, LeadershipTerm>
     */
    public function availableTerms(): Collection
    {
        return LeadershipTerm::query()
            ->whereIn('status', ['published', 'archived'])
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->get();
    }

    public function publicTerm(?int $termId = null): ?LeadershipTerm
    {
        return LeadershipTerm::query()
            ->whereIn('status', ['published', 'archived'])
            ->when($termId, fn ($query) => $query->whereKey($termId), fn ($query) => $query->where('status', 'published'))
            ->with([
                'categories.officers' => fn ($query) => $query
                    ->where('is_visible', true)
                    ->whereHas('profile', fn ($profileQuery) => $profileQuery->where('is_visible', true)),
                'categories.officers.profile',
                'categories.officers.parent',
                'categories.officers.category',
            ])
            ->first();
    }

    public function publishedTerm(): ?LeadershipTerm
    {
        return $this->publicTerm();
    }
}
