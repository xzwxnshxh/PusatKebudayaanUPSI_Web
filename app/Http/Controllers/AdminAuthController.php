<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class AdminAuthController extends Controller
{
    private function supabaseUrl(): string
    {
        return rtrim((string) (config('services.supabase.url') ?? env('SUPABASE_URL')), '/');
    }

    private function supabaseKey(): string
    {
        return (string) (config('services.supabase.anon_key') ?? env('SUPABASE_ANON_KEY') ?? '');
    }

    private function supabaseIsConfigured(): bool
    {
        return $this->supabaseUrl() !== '' && $this->supabaseKey() !== '';
    }

    private function headers(?string $accessToken = null): array
    {
        return [
            'apikey' => $this->supabaseKey(),
            'Authorization' => 'Bearer ' . ($accessToken ?: $this->supabaseKey()),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    private function allowedAdminEmails(): array
    {
        $emails = explode(',', (string) (config('services.supabase.admin_emails') ?? env('SUPABASE_ADMIN_EMAILS', '')));

        return collect($emails)
            ->map(fn ($email) => strtolower(trim($email)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function valueLooksAdmin($value): bool
    {
        $value = strtolower(trim((string) $value));

        return in_array($value, ['admin', 'administrator', 'pentadbir', 'superadmin', 'super_admin'], true);
    }

    private function userHasAdminMetadata(array $user): bool
    {
        $metadataGroups = [
            $user['app_metadata'] ?? [],
            $user['user_metadata'] ?? [],
        ];

        foreach ($metadataGroups as $metadata) {
            if (!is_array($metadata)) {
                continue;
            }

            foreach (['role', 'user_role', 'user_type', 'user_status'] as $key) {
                if ($this->valueLooksAdmin($metadata[$key] ?? null)) {
                    return true;
                }
            }

            if (!empty($metadata['is_admin'])) {
                return true;
            }
        }

        return false;
    }

    private function profileAllowsAdmin(string $userId, string $email): bool
    {
        if (!Schema::hasTable('profiles')) {
            return false;
        }

        $query = DB::table('profiles');

        if (Schema::hasColumn('profiles', 'id') && $userId !== '') {
            $query->where('id', $userId);
        } elseif (Schema::hasColumn('profiles', 'email') && $email !== '') {
            $query->whereRaw('lower(email) = ?', [strtolower($email)]);
        } else {
            return false;
        }

        $profile = $query->first();

        if (!$profile) {
            return false;
        }

        foreach (['role', 'user_role', 'user_type', 'user_status'] as $column) {
            if (isset($profile->{$column}) && $this->valueLooksAdmin($profile->{$column})) {
                return true;
            }
        }

        return !empty($profile->is_admin ?? false);
    }

    private function isAuthorizedAdmin(array $user): bool
    {
        $userId = (string) ($user['id'] ?? '');
        $email = strtolower(trim((string) ($user['email'] ?? '')));

        if ($email !== '' && in_array($email, $this->allowedAdminEmails(), true)) {
            return true;
        }

        if ($this->userHasAdminMetadata($user)) {
            return true;
        }

        return $this->profileAllowsAdmin($userId, $email);
    }

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (!$this->supabaseIsConfigured()) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Konfigurasi Supabase belum lengkap di server. Sila semak SUPABASE_URL dan SUPABASE_ANON_KEY.');
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $response = Http::timeout(20)
            ->withHeaders($this->headers())
            ->post($this->supabaseUrl() . '/auth/v1/token?grant_type=password', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

        if ($response->failed()) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Emel atau kata laluan salah.');
        }

        $data = $response->json();
        $user = $data['user'] ?? [];
        $accessToken = $data['access_token'] ?? null;

        if (!$accessToken || empty($user['id']) || !$this->isAuthorizedAdmin($user)) {
            if ($accessToken) {
                Http::timeout(20)
                    ->withHeaders($this->headers($accessToken))
                    ->post($this->supabaseUrl() . '/auth/v1/logout');
            }

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akaun ini wujud di Supabase tetapi tidak mempunyai akses admin.');
        }

        session([
            'admin_logged_in' => true,
            'admin_id' => $user['id'],
            'admin_email' => $user['email'] ?? $request->email,
            'admin_role' => $user['app_metadata']['role']
                ?? $user['app_metadata']['user_role']
                ?? $user['user_metadata']['role']
                ?? $user['user_metadata']['user_role']
                ?? 'admin',
            'admin_name' => $user['user_metadata']['full_name']
                ?? $user['user_metadata']['name']
                ?? env('ADMIN_NAME', 'ADMIN'),
            'admin_supabase_access_token' => $accessToken,
            'admin_supabase_refresh_token' => $data['refresh_token'] ?? null,
        ]);

        return redirect('/admin/dashboard');
    }

    public function logout()
    {
        $accessToken = session('admin_supabase_access_token');

        if ($this->supabaseIsConfigured() && $accessToken) {
            Http::timeout(20)
                ->withHeaders($this->headers($accessToken))
                ->post($this->supabaseUrl() . '/auth/v1/logout');
        }

        session()->forget([
            'admin_logged_in',
            'admin_id',
            'admin_email',
            'admin_role',
            'admin_name',
            'admin_supabase_access_token',
            'admin_supabase_refresh_token',
        ]);

        return redirect('/admin/login');
    }
}
