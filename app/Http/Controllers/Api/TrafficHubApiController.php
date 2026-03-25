<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\TrackingData;
use TrafficHub\Core\TrafficAnalyzer;
use App\Events\TrafficIncidentDetected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrafficHubApiController extends Controller
{
    public function getTraffic(Request $request)
    {
        $lat = $request->query('lat');
        $lng = $request->query('lng');
        $radius = $request->query('radius', 10); // Default 10km

        // 1. Get manually reported incidents (Road Incidents)
        $incidentsQuery = Alert::where('type', 'road_incident')
            ->where('is_resolved', false);

        if ($lat && $lng) {
            $incidentsQuery->whereRaw("
                (6371 * acos(cos(radians(?)) * cos(radians(JSON_EXTRACT(data, '$.latitude'))) 
                * cos(radians(JSON_EXTRACT(data, '$.longitude')) - radians(?)) 
                + sin(radians(?)) * sin(radians(JSON_EXTRACT(data, '$.latitude'))))) <= ?", 
                [$lat, $lng, $lat, $radius]
            );
        }

        $incidents = $incidentsQuery->latest()->get()->map(function ($alert) {
            $data = $alert->data;
            return [
                'type' => $data['incident_type'] ?? 'Incident',
                'street' => $data['street_name'] ?? 'Inconnue',
                'lat' => $data['latitude'] ?? null,
                'lng' => $data['longitude'] ?? null,
                'reported_at' => $alert->created_at->toDateTimeString(),
            ];
        });

        // 2. Auto-detect traffic using the core Analyzer
        $latestPositions = TrackingData::select('vehicle_id', 'latitude as lat', 'longitude as lng', 'speed')
            ->where('recorded_at', '>=', now()->subMinutes(5))
            ->get()
            ->toArray();

        $analyzer = new TrafficAnalyzer(DB::connection());
        $autoDetected = $analyzer->detectTrafficCongestion($latestPositions);

        return response()->json([
            'status' => 'success',
            'data' => [
                'incidents' => $incidents,
                'auto_detected' => $autoDetected,
            ]
        ]);
    }

    /**
     * Réceptionner un incident envoyé par une plateforme de Fleet Management
     */
    public function reportIncident(Request $request)
    {
        // Validation du format JSON spécifique fourni par chaima.py
        $validated = $request->validate([
            'street'    => 'required|string',
            'type'      => 'required|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Création de l'incident dans la table alerts (pour affichage dans Signalements)
        // Utilisation du véhicule système ID 18 pour les signalements externes
        $alert = Alert::create([
            'vehicle_id'  => 18, 
            'type'        => 'road_incident',
            'code'        => 'EXTERNAL_REPORT',
            'label'       => $validated['type'],
            'category'    => 'Traffic Hub',
            'severity'    => 'medium',
            'message'     => "Incident détecté à " . $validated['street'],
            'data' => [
                'street_name'   => $validated['street'],
                'incident_type' => $validated['type'],
                'latitude'      => $validated['latitude'],
                'longitude'     => $validated['longitude'],
            ],
            'is_resolved'  => false,
            'triggered_at' => now(),
            'detected_at'  => now(),
        ]);

        // Déclencher l'événement temps réel pour le Traffic Hub
        $incidentData = [
            'type'   => $validated['type'],
            'street' => $validated['street'],
            'lat'    => $validated['latitude'],
            'lng'    => $validated['longitude'],
            'source' => 'Chaima AI Scraper',
        ];

        event(new TrafficIncidentDetected($incidentData));

        return response()->json([
            'status' => 'success',
            'message' => 'Incident (Scrapé par Chaima AI) réceptionné et enregistré.',
            'data' => $incidentData
        ], 201);
    }

    private function analyzeTraffic($positions)
    {
        $congestions = [];
        $radius_km = 0.5;
        $min_vehicles = 2; // Lowered for testing
        $speed_threshold = 20;
        $processed = [];

        foreach ($positions as $i => $pos1) {
            if (isset($processed[$i])) continue;
            if ($pos1->speed > $speed_threshold) continue;

            $cluster = [$pos1];
            foreach ($positions as $j => $pos2) {
                if ($i == $j || isset($processed[$j])) continue;

                $dist = $this->calculateDistance($pos1->latitude, $pos1->longitude, $pos2->latitude, $pos2->longitude);
                if ($dist <= $radius_km && $pos2->speed <= $speed_threshold) {
                    $cluster[] = $pos2;
                    $processed[$j] = true;
                }
            }

            if (count($cluster) >= $min_vehicles) {
                $congestions[] = [
                    'lat' => $pos1->latitude,
                    'lng' => $pos1->longitude,
                    'count' => count($cluster),
                    'avg_speed' => round(collect($cluster)->avg('speed'), 2),
                    'type' => 'Circulation Dense (Auto-détecté)'
                ];
            }
        }

        return $congestions;
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2) * sin($dLng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }
}
