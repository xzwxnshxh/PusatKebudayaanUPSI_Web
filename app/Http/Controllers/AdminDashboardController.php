<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Appointment;
use App\Models\AppPoster;
use App\Models\AppAnnouncement;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $adminName = env('ADMIN_NAME', 'Admin');

        $totalPakaianAvailable = Item::whereHas('category', function ($query) {
                $query->where('name', 'ilike', '%Pakaian%')
                      ->orWhere('name', 'ilike', '%Aksesori%')
                      ->orWhere('name', 'ilike', '%Kebudayaan%');
            })
            ->where('status', 'Available')
            ->sum('quantity');

        $totalMuzikAvailable = Item::whereHas('category', function ($query) {
                $query->where('name', 'ilike', '%Muzik%')
                      ->orWhere('name', 'ilike', '%Tradisional%');
            })
            ->where('status', 'Available')
            ->sum('quantity');

        $totalCompletedAppointments = Appointment::where('status', 'Completed')->count();

        $recentAppointments = Appointment::where('status', 'Pending')
            ->orderBy('pickup_date', 'asc')
            ->limit(5)
            ->get();

        $posters = AppPoster::latest()->take(10)->get();

        $announcements = AppAnnouncement::latest()->get();

        return view('admin.dashboard', [
            'adminName' => $adminName,

            'totalPakaianAvailable' => $totalPakaianAvailable,
            'totalBusanaAvailable' => $totalPakaianAvailable,
            'totalBusana' => $totalPakaianAvailable,

            'totalMuzikAvailable' => $totalMuzikAvailable,
            'totalMusicAvailable' => $totalMuzikAvailable,
            'totalMuzik' => $totalMuzikAvailable,

            'totalCompletedAppointments' => $totalCompletedAppointments,
            'totalSuccessAppointments' => $totalCompletedAppointments,
            'totalSuccessfulAppointments' => $totalCompletedAppointments,

            'recentAppointments' => $recentAppointments,

            'posters' => $posters,
            'announcements' => $announcements,
        ]);
    }
}