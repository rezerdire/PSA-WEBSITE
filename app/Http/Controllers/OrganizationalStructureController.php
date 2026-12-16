<?php

namespace App\Http\Controllers;

use App\Services\LeadershipStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrganizationalStructureController extends Controller
{
    public function __invoke(Request $request, LeadershipStructure $structure): View
    {
        $term = $structure->publicTerm($request->integer('term') ?: null) ?? $structure->publishedTerm();
        $categories = $term?->categories->map(function ($category) use ($term): array {
            $children = $category->officers->groupBy('parent_id');

            $build = function ($officer) use (&$build, $children, $term): array {
                $profile = $officer->profile;
                $visibleItems = function (?array $items, bool $sectionVisible): array {
                    return $sectionVisible
                        ? collect($items ?? [])->filter(fn (array $item): bool => $item['is_visible'] ?? true)->values()->all()
                        : [];
                };
                $sections = [
                    'education_and_training' => $visibleItems($profile->education_and_training, $profile->education_is_visible),
                    'professional_experience' => $visibleItems($profile->professional_experience, $profile->experience_is_visible),
                    'certifications' => $visibleItems($profile->certifications, $profile->certifications_are_visible),
                    'awards' => $visibleItems($profile->awards, $profile->awards_are_visible),
                    'publications' => $visibleItems($profile->publications, $profile->publications_are_visible),
                    'memberships' => $visibleItems($profile->memberships, $profile->memberships_are_visible),
                ];

                return [
                    'id' => $officer->id,
                    'full_name' => $profile->full_name,
                    'credentials' => $profile->credentials,
                    'position' => $officer->position,
                    'region' => $officer->region,
                    'specialization' => $profile->specialization,
                    'affiliation' => $profile->affiliation,
                    'biography' => $profile->biography,
                    'photo_url' => $profile->photo_path ? Storage::disk('public')->url($profile->photo_path) : null,
                    'leadership_term' => $term->name,
                    'sections' => $sections,
                    'children' => $children->get($officer->id, collect())->map(fn ($child): array => $build($child))->values()->all(),
                ];
            };

            return [
                'name' => $category->name,
                'officers' => $children->get(null, collect())->map(fn ($officer): array => $build($officer))->values()->all(),
            ];
        }) ?? collect();

        return view('pages.organizational-structure', [
            'term' => $term,
            'terms' => $structure->availableTerms(),
            'categories' => $categories,
        ]);
    }
}
