<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ClientPasswordResetTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.supabase.url' => 'https://project.supabase.co',
            'services.supabase.anon_key' => 'anon-key',
        ]);
    }

    public function test_recovery_email_uses_the_application_reset_page(): void
    {
        Http::fake([
            'https://project.supabase.co/auth/v1/recover*' => Http::response([], 200),
        ]);

        $response = $this->post(route('client.forgot-password.submit'), [
            'email' => 'user@example.com',
        ]);

        $response->assertRedirect(route('client.login'));

        Http::assertSent(function (Request $request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return $request->method() === 'POST'
                && str_starts_with($request->url(), 'https://project.supabase.co/auth/v1/recover?')
                && ($query['redirect_to'] ?? null) === route('client.reset-password')
                && $request['email'] === 'user@example.com';
        });
    }

    public function test_recovery_token_updates_password_and_ends_old_sessions(): void
    {
        Http::fake([
            'https://project.supabase.co/auth/v1/user' => Http::response(['id' => 'user-id'], 200),
            'https://project.supabase.co/auth/v1/logout?scope=global' => Http::response([], 204),
        ]);

        $response = $this->post(route('client.reset-password.submit'), [
            'access_token' => 'recovery-token',
            'password' => 'Baharu1!',
            'password_confirmation' => 'Baharu1!',
        ]);

        $response->assertRedirect(route('client.login'));
        $response->assertSessionHas('success');

        Http::assertSent(fn (Request $request): bool => $request->method() === 'PUT'
            && $request->url() === 'https://project.supabase.co/auth/v1/user'
            && $request->hasHeader('Authorization', 'Bearer recovery-token')
            && $request['password'] === 'Baharu1!');

        Http::assertSent(fn (Request $request): bool => $request->method() === 'POST'
            && $request->url() === 'https://project.supabase.co/auth/v1/logout?scope=global'
            && $request->hasHeader('Authorization', 'Bearer recovery-token'));
    }

    public function test_validation_error_keeps_recovery_token_without_keeping_password(): void
    {
        $response = $this->from(route('client.reset-password'))
            ->post(route('client.reset-password.submit'), [
                'access_token' => 'recovery-token',
                'password' => 'weak',
                'password_confirmation' => 'weak',
            ]);

        $response->assertRedirect(route('client.reset-password'));
        $response->assertSessionHasErrors('password');
        $response->assertSessionHasInput('access_token', 'recovery-token');
        $response->assertSessionMissing('_old_input.password');
    }
}
