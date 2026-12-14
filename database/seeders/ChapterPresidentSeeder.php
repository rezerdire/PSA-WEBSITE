<?php

namespace Database\Seeders;

use App\Models\ChapterPresident;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use SplFileInfo;

class ChapterPresidentSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $members = [
            ['region' => 'Luzon', 'chapter_name' => 'Luzon Regional Director', 'president_name' => 'Clement Arthur S. Torio, MD', 'is_regional_lead' => true, 'directory' => 'luzon/luzon-chapter-president'],
            ['region' => 'Luzon', 'chapter_name' => 'Baguio-Benguet Mountain Province', 'president_name' => 'Margarette Aiza M. Belvis, MD', 'directory' => 'luzon/baguio-benguet-mountain-province'],
            ['region' => 'Luzon', 'chapter_name' => 'Bataan-Olongapo-Zambales', 'president_name' => 'Sheryl F. Jalaidi, MD', 'directory' => 'luzon/zambales'],
            ['region' => 'Luzon', 'chapter_name' => 'Bicol', 'president_name' => 'Noelle Frances T. Ursua, MD', 'directory' => 'luzon/bicol'],
            ['region' => 'Luzon', 'chapter_name' => 'Bulacan', 'president_name' => 'Antonio Lorenzo F. Muñoz, MD', 'directory' => 'luzon/bulacan'],
            ['region' => 'Luzon', 'chapter_name' => 'La Union', 'president_name' => 'Melanie O. Liclican, MD', 'directory' => 'luzon/la-union'],
            ['region' => 'Luzon', 'chapter_name' => 'Northeastern Luzon', 'president_name' => 'Xati M. Talattag, MD', 'directory' => 'luzon/northeast-luzon'],
            ['region' => 'Luzon', 'chapter_name' => 'Northwestern Luzon', 'president_name' => 'Emily D. Balagso, MD', 'directory' => 'luzon/northwest-luzon'],
            ['region' => 'Luzon', 'chapter_name' => 'Nueva Ecija', 'president_name' => 'Ralph Robie B. Oreiro, MD', 'directory' => 'luzon/nueva-ecija'],
            ['region' => 'Luzon', 'chapter_name' => 'Pampanga', 'president_name' => 'Felix Emmanuel Z. Gutierrez, MD', 'directory' => 'luzon/pampanga'],
            ['region' => 'Luzon', 'chapter_name' => 'Pangasinan North Luzon', 'president_name' => 'Katrina Ann N. Bauzon, MD', 'directory' => 'luzon/pangasinan'],
            ['region' => 'Luzon', 'chapter_name' => 'Southern Cagayan Valley', 'president_name' => 'Evna Jagto-Blazado, MD', 'directory' => 'luzon/cagayan-valley'],
            ['region' => 'Luzon', 'chapter_name' => 'Southern Tagalog', 'president_name' => 'Jonart C. Villanueva, MD', 'directory' => 'luzon/southern-tagalog'],
            ['region' => 'Luzon', 'chapter_name' => 'Tarlac', 'president_name' => 'Napoleon S. Laya, MD', 'directory' => 'luzon/tarlac'],
            ['region' => 'Visayas', 'chapter_name' => 'Visayas Regional Director', 'president_name' => 'Rex L. Cañete, MD', 'is_regional_lead' => true, 'directory' => 'visayas/visayas-chapter-president'],
            ['region' => 'Visayas', 'chapter_name' => 'Cebu Central Visayas', 'president_name' => 'Maria Rhodora L. Chan, MD', 'directory' => 'visayas/cebu-central-visayas'],
            ['region' => 'Visayas', 'chapter_name' => 'Eastern Visayas', 'president_name' => 'Bonifacio C. De Guzman Jr., MD', 'directory' => 'visayas/eastern-visayas'],
            ['region' => 'Visayas', 'chapter_name' => 'Iloilo-Panay', 'president_name' => 'Joann E. Malata-Castillon, MD', 'directory' => 'visayas/iloilo-panay'],
            ['region' => 'Visayas', 'chapter_name' => 'Negros Occidental', 'president_name' => 'Ric Santiago C. Deloso III, MD', 'directory' => 'visayas/negros-occidental'],
            ['region' => 'Mindanao', 'chapter_name' => 'Mindanao Regional Director', 'president_name' => 'Miriam Elaine A. Tiblani, MD', 'is_regional_lead' => true, 'directory' => 'mindanao/regional-director-president-mindanao'],
            ['region' => 'Mindanao', 'chapter_name' => 'Bukidnon', 'president_name' => 'James C. Postrero, MD', 'directory' => 'mindanao/bukidnon'],
            ['region' => 'Mindanao', 'chapter_name' => 'Caraga', 'president_name' => 'Lorjane Suson Boter, MD', 'directory' => 'mindanao/caraga'],
            ['region' => 'Mindanao', 'chapter_name' => 'Lanao del Norte', 'president_name' => 'Lawrence I. Chabon, MD', 'directory' => 'mindanao/lanao'],
            ['region' => 'Mindanao', 'chapter_name' => 'Northern Mindanao', 'president_name' => 'Cherryl Y. Abapo, MD', 'directory' => 'mindanao/northern-mindanao'],
            ['region' => 'Mindanao', 'chapter_name' => 'SOCCSKSARGEN', 'president_name' => 'Ralph Philip M. Anislag, MD', 'directory' => 'mindanao/socsksargen'],
            ['region' => 'Mindanao', 'chapter_name' => 'Southern Mindanao', 'president_name' => 'Mark Gil T. Dela Cruz, MD', 'directory' => 'mindanao/southern-mindanao'],
            ['region' => 'Mindanao', 'chapter_name' => 'Western Mindanao', 'president_name' => 'Eldonn S. Lubguban, MD', 'directory' => 'mindanao/western-mindanao'],
        ];

        foreach ($members as $member) {
            $this->store($member);
        }
    }

    /**
     * @param  array{region: string, chapter_name: string, president_name: string, is_regional_lead?: bool, directory: ?string}  $member
     */
    private function store(array $member): void
    {
        $image = $member['directory']
            ? collect(File::allFiles(storage_path('app/public/chapters/presidents/'.$member['directory'])))
                ->filter(fn (SplFileInfo $file): bool => in_array(
                    strtolower($file->getExtension()),
                    ['avif', 'jpeg', 'jpg', 'png', 'webp'],
                    true
                ))
                ->sortBy(fn (SplFileInfo $file): string => strtolower($file->getFilename()))
                ->first()
            : null;

        $photoPath = $image
            ? 'chapters/presidents/'.$member['directory'].'/'.$image->getFilename()
            : null;

        ChapterPresident::query()->updateOrCreate(
            ['region' => $member['region'], 'chapter_name' => $member['chapter_name']],
            [
                'president_name' => $member['president_name'],
                'photo_path' => $photoPath,
                'is_regional_lead' => $member['is_regional_lead'] ?? false,
                'is_published' => true,
                'sort_order' => 0,
            ]
        );
    }
}
