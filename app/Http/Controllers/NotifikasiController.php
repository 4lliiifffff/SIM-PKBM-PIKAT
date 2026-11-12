<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * Tandai satu notifikasi sebagai sudah dibaca lalu arahkan ke tautan tujuan bila tersedia.
     */
    public function baca(Request $request, string $id): RedirectResponse
    {
        $user = Auth::user();
        $notif = $user->notifications()->where('id', $id)->first();

        if ($notif) {
            if (is_null($notif->read_at)) {
                $notif->markAsRead();
            }

            $tautan = $notif->data['tautan'] ?? null;
            if (is_string($tautan) && $tautan !== '') {
                return redirect()->to($tautan);
            }
        }

        return back();
    }

    /**
     * Tandai seluruh notifikasi milik pengguna aktif sebagai sudah dibaca.
     */
    public function bacaSemua(): RedirectResponse
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        return back()->with('sukses', 'Seluruh notifikasi telah ditandai dibaca.');
    }
}
