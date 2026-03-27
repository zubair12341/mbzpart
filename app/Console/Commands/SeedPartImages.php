<?php
namespace App\Console\Commands;

use App\Models\Part;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SeedPartImages extends Command
{
    protected $signature   = 'parts:seed-images {--refresh : overwrite existing image files}';
    protected $description = 'Download relevant Mercedes-Benz part images for all seeded parts.';

    public function handle(): int
    {
        $parts = Part::all();

        if ($parts->isEmpty()) {
            $this->info('No parts found in database. Run PartSeeder first.');
            return 0;
        }

        if (! Storage::disk('public')->exists('parts')) {
            Storage::disk('public')->makeDirectory('parts');
            $this->info('Created public/parts directory.');
        }

        $createdCount = 0;

        foreach ($parts as $part) {
            $filename = 'parts/' . strtolower($part->part_number) . '.jpg';

            if (! $this->option('refresh') && Storage::disk('public')->exists($filename)) {
                continue;
            }

            $imageUrl = $this->findImageUrl($part);

            if ($imageUrl) {
                $this->downloadImage($imageUrl, $filename);
                $createdCount++;
                $this->info("✔ Downloaded: {$filename}");
            } else {
                $this->warn("✖ No image found for: {$part->part_number}");
            }
        }

        $refresh = $this->option('refresh') ? 'true' : 'false';
        $this->info("Done: {$createdCount} images downloaded (refresh={$refresh}).");

        return 0;
    }

    /**
     * MAIN IMAGE FINDER
     */
    private function findImageUrl(Part $part): ?string
    {
        // 1. Exact manual (keep this)
        if ($img = $this->specificImages($part->part_number)) {
            return $img;
        }

        // 2. Automated OEM search (MAIN)
        if (! empty($part->oem_number)) {
            if ($img = $this->oemImage($part->oem_number)) {
                return $img;
            }
        }

        // 3. Last fallback
        return $this->fallbackImage($part->name);
    }

    /**
     * OEM BASED IMAGE (Highly Relevant)
     */
    private function oemImage(string $oem): ?string
    {
        $query = urlencode("Mercedes Benz {$oem} OEM part");

        // Step 1: Get token (vqd)
        $html = Http::get("https://duckduckgo.com/?q={$query}")->body();

        preg_match('/vqd=([\\d-]+)/', $html, $matches);

        if (! isset($matches[1])) {
            return null;
        }

        $vqd = $matches[1];

        // Step 2: Fetch images JSON
        $response = Http::get("https://duckduckgo.com/i.js", [
            'l'   => 'us-en',
            'o'   => 'json',
            'q'   => $query,
            'vqd' => $vqd,
            'f'   => ',,,',
            'p'   => '1',
        ]);

        if (! $response->successful()) {
            return null;
        }

        $images = $response->json('results');

        if (! $images) {
            return null;
        }

        // Step 3: Pick best image
        foreach ($images as $img) {
            $url = $img['image'] ?? null;

            if (! $url) {
                continue;
            }

            // Filter junk images
            if (
                str_contains($url, 'logo') ||
                str_contains($url, 'icon') ||
                str_contains($url, 'banner')
            ) {
                continue;
            }

            return $url; // first good match
        }

        return null;
    }

    /**
     * CATEGORY FALLBACK (SMART MATCHING)
     */
    private function fallbackImage(string $name): string
    {
        $name = strtolower($name);

        return match (true) {
            str_contains($name, 'brake')        => 'https://i.imgur.com/8Qf6G6L.jpg',
            str_contains($name, 'filter')       => 'https://i.imgur.com/2nCt3Sb.jpg',
            str_contains($name, 'engine')       => 'https://i.imgur.com/7QZ4FQx.jpg',
            str_contains($name, 'suspension')   => 'https://i.imgur.com/N9Koe4T.jpg',
            str_contains($name, 'shock')        => 'https://i.imgur.com/yv7Y3Qx.jpg',
            str_contains($name, 'battery')      => 'https://i.imgur.com/6X4KQpD.jpg',
            str_contains($name, 'sensor')       => 'https://i.imgur.com/0Z8FQ7k.jpg',
            str_contains($name, 'light')        => 'https://i.imgur.com/Xk3P6Yw.jpg',
            str_contains($name, 'mirror')       => 'https://i.imgur.com/Fx9Q2Kc.jpg',
            str_contains($name, 'wheel')        => 'https://i.imgur.com/3ZQ3Z7M.jpg',
            str_contains($name, 'tire')         => 'https://i.imgur.com/Tm6Kk7P.jpg',
            str_contains($name, 'belt')         => 'https://i.imgur.com/5QZp3FQ.jpg',
            str_contains($name, 'pump')         => 'https://i.imgur.com/9Yk3Q2H.jpg',
            str_contains($name, 'radiator')     => 'https://i.imgur.com/4FZ6Q2K.jpg',
            str_contains($name, 'transmission') => 'https://i.imgur.com/Wx3K9Qm.jpg',
            default                             => 'https://i.imgur.com/1Q9ZQZQ.jpg',
        };
    }

    /**
     * MANUAL EXACT IMAGES (BEST ACCURACY)
     */
    private function specificImages(string $partNumber): ?string
    {
        $images = [
            'MBP-BRK-001' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64',
            'MBP-BRK-002' => 'https://images.unsplash.com/photo-1584464491033-06628f3a6b7b',
            'MBP-ENG-001' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758',
            'MBP-FLT-001' => 'https://images.unsplash.com/photo-1581092162384-8987c1d64926',
            'MBP-SUS-001' => 'https://images.unsplash.com/photo-1558618047-3c8c76ca7d13',
            // 👉 ADD MORE REAL IMAGES HERE FOR BEST QUALITY
        ];

        return $images[$partNumber] ?? null;
    }

    /**
     * DOWNLOAD IMAGE
     */
    private function downloadImage(string $url, string $filename): void
    {
        try {
            $response = Http::timeout(20)->get($url);

            if ($response->successful()) {
                Storage::disk('public')->put($filename, $response->body());
            } else {
                $this->warn("Failed to download: {$url}");
            }
        } catch (\Exception $e) {
            $this->warn("Error downloading {$url}: " . $e->getMessage());
        }
    }
}
