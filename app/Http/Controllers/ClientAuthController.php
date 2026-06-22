<?php

namespace App\Http\Controllers;

use App\Services\SupabaseStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ClientAuthController extends Controller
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

    private function supabaseNotConfiguredResponse()
    {
        return back()
            ->withInput(request()->except('password', 'password_confirmation'))
            ->withErrors([
                'email' => 'Konfigurasi Supabase belum lengkap di server. Sila semak SUPABASE_URL dan SUPABASE_ANON_KEY di Render.',
            ]);
    }

    private function headers(?string $accessToken = null): array
    {
        $headers = [
            'apikey' => $this->supabaseKey(),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $headers['Authorization'] = 'Bearer ' . ($accessToken ?: $this->supabaseKey());

        return $headers;
    }

    private function supabaseError($response, string $fallback): string
    {
        $json = $response->json();

        return $json['msg']
            ?? $json['message']
            ?? $json['error_description']
            ?? $json['error']
            ?? $fallback;
    }

    public function showLogin()
    {
        return view('client.login');
    }

    public function showRegister()
    {
        return view('client.register');
    }

    public function showForgotPassword()
    {
        return view('client.forgot-password');
    }

    public function showResetPassword()
    {
        return view('client.forgot-password', ['resetMode' => true]);
    }

    public function register(Request $request)
    {
        if (!$this->supabaseIsConfigured()) {
            return $this->supabaseNotConfiguredResponse();
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'ic' => ['required', 'string', 'max:30'],
            'password' => [
                'required',
                'confirmed',
                'min:6',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],
        ], [
            'password.confirmed' => 'Sahkan kata laluan tidak sama.',
            'password.regex' => 'Kata laluan mesti ada huruf besar, nombor dan simbol khas.',
        ]);

        $response = Http::timeout(20)->withHeaders($this->headers())
            ->post($this->supabaseUrl() . '/auth/v1/signup', [
                'email' => $validated['email'],
                'password' => $validated['password'],
                'data' => [
                    'phone' => $validated['phone'],
                    'ic' => $validated['ic'],
                ],
            ]);

        if ($response->failed()) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => $this->supabaseError($response, 'Pendaftaran gagal.')]);
        }

        $data = $response->json();
        $user = $data['user'] ?? [];
        $session = $data['session'] ?? null;

        if ($session && !empty($session['access_token'])) {
            session([
                'client_id' => $user['id'] ?? null,
                'client_email' => $user['email'] ?? $validated['email'],
                'supabase_access_token' => $session['access_token'],
                'supabase_refresh_token' => $session['refresh_token'] ?? null,
            ]);

            return redirect()->route('client.complete-profile');
        }

        return redirect()
            ->route('client.login')
            ->with('success', 'Akaun berjaya didaftarkan. Sila log masuk menggunakan emel dan kata laluan yang didaftarkan.');
    }

    public function login(Request $request)
    {
        if (!$this->supabaseIsConfigured()) {
            return $this->supabaseNotConfiguredResponse();
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $response = Http::timeout(20)->withHeaders($this->headers())
            ->post($this->supabaseUrl() . '/auth/v1/token?grant_type=password', [
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

        if ($response->failed()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Emel atau kata laluan tidak betul.']);
        }

        $data = $response->json();
        $user = $data['user'] ?? [];
        $accessToken = $data['access_token'] ?? null;

        if (!$accessToken || empty($user['id'])) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Sesi pengguna tidak dapat dicipta.']);
        }

        session([
            'client_id' => $user['id'],
            'client_email' => $user['email'] ?? $validated['email'],
            'supabase_access_token' => $accessToken,
            'supabase_refresh_token' => $data['refresh_token'] ?? null,
        ]);

        $profile = $this->getProfile($user['id'], $accessToken);

        if (!$profile || empty($profile['full_name'])) {
            return redirect()->route('client.complete-profile');
        }

        return redirect()->route('client.home');
    }

    public function showCompleteProfile()
    {
        if (!session()->has('client_id')) {
            return redirect()->route('client.login')
                ->withErrors(['email' => 'Sila log masuk dahulu.']);
        }

        $profile = $this->getProfile(
            session('client_id'),
            session('supabase_access_token')
        ) ?? [];

        return view('client.complete-profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        if (!$this->supabaseIsConfigured()) {
            return $this->supabaseNotConfiguredResponse();
        }

        if (!session()->has('client_id')) {
            return redirect()->route('client.login')
                ->withErrors(['email' => 'Sila log masuk dahulu.']);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'ic' => ['required', 'string', 'max:30'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email'],
            'user_type' => ['required', 'in:Pelajar,Staf,Orang Luar'],
            'matric_no' => ['nullable', 'string', 'max:80'],
            'program' => ['nullable', 'string', 'max:255'],
            'staff_no' => ['nullable', 'string', 'max:80'],
            'ptj' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:3072'],
        ]);

        $clientId = session('client_id');
        $accessToken = session('supabase_access_token');

        $existingProfile = $this->getProfile($clientId, $accessToken) ?? [];
        $avatarUrl = $existingProfile['avatar_url'] ?? null;

        if ($request->hasFile('avatar')) {
            $uploaded = $this->uploadAvatar($request, $clientId, $accessToken);
            if ($uploaded) {
                $avatarUrl = $uploaded;
            }
        }

        $profileData = [
            'id' => $clientId,
            'email' => $validated['email'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'ic' => $validated['ic'],
            'user_type' => $validated['user_type'],
            'user_status' => $validated['user_type'],
            'matric_no' => $validated['user_type'] === 'Pelajar' ? ($validated['matric_no'] ?? null) : null,
            'semester' => $existingProfile['semester'] ?? null,
            'program' => $validated['user_type'] === 'Pelajar' ? ($validated['program'] ?? null) : null,
            'programme' => $validated['user_type'] === 'Pelajar' ? ($validated['program'] ?? null) : null,
            'staff_no' => $validated['user_type'] === 'Staf' ? ($validated['staff_no'] ?? null) : null,
            'ptj' => $validated['user_type'] === 'Staf' ? ($validated['ptj'] ?? null) : null,
            'avatar_url' => $avatarUrl,
            'updated_at' => now()->toISOString(),
        ];

        try {
            $response = Http::timeout(20)->withHeaders(array_merge($this->headers($accessToken), [
                    'Prefer' => 'resolution=merge-duplicates,return=representation',
                ]))
                ->post($this->supabaseUrl() . '/rest/v1/profiles?on_conflict=id', [$profileData]);
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors(['profile' => 'Gagal menyimpan profil ke Supabase. Sila cuba semula.']);
        }

        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['profile' => $this->supabaseError($response, 'Gagal menyimpan profil ke Supabase.')]);
        }

        return redirect()->route('client.home')
            ->with('success', 'Profil berjaya disimpan.');
    }

    public function sendResetInstruction(Request $request)
    {
        if (!$this->supabaseIsConfigured()) {
            return $this->supabaseNotConfiguredResponse();
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $redirectUrl = route('client.reset-password');

        $response = Http::timeout(20)->withHeaders($this->headers())
            ->post($this->supabaseUrl() . '/auth/v1/recover?redirect_to=' . rawurlencode($redirectUrl), [
                'email' => $validated['email'],
            ]);

        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['email' => $this->supabaseError($response, 'Gagal menghantar arahan tetapan semula kata laluan.')]);
        }

        return redirect()->route('client.login')
            ->with('success', 'Arahan tetapan semula kata laluan telah dihantar ke emel anda.');
    }

    public function resetPassword(Request $request)
    {
        if (!$this->supabaseIsConfigured()) {
            return $this->supabaseNotConfiguredResponse();
        }

        $validator = Validator::make($request->all(), [
            'access_token' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                'min:6',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],
        ], [
            'access_token.required' => 'Pautan tetapan semula tidak sah atau telah tamat tempoh. Sila minta pautan baharu.',
            'password.confirmed' => 'Sahkan kata laluan tidak sama.',
            'password.regex' => 'Kata laluan mesti ada huruf besar, nombor dan simbol khas.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withInput($request->only('access_token'))
                ->withErrors($validator);
        }

        $validated = $validator->validated();
        $accessToken = $validated['access_token'];

        $response = Http::timeout(20)->withHeaders($this->headers($accessToken))
            ->put($this->supabaseUrl() . '/auth/v1/user', [
                'password' => $validated['password'],
            ]);

        if ($response->failed()) {
            return back()
                ->withInput(['access_token' => $accessToken])
                ->withErrors([
                    'password' => $this->supabaseError(
                        $response,
                        'Pautan tetapan semula tidak sah atau telah tamat tempoh. Sila minta pautan baharu.'
                    ),
                ]);
        }

        try {
        try {
            Http::timeout(20)->withHeaders($this->headers($accessToken))
                ->post($this->supabaseUrl() . '/auth/v1/logout?scope=global');
        } catch (\Throwable $e) {
            report($e);
        }
        } catch (\Throwable $e) {
            report($e);
        }

        session()->forget([
            'client_id',
            'client_email',
            'supabase_access_token',
            'supabase_refresh_token',
        ]);

        return redirect()->route('client.login')
            ->with('success', 'Kata laluan berjaya ditetapkan semula. Sila log masuk menggunakan kata laluan baharu.');
    }

    public function logout()
    {
        $accessToken = session('supabase_access_token');

        if ($accessToken) {
            Http::timeout(20)->withHeaders($this->headers($accessToken))
                ->post($this->supabaseUrl() . '/auth/v1/logout');
        }

        session()->forget([
            'client_id',
            'client_email',
            'supabase_access_token',
            'supabase_refresh_token',
        ]);

        return redirect()->route('welcome');
    }

    private function getProfile(?string $clientId, ?string $accessToken): ?array
    {
        if (!$clientId || !$accessToken) {
            return null;
        }

        $response = Http::timeout(20)->withHeaders($this->headers($accessToken))
            ->get($this->supabaseUrl() . '/rest/v1/profiles', [
                'id' => 'eq.' . $clientId,
                'select' => '*',
                'limit' => 1,
            ]);

        if ($response->failed()) {
            return null;
        }

        $rows = $response->json();

        return $rows[0] ?? null;
    }

    private function uploadAvatar(Request $request, string $clientId, string $accessToken): ?string
    {
        $file = $request->file('avatar');

        if (!$file) {
            return null;
        }

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $path = $clientId . '/profile_' . time() . '_' . Str::random(8) . '.' . $extension;
        $mimeType = $file->getMimeType() ?: 'image/jpeg';

        $uploadedUrl = app(SupabaseStorage::class)->uploadFile($file, 'profile-images', $clientId, $accessToken);

        if ($uploadedUrl) {
            return $uploadedUrl;
        }

        $response = Http::timeout(20)->withHeaders([
                'apikey' => $this->supabaseKey(),
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => $mimeType,
                'x-upsert' => 'true',
            ])
            ->withBody(file_get_contents($file->getRealPath()), $mimeType)
            ->post($this->supabaseUrl() . '/storage/v1/object/profile-images/' . $path);

        if ($response->failed()) {
            return null;
        }

        return $this->supabaseUrl() . '/storage/v1/object/public/profile-images/' . $path;
    }
}
