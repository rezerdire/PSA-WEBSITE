<?php

namespace App\Http\Controllers;

use App\Models\ChapterPresident;
use App\Services\LeadershipStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChapterPresidentController extends Controller
{
    public function __invoke(Request $request, LeadershipStructure $structure): View
    {
        $term = $structure->publicTerm($request->integer('term') ?: null) ?? $structure->publishedTerm();

        if (Schema::hasTable('chapter_presidents') && ChapterPresident::query()->exists()) {
            $regions = $this->databaseRegions($term?->id);
        } else {
            $regions = $this->filesystemRegions();
        }

        return view('pages.chapter-presidents', [
            'term' => $term,
            'terms' => $structure->availableTerms(),
            'regions' => $regions,
        ]);
    }

    /**
     * @return array<int, array{name: string, leader: ?array, chapters: array<int, array>}>
     */
    private function databaseRegions(?int $termId): array
    {
        $presidents = ChapterPresident::query()
            ->where('leadership_term_id', $termId)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('region');

        return collect(['Luzon', 'Visayas', 'Mindanao'])
            ->map(function (string $region) use ($presidents): array {
                $records = $presidents->get($region, collect());
                $leader = $records->firstWhere('is_regional_lead', true);

                return [
                    'name' => $region,
                    'leader' => $leader ? $this->databaseProfile($leader) : null,
                    'chapters' => $records
                        ->reject(fn (ChapterPresident $record): bool => $record->is_regional_lead)
                        ->map(fn (ChapterPresident $record): array => $this->databaseProfile($record))
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn (array $region): bool => $region['leader'] || $region['chapters'] !== [])
            ->values()
            ->all();
    }

    /**
     * @return array{chapter_name: string, president_name: string, image_url: ?string}
     */
    private function databaseProfile(ChapterPresident $record): array
    {
        return [
            'chapter_name' => $record->chapter_name,
            'president_name' => $record->president_name,
            'image_url' => $record->photo_path ? Storage::disk('public')->url($record->photo_path) : null,
        ];
    }

    /**
     * @return array<int, array{name: string, leader: ?array, chapters: array<int, array>}
     */
    private function filesystemRegions(): array
    {
        return collect(['Luzon', 'Visayas', 'Mindanao'])->map(function (string $region): array {
            $regionPath = storage_path('app/public/chapters/presidents/'.Str::lower($region));
            $directories = is_dir($regionPath) ? collect(File::directories($regionPath)) : collect();
            $rosterDirectory = $directories->first(
                fn (string $path): bool => Str::contains(Str::lower(basename($path)), 'roster')
            );
            $chapterDirectories = $rosterDirectory
                ? collect(File::directories($rosterDirectory))
                : $directories;

            $leaderDirectory = $directories->first(
                fn (string $path): bool => Str::contains(Str::lower(basename($path)), ['president', 'regional-director'])
            );

            return [
                'name' => $region,
                'leader' => $leaderDirectory ? $this->chapter($leaderDirectory) : null,
                'chapters' => $chapterDirectories
                    ->reject(function (string $path): bool {
                        $folderName = Str::lower(basename($path));

                        return Str::contains($folderName, ['president', 'regional-director']);
                    })
                    ->sortBy(fn (string $path): string => Str::lower(basename($path)))
                    ->map(fn (string $path): array => $this->chapter($path))
                    ->values()
                    ->all(),
            ];
        })->filter(fn (array $region): bool => $region['leader'] || $region['chapters'] !== [])->values()->all();

    }

    /**
     * @return array{chapter_name: string, president_name: ?string, image_url: ?string}
     */
    private function chapter(string $path): array
    {
        $image = collect(File::allFiles($path))
            ->filter(fn (\SplFileInfo $file): bool => in_array(
                Str::lower($file->getExtension()),
                ['avif', 'jpeg', 'jpg', 'png', 'webp'],
                true
            ))
            ->sortBy(fn (\SplFileInfo $file): string => Str::lower($file->getFilename()))
            ->first();

        $presidentName = $image
            ? Str::of($image->getBasename('.'.$image->getExtension()))
                ->replace(['-', '_'], ' ')
                ->replace('Canete', 'Cañete')
                ->squish()
                ->title()
                ->toString()
            : null;

        if ($presidentName && Str::contains(Str::lower($presidentName), ['chapter president', 'president', 'photo', 'profile'])) {
            $presidentName = null;
        }

        $storageRoot = str_replace('\\', '/', storage_path('app/public'));
        $imagePath = $image ? ltrim(Str::after(str_replace('\\', '/', $image->getPathname()), $storageRoot), '/') : null;

        return [
            'chapter_name' => basename($path),
            'president_name' => $presidentName,
            'image_url' => $imagePath ? Storage::disk('public')->url($imagePath) : null,
        ];
    }
}
