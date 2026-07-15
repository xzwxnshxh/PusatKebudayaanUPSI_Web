<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SupabaseStorage
{
    private ?string $lastUploadError = null;

    public function isConfigured(): bool
    {
        return $this->url() !== '' && $this->key() !== '';
    }

    public function hasServiceRoleKey(): bool
    {
        return $this->serviceRoleKey() !== '';
    }

    public function lastUploadError(): ?string
    {
        return $this->lastUploadError;
    }

    public function publicUrl(string $bucket, string $path): string
    {
        return $this->url() . '/storage/v1/object/public/' . trim($bucket, '/') . '/' . ltrim($path, '/');
    }

    public function uploadFile(UploadedFile $file, string $bucket, string $folder = '', ?string $accessToken = null): ?string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = now()->format('YmdHis') . '_' . Str::random(16) . '.' . $extension;

        return $this->uploadPath(
            $file->getRealPath(),
            $file->getMimeType() ?: 'application/octet-stream',
            $bucket,
            trim($folder, '/') !== '' ? trim($folder, '/') . '/' . $filename : $filename,
            $accessToken
        );
    }

    public function uploadPath(string $localPath, string $mimeType, string $bucket, string $objectPath, ?string $accessToken = null): ?string
    {
        $this->lastUploadError = null;

        if (!$this->isConfigured() || !is_file($localPath)) {
            $this->lastUploadError = !$this->isConfigured()
                ? 'Supabase URL atau key tidak lengkap.'
                : 'Fail upload sementara tidak dijumpai.';
            return null;
        }

        $objectPath = ltrim(str_replace('\\', '/', $objectPath), '/');

        $response = $this->sendUploadRequest($localPath, $mimeType, $bucket, $objectPath, $accessToken ?: $this->serviceRoleKey());

        if ($response->failed() && $this->serviceRoleKey() !== '' && $accessToken) {
            $response = $this->sendUploadRequest($localPath, $mimeType, $bucket, $objectPath, $this->serviceRoleKey());
        }

        if ($response->failed()) {
            $this->lastUploadError = trim('HTTP ' . $response->status() . ' ' . $response->body());
            report(new \RuntimeException('Supabase upload failed: ' . $this->lastUploadError));
            return null;
        }

        return $this->publicUrl($bucket, $objectPath);
    }

    public function deletePublicUrl(?string $url, ?string $accessToken = null): void
    {
        $parts = $this->publicUrlParts($url);

        if (!$parts || !$this->isConfigured()) {
            return;
        }

        Http::timeout(20)
            ->withHeaders([
                'apikey' => $this->key(),
                'Authorization' => 'Bearer ' . ($accessToken ?: $this->key()),
                'Content-Type' => 'application/json',
            ])
            ->delete($this->url() . '/storage/v1/object/' . $parts['bucket'] . '/' . $parts['path']);
    }

    public function publicUrlParts(?string $url): ?array
    {
        $url = trim((string) $url);
        $base = $this->url() . '/storage/v1/object/public/';

        if ($url === '' || !str_starts_with($url, $base)) {
            return null;
        }

        $relative = substr($url, strlen($base));
        $segments = explode('/', $relative, 2);

        if (count($segments) !== 2 || $segments[0] === '' || $segments[1] === '') {
            return null;
        }

        return [
            'bucket' => $segments[0],
            'path' => $segments[1],
        ];
    }

    private function url(): string
    {
        return rtrim((string) (config('services.supabase.url') ?? env('SUPABASE_URL')), '/');
    }

    private function key(): string
    {
        return (string) (
            config('services.supabase.service_role_key')
            ?? env('SUPABASE_SERVICE_ROLE_KEY')
            ?? config('services.supabase.anon_key')
            ?? env('SUPABASE_ANON_KEY')
            ?? ''
        );
    }

    private function serviceRoleKey(): string
    {
        return (string) (config('services.supabase.service_role_key') ?? env('SUPABASE_SERVICE_ROLE_KEY') ?? '');
    }

    private function apiKey(): string
    {
        return $this->serviceRoleKey() ?: (string) (config('services.supabase.anon_key') ?? env('SUPABASE_ANON_KEY') ?? '');
    }

    private function sendUploadRequest(string $localPath, string $mimeType, string $bucket, string $objectPath, ?string $bearerToken)
    {
        return Http::timeout(60)
            ->withHeaders([
                'apikey' => $this->apiKey(),
                'Authorization' => 'Bearer ' . ($bearerToken ?: $this->apiKey()),
                'Content-Type' => $mimeType,
                'x-upsert' => 'true',
            ])
            ->withBody(file_get_contents($localPath), $mimeType)
            ->post($this->url() . '/storage/v1/object/' . trim($bucket, '/') . '/' . $objectPath);
    }
}
