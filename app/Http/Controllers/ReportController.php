<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WeatherData; // ✅ Use WeatherData Model
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Get overall weather statistics.
     */
    public function getStatistics()
    {
        $totalRecords = WeatherData::count();
        $averageTemperature = WeatherData::avg('temperature');
        $averageHumidity = WeatherData::avg('humidity');

        return response()->json([
            'total_records' => $totalRecords,
            'average_temperature' => round($averageTemperature, 2),
            'average_humidity' => round($averageHumidity, 2),
        ]);
    }

    /**
     * Get efficiency trends over time (Based on Sunshine Duration).
     */
    public function efficiencyTrends()
    {
        $trends = WeatherData::select(
                DB::raw("DATE(created_at) as date"),
                DB::raw("AVG(sunshine_duration) as avg_sunshine_duration")
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        return response()->json([
            'efficiency_trends' => $trends
        ]);
    }

    /**
     * Get most common weather conditions affecting solar efficiency.
     */
    public function environmentalFactors()
    {
        $factors = DB::table('weather_data') // ✅ Use WeatherData table
            ->select(
                DB::raw("AVG(temperature) as avg_temperature"),
                DB::raw("AVG(cloud_coverage) as avg_cloud_coverage"),
                DB::raw("AVG(humidity) as avg_humidity"),
                DB::raw("AVG(wind_speed) as avg_wind_speed"),
                DB::raw("AVG(solar_radiation) as avg_solar_radiation")
            )
            ->first();

        return response()->json([
            'average_weather_conditions' => $factors
        ]);
    }

    /**
     * Get recent weather data from the last 7 days.
     */
    public function recentWeatherData()
    {
        $recent = WeatherData::where('created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('created_at', 'DESC')
            ->get();

        return response()->json([
            'recent_weather_data' => $recent
        ]);
    }
}
