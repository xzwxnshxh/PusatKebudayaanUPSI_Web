<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function index()
    {
        return $this->edit();
    }

    public function edit()
    {
        $adminName = env('ADMIN_NAME', 'ADMIN');
        $adminUsername = env('ADMIN_USERNAME', 'adminPuskeb');

        return view('admin.profile', compact(
            'adminName',
            'adminUsername'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'admin_name' => 'required|string|max:100',
            'admin_username' => 'required|string|max:100',
            'new_password' => 'nullable|string|min:6',
            'confirm_password' => 'nullable|required_with:new_password|same:new_password',
        ], [
            'admin_name.required' => 'Nama admin wajib diisi.',
            'admin_username.required' => 'Username admin wajib diisi.',
            'new_password.min' => 'Kata laluan baru mesti sekurang-kurangnya 6 aksara.',
            'confirm_password.required_with' => 'Sila sahkan kata laluan baru.',
            'confirm_password.same' => 'Kata laluan baru dan sahkan kata laluan mesti sama.',
        ]);

        $this->updateEnv('ADMIN_NAME', $request->admin_name);
        $this->updateEnv('ADMIN_USERNAME', $request->admin_username);

        if ($request->filled('new_password')) {
            $this->updateEnv('ADMIN_PASSWORD', $request->new_password);
        }

        return redirect('/admin/profile')
            ->with('success', 'Profile admin berjaya dikemaskini.');
    }

    private function updateEnv($key, $value)
    {
        $envPath = base_path('.env');

        if (!file_exists($envPath)) {
            return;
        }

        $envContent = file_get_contents($envPath);

        $value = trim($value);
        $value = str_replace('"', '', $value);

        if (str_contains($value, ' ') || str_contains($value, '#')) {
            $newLine = $key . '="' . $value . '"';
        } else {
            $newLine = $key . '=' . $value;
        }

        if (preg_match("/^{$key}=.*/m", $envContent)) {
            $envContent = preg_replace("/^{$key}=.*/m", $newLine, $envContent);
        } else {
            $envContent .= PHP_EOL . $newLine;
        }

        file_put_contents($envPath, $envContent);
    }
}