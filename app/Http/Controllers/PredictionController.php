<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prediction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PredictionController extends Controller {
    
    public function predictEfficiency(Request $request) {
        // Validate input data
        $request->validate([
            'temperature' => 'required|numeric',
            'cloud_coverage' => 'required|numeric|min:0|max:100',
            'sunshine_duration' => 'required|numeric|min:0|max:24',
            'humidity' => 'required|numeric|min:0|max:100',
            'wind_speed' => 'required|numeric|min:0',
            'solar_radiation' => 'required|numeric|min:0'
        ]);

        // AI Model API Endpoint
        $aiModelUrl = 'http://127.0.0.1:5000/predict';

        try {
            // Send request to AI model
            $response = Http::timeout(5)->post($aiModelUrl, [
                'temperature' => $request->temperature,
                'cloud_coverage' => $request->cloud_coverage,
                'sunshine_duration' => $request->sunshine_duration,
                'humidity' => $request->humidity,
                'wind_speed' => $request->wind_speed,
                'solar_radiation' => $request->solar_radiation
            ]);

            // Check if AI response is valid
            if ($response->failed()) {
                Log::error('AI Model Prediction Error: ' . $response->body());
                return response()->json(['error' => 'Failed to get AI prediction'], 500);
            }

            $responseData = $response->json();

            // Ensure AI model returns expected data
            if (!isset($responseData['solar_efficiency'])) {
                Log::error('AI Model Response Missing Efficiency Field', ['response' => $responseData]);
                return response()->json(['error' => 'Invalid response from AI model'], 500);
            }

            // Extract predicted efficiency
            $predictedEfficiency = $responseData['solar_efficiency'];

            // Generate a recommendation based on efficiency
            if ($predictedEfficiency > 80) {
                $recommendation = "✅ Excellent efficiency! Keep panels clean and monitor regularly.";
            } elseif ($predictedEfficiency > 50) {
                $recommendation = "⚠️ Moderate efficiency. Consider adjusting the panel angle and monitoring dirt levels.";
            } else {
                $recommendation = "❌ Low efficiency! Clean panels, remove obstructions, or check for technical issues.";
            }

            // Save Prediction to Database
            $prediction = Prediction::create([
                'user_id' => Auth::id(),
                'predicted_efficiency' => $predictedEfficiency,
                'recommendation' => $recommendation
            ]);

            return response()->json([
                'message' => 'Prediction saved successfully',
                'data' => $prediction
            ]);

        } catch (\Exception $e) {
            Log::error('PredictionController Error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }
}
