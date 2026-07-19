<?php

namespace App\Http\Controllers;

use App\Models\Trail;
use Illuminate\Support\Facades\Http;
use App\Models\SosEvent;

class DashboardController extends Controller
{
    public function index()
    {
        $trails = Trail::all();

        $weatherData = [];

        foreach ($trails as $trail) {

            $response = Http::get(
                'https://api.openweathermap.org/data/2.5/weather',
                [
                    'lat' => $trail->latitude,
                    'lon' => $trail->longitude,
                    'appid' => env('OPENWEATHER_API_KEY'),
                    'units' => 'metric',
                ]
            );

            $weather = $response->json();

            $weatherData[] = [
                'name' => $trail->name,
                'temp' => $weather['main']['temp'] ?? '-',
                'description' => $weather['weather'][0]['description'] ?? '-',
            ];
        }

        $activeSos = SosEvent::with('trail')
            ->where('status', 'active')
            ->latest()
            ->get();

        $firebaseSos = [];

        try {

            $response = Http::get(
                'http://127.0.0.1:3000/api/sos'
            );

            if ($response->successful()) {

                $firebaseSos = $response->json();
            }

        } catch (\Exception $e) {

            $firebaseSos = [];
        }

        return view('dashboard', compact(
            'weatherData',
            'activeSos',
            'firebaseSos'
        ));
    }
}