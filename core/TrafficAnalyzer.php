<?php

namespace TrafficHub\Core;

class TrafficAnalyzer
{
    private $db;
    private $radius_km = 0.5; // Rayon pour considérer les véhicules comme "proches"
    private $min_vehicles = 3; // Nombre min de véhicules pour détecter un trafic
    private $speed_threshold = 20; // Vitesse en dessous de laquelle on suspecte un trafic (km/h)

    public function __construct($dbConnection)
    {
        $this->db = $dbConnection;
    }

    /**
     * Analyse les positions actuelles pour détecter automatiquement les ralentissements
     * Optimisé pour éviter les faux positifs (ex: feux rouges)
     */
    public function detectTrafficCongestion($allPositions)
    {
        $congestions = [];
        $processed = [];

        foreach ($allPositions as $i => $pos1) {
            if (in_array($i, $processed)) continue;
            
            $cluster = [$pos1];
            // On ne considère que les véhicules roulant lentement ou arrêtés
            if ($pos1['speed'] > $this->speed_threshold) continue;

            foreach ($allPositions as $j => $pos2) {
                if ($i == $j) continue;
                
                $dist = $this->calculateDistance($pos1['lat'], $pos1['lng'], $pos2['lat'], $pos2['lng']);
                
                if ($dist <= $this->radius_km && $pos2['speed'] <= $this->speed_threshold) {
                    $cluster[] = $pos2;
                    $processed[] = $j;
                }
            }

            // Seuil minimum de véhicules pour un cluster
            if (count($cluster) >= $this->min_vehicles) {
                // CALCUL DE LA CONFIANCE (Évite les faux positifs comme les feux rouges)
                $avgSpeed = array_sum(array_column($cluster, 'speed')) / count($cluster);
                
                // Si tous les véhicules sont à l'arrêt complet (vitesse < 2km/h), 
                // il y a un risque que ce soit juste un feu rouge.
                $isStatic = $avgSpeed < 2;
                
                // On vérifie la persistance temporelle pour les clusters statiques
                $confidence = 100;
                if ($isStatic) {
                    // Vérifier si ces véhicules étaient déjà là il y a 2 minutes
                    $isPersistent = $this->checkPersistence($cluster);
                    if (!$isPersistent) {
                        // Si ce n'est pas persistant, c'est probablement un feu rouge ou un stop temporaire
                        continue; 
                    }
                    $type = 'Bouchon Immobilisé (Confirmé)';
                } else {
                    $type = 'Ralentissement / Trafic Dense';
                }

                $congestions[] = [
                    'lat' => $pos1['lat'],
                    'lng' => $pos1['lng'],
                    'count' => count($cluster),
                    'avg_speed' => round($avgSpeed, 2),
                    'type' => $type,
                    'confidence' => $confidence
                ];
            }
        }

        return $congestions;
    }

    /**
     * Vérifie si les véhicules du cluster étaient déjà dans la zone il y a quelques minutes.
     * Permet de distinguer un bouchon d'un simple arrêt au feu rouge.
     */
    private function checkPersistence($cluster)
    {
        if (!$this->db) return true; // Si pas de DB, on assume le pire

        $vehicleIds = array_column($cluster, 'vehicle_id');
        $lat = $cluster[0]['lat'];
        $lng = $cluster[0]['lng'];

        // On regarde si au moins un des véhicules était déjà dans un rayon de 100m il y a 2 à 5 minutes
        $persistentCount = \App\Models\TrackingData::whereIn('vehicle_id', $vehicleIds)
            ->where('recorded_at', '>=', now()->subMinutes(5))
            ->where('recorded_at', '<=', now()->subMinutes(2))
            ->whereRaw("
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) 
                * cos(radians(longitude) - radians(?)) 
                + sin(radians(?)) * sin(radians(latitude)))) <= 0.1", 
                [$lat, $lng, $lat]
            )
            ->count();

        // Si au moins un véhicule est là depuis plus de 2 minutes, c'est probablement un bouchon
        return $persistentCount > 0;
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
