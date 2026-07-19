<?php

namespace App\Http\Controllers;

use App\Models\Trail;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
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

            $weatherData[] = [
                'trail' => $trail->name,
                'weather' => $response->json(),
            ];
        }

        return view('weather.index', compact('weatherData'));
    }
}