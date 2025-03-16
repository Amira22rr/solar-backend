<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WeatherData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class WeatherController extends Controller {

    public function fetchWeather(Request $request) {
        // ✅ Ensure user is authenticated
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // ✅ Use city from authenticated user
        $city = $user->city ?? 'Riyadh'; // Default to Riyadh if no city is set

        // ✅ Fetch Weather Data
        $apiKey = env('OPENWEATHER_API_KEY');
        $url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

        $response = Http::get($url);
        $weather = $response->json();

        if ($response->failed()) {
            return response()->json(['error' => 'Failed to fetch weather data',"message"=>$weather], 400);
        }

        // ✅ Extract required weather attributes
        $temperature = $weather['main']['temp'] ?? null;
        $humidity = $weather['main']['humidity'] ?? null;
        $cloud_coverage = $weather['clouds']['all'] ?? 0;
        $wind_speed = $weather['wind']['speed'] ?? null;
        $timezone_offset = $weather['timezone'] ?? 0; // Timezone offset in seconds

        // ✅ Calculate the local time for the user's city
        $utcNow = Carbon::now('UTC'); // Current UTC time
        $localTime = $utcNow->addSeconds($timezone_offset); // Convert to local time
        $currentHour = $localTime->hour; // Get the hour in 24-hour format (0-23)

        // 🔹 Step 1: Calculate Solar Radiation (0 to 10 scale)
        if ($currentHour < 6 || $currentHour > 18) {
            // 🌙 Nighttime: No solar radiation
            $solar_radiation = 0;
        } else {
            // 🌞 Daytime: Adjust based on cloud coverage & time of day
            $sun_elevation_factor = sin(deg2rad(($currentHour - 6) * 15)); // Simulated sun position
            $base_radiation = 10 * $sun_elevation_factor; // Normalize to a max of 10

            // Reduce based on cloud coverage
            $solar_radiation = max(0, $base_radiation * (1 - $cloud_coverage / 100));

            // Ensure max value is 10
            $solar_radiation = min(10, $solar_radiation);
        }

        // 🔹 Step 2: Calculate Sunshine Duration (hours)
        $max_sunlight = 12; // Default maximum daylight hours in summer
        if ($currentHour < 6 || $currentHour > 18) {
            $sunshine_duration = 0; // 🌙 No sun at night
        } else {
            // Reduce sunlight hours based on cloud coverage
            $sunshine_duration = max(0, $max_sunlight * (1 - $cloud_coverage / 100));

            // Ensure max sunlight duration is realistic (not exceeding 12 hours)
            $sunshine_duration = min(12, $sunshine_duration);
        }

        // ✅ Save Data to Database
        $data = WeatherData::create([
            'user_id' => $user->id,
            'city' => $city,
            'temperature' => $temperature,
            'humidity' => $humidity,
            'cloud_coverage' => $cloud_coverage,
            'wind_speed' => $wind_speed,
            'solar_radiation' => round($solar_radiation, 1), // Round to 1 decimal place
            'sunshine_duration' => round($sunshine_duration, 1)
        ]);

        return response()->json([
            'message' => 'Weather data saved successfully',
            'data' => $data
        ]);
    }
}
