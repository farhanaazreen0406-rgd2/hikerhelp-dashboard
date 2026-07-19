<?php

namespace App\Http\Controllers;

use App\Models\SosEvent;
use App\Models\Trail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SosController extends Controller
{
    // SOS simulasi lama
    public function simulate()
    {
        $trail = Trail::inRandomOrder()->first();

        SosEvent::create([
            'hiker_name' => 'Demo Hiker',
            'trail_id' => $trail->id,
            'latitude' => $trail->latitude,
            'longitude' => $trail->longitude,
            'status' => 'active',
            'triggered_at' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', '🚨 SOS simulation triggered!');
    }

    // Resolve SOS lama
    public function resolve(SosEvent $sos)
    {
        $sos->update([
            'status' => 'resolved',
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', '✅ SOS resolved.');
    }

    // SOS sebenar dari Telegram/Firebase
    public function firebase()
    {
        $response = Http::get(
            'http://127.0.0.1:3000/api/sos'
        );

        $sosEvents = $response->json();

        return view(
            'sos.firebase',
            compact('sosEvents')
        );
    }
    public function resolveFirebase($id)
{
    $response = Http::post(
        "http://127.0.0.1:3000/api/sos/resolve/{$id}"
    );

    if ($response->successful()) {
        return redirect()
            ->back()
            ->with('success', '✅ SOS berjaya diselesaikan.');
    }

    return redirect()
        ->back()
        ->with('error', '❌ Gagal menyelesaikan SOS.');
}
}