<?php
include 'db.php';

// Diagnostic Data Array: [Part Keyword => Symptoms]
$diagnostic_data = [
    'Spark Plug' => 'Engine misfiring, hard to start, poor fuel economy, engine stalls at idle.',
    'Belt' => 'Squeaking sound from CVT, loss of top speed, dragging sensation, engine revs high but low speed.',
    'Brake Pad' => 'Squealing noise when stopping, grinding sensation, soft brake lever, slow stopping power.',
    'Battery' => 'Weak cranking, lights dimming, horn sounds weak, digital dashboard resetting.',
    'Air Filter' => 'Black smoke from exhaust, sluggish acceleration, engine feeling "suffocated", high fuel consumption.',
    'FI Cleaner' => 'Erratic idling, engine "hiccups" while driving, clogging in fuel injector, poor throttle response.',
    'Engine Oil' => 'Engine running hot, metallic ticking sounds, heavy vibration, stiff gear shifting.',
    'Tire' => 'Wobbling at high speeds, skidding on wet roads, uneven bumpy ride, visible cracks.',
    'Flyball' => 'Vibration in the pulley, slow "picking up" speed, rattling sound in the CVT case.'
];

echo "<body style='background:#000; color:#0d0; font-family:monospace; padding:20px;'>";
echo "<h2>> INITIATING MOTO-DIAGNOSTIC INJECTION...</h2>";

foreach ($diagnostic_data as $part => $symptoms) {
    // We use LIKE to find parts (e.g., 'Honda Click Spark Plug' or 'NMAX Spark Plug')
    $sql = "UPDATE parts SET symptoms = ? WHERE part_name LIKE ?";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%$part%";
    $stmt->bind_param("ss", $symptoms, $searchTerm);
    
    if ($stmt->execute()) {
        $count = $conn->affected_rows;
        echo "> Updated " . $count . " items related to: [" . $part . "]<br>";
    }
}

echo "<h3>> INJECTION COMPLETE. YOU CAN NOW SEARCH BY SYMPTOMS.</h3>";
echo "<a href='dashboard.php' style='color:#fff;'>Return to Dashboard</a>";
echo "</body>";
?>