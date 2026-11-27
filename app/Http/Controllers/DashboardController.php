<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\BoardingCache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Render the boutique boarding house overview dashboard.
     */
    public function index(): View
    {
        $stats = BoardingCache::dashboardStats();

        $attentionRooms = Room::query()
            ->with(['roomType', 'activeTenant'])
            ->whereIn('status', [Room::STATUS_MAINTENANCE, Room::STATUS_AVAILABLE])
            ->orderByRaw("CASE WHEN status = 'maintenance' THEN 0 ELSE 1 END")
            ->orderBy('room_number')
            ->get();

        $hour = now()->hour;
        $greeting = match (true) {
            $hour >= 4 && $hour < 11 => 'Selamat pagi',
            $hour >= 11 && $hour < 15 => 'Selamat siang',
            $hour >= 15 && $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $firstName = explode(' ', trim((string) auth()->user()?->name))[0] ?: 'Pengelola';

        return view('dashboard', [
            'stats' => $stats,
            'attentionRooms' => $attentionRooms,
            'greeting' => $greeting,
            'firstName' => $firstName,
        ]);
    }
}
