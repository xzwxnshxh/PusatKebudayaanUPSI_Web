<?php

namespace App\Http\Controllers;

use App\Models\AppPoster;
use App\Models\AppAnnouncement;
use App\Services\SupabaseStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAppContentController extends Controller
{
    public function uploadPoster(Request $request)
    {
        $request->validate([
            'poster_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if (AppPoster::count() >= 10) {
            return back()->with('error', 'Maksimum hanya 10 poster sahaja dibenarkan.');
        }

        $file = $request->file('poster_image');

        $path = app(SupabaseStorage::class)->uploadFile(
            $file,
            'app-posters',
            'posters',
            session('admin_supabase_access_token')
        )
            ?? $file->store('app-posters', 'public');

        AppPoster::create([
            'image_path' => $path,
            'original_name' => $file->getClientOriginalName(),
        ]);

        return back()->with('success', 'Poster berjaya dimuat naik.');
    }

    public function deletePoster(AppPoster $poster)
    {
        app(SupabaseStorage::class)->deletePublicUrl($poster->image_path, session('admin_supabase_access_token'));

        if ($poster->image_path && Storage::disk('public')->exists($poster->image_path)) {
            Storage::disk('public')->delete($poster->image_path);
        }

        $poster->delete();

        return back()->with('success', 'Poster berjaya dipadam.');
    }

    public function addAnnouncement(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        AppAnnouncement::create([
            'message' => $request->message,
        ]);

        return back()->with('success', 'Ayat hebahan berjaya ditambah.');
    }

    public function updateAnnouncement(Request $request, AppAnnouncement $announcement)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $announcement->update([
            'message' => $request->message,
        ]);

        return back()->with('success', 'Ayat hebahan berjaya dikemaskini.');
    }

    public function deleteAnnouncement(AppAnnouncement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Ayat hebahan berjaya dipadam.');
    }
}
