<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class WeatherController extends Controller
{
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $apiKey = config('services.openweathermap.key');

        if (! is_string($apiKey) || $apiKey === '') {
            return response()->json(['message' => 'Weather is unavailable.'], 503);
        }

        // Round coordinates for a small location privacy boundary and useful cache reuse.
        $latitude = round((float) $validated['lat'], 2);
        $longitude = round((float) $validated['lon'], 2);
        $cacheKey = sprintf('weather.current.%0.2f.%0.2f', $latitude, $longitude);

        try {
            $weather = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($apiKey, $latitude, $longitude) {
                $response = Http::acceptJson()
                    ->timeout(5)
                    ->get('https://api.openweathermap.org/data/2.5/weather', [
                        'lat' => $latitude,
                        'lon' => $longitude,
                        'appid' => $apiKey,
                        'units' => 'metric',
                    ])
                    ->throw()
                    ->json();

                $temperature = data_get($response, 'main.temp');
                $description = data_get($response, 'weather.0.description');

                if (! is_numeric($temperature) || ! is_string($description) || $description === '') {
                    throw new \UnexpectedValueException('Weather provider returned incomplete data.');
                }

                $windSpeed = data_get($response, 'wind.speed');

                return [
                    'temperature' => (int) round((float) $temperature),
                    'condition' => ucfirst($description),
                    'location' => trim((string) data_get($response, 'name', '')) ?: 'Your location',
                    'humidity' => is_numeric(data_get($response, 'main.humidity'))
                        ? (int) data_get($response, 'main.humidity')
                        : null,
                    'windSpeedKmh' => is_numeric($windSpeed)
                        ? (int) round((float) $windSpeed * 3.6)
                        : null,
                ];
            });

            return response()->json($weather);
        } catch (Throwable $e) {
            // Keep provider errors and the API key out of the response; the homepage uses its fallback.
            \Log::error('Weather provider error', [
                'exception' => $e,
                'message' => $e->getMessage(),
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);
            return response()->json(['message' => 'Weather is unavailable.'], 503);
        }
    }
}
