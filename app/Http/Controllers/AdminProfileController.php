<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminProfileController extends Controller
{
    public function index()
    {
        return $this->edit();
    }

    public function edit()
    {
        $adminName = session('admin_name', env('ADMIN_NAME', 'ADMIN'));
        $adminEmail = session('admin_email', '');
        $adminRole = session('admin_role', 'admin');
        $adminProfile = null;

        if ($adminEmail !== '' && Schema::hasTable('profiles') && Schema::hasColumn('profiles', 'email')) {
            $adminProfile = DB::table('profiles')
                ->whereRaw('lower(email) = ?', [strtolower($adminEmail)])
                ->first();
        }

        return view('admin.profile', compact(
            'adminName',
            'adminEmail',
            'adminRole',
            'adminProfile'
        ));
    }

    public function update(Request $request)
    {
        return redirect('/admin/profile')
            ->with('success', 'Profil admin dikawal oleh Supabase. Sila ubah emel, role atau kata laluan melalui Supabase Auth / dashboard.');
    }
}
