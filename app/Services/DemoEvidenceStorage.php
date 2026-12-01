<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class DemoEvidenceStorage
{
    /** @param array<int, UploadedFile> $files
     *  @return array<int, array<string, string>>
     */
    public function store(string $reference, array $files): array
    {
        $stored = [];

        foreach ($files as $file) {
            $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'img');
            $path = $file->storeAs('evidence/'.$reference, Str::uuid().'.'.$extension, 'demo-evidence');
            $stored[] = [
                'id' => basename($path),
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'type' => $file->getMimeType() ?: 'image',
                'uploaded_at' => now()->toIso8601String(),
            ];
        }

        return $stored;
    }

    /** @param array<int, array<string, mixed>> $photos */
    public function responseFor(array $photos, string $photoId)
    {
        $photo = collect($photos)->firstWhere('id', $photoId);
        abort_unless(is_array($photo) && isset($photo['path']), 404);
        abort_unless(Storage::disk('demo-evidence')->exists($photo['path']), 404);

        return Storage::disk('demo-evidence')->response($photo['path'], $photo['name'] ?? null);
    }

    public function reset(): void
    {
        Storage::disk('demo-evidence')->deleteDirectory('evidence');
    }
}
