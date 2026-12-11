<?php
function calculateCentroid(array $points): array
{
    $totalLat = 0;
    $totalLng = 0;
    $count = count($points);

    foreach ($points as $point) {
        $totalLat += $point['lat'];
        $totalLng += $point['lng'];
    }

    return [
        'lat' => $totalLat / $count,
        'lng' => $totalLng / $count,
    ];
}

function calculateDistance(array $a, array $b): float
{
    $earthRadius = 6371; // Kilometer

    $lat1 = deg2rad($a['lat']);
    $lat2 = deg2rad($b['lat']);

    $deltaLat = deg2rad($b['lat'] - $a['lat']);
    $deltaLng = deg2rad($b['lng'] - $a['lng']);

    $haversine = sin($deltaLat / 2) ** 2
        + cos($lat1) * cos($lat2)
        * sin($deltaLng / 2) ** 2;

    return 2 * $earthRadius * asin(sqrt($haversine));
}

$zoneA = [
    ['lat' => -7.800, 'lng' => 112.000],
    ['lat' => -7.810, 'lng' => 112.010],
];

$zoneB = [
    ['lat' => -7.820, 'lng' => 112.030],
    ['lat' => -7.830, 'lng' => 112.040],
];

$centroidA = calculateCentroid($zoneA);
$centroidB = calculateCentroid($zoneB);

$distance = calculateDistance($centroidA, $centroidB);

echo "Centroid A: " . json_encode($centroidA) . PHP_EOL;
echo "Centroid B: " . json_encode($centroidB) . PHP_EOL;
echo "Jarak: " . round($distance, 2) . " km";
?>
