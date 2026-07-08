<?php

namespace App\Console\Commands;

use App\Models\BusinessSector;
use App\Models\CompanyProfile;
use App\Models\Portofolio;
use App\Models\Subsidiary;
use App\Models\TeamMember;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('cleanup:orphaned-files')]
#[Description('Hapus file di storage/public yang tidak lagi direferensi di database')]
class CleanupOrphanedFiles extends Command
{
    public function handle()
    {
        $referenced = collect();

        TeamMember::whereNotNull('photo_path')->each(fn ($m) => $referenced->push($m->photo_path));

        Portofolio::whereNotNull('image_path')->each(fn ($m) => $referenced->push($m->image_path));

        CompanyProfile::whereNotNull('logo_path')->each(fn ($m) => $referenced->push($m->logo_path));
        CompanyProfile::whereNotNull('hero_image_path')->each(fn ($m) => $referenced->push($m->hero_image_path));
        CompanyProfile::whereNotNull('about_image_path')->each(fn ($m) => $referenced->push($m->about_image_path));

        Subsidiary::whereNotNull('logo_path')->each(fn ($m) => $referenced->push($m->logo_path));

        BusinessSector::whereNotNull('image_path')->each(fn ($m) => $referenced->push($m->image_path));
        BusinessSector::whereNotNull('icon_path')->each(fn ($m) => $referenced->push($m->icon_path));

        $referenced = $referenced->unique()->values();

        $disk = Storage::disk('public');
        $deleted = 0;
        $freed = 0;

        foreach ($disk->allFiles() as $file) {
            if (str_starts_with(basename($file), '.')) {
                continue;
            }

            if (! $referenced->contains($file)) {
                $size = $disk->size($file);
                $disk->delete($file);
                $this->line("  <fg=red>✕</> {$file} (<fg=yellow>{$this->formatBytes($size)}</>)");
                $deleted++;
                $freed += $size;
            }
        }

        if ($deleted === 0) {
            $this->info(' Tidak ada file orphan ditemukan.');
        } else {
            $this->newLine();
            $this->info(" <fg=green>✓</> {$deleted} file orphan dihapus ({$this->formatBytes($freed)} dibebaskan).");
        }
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1).' '.$units[$i];
    }
}
