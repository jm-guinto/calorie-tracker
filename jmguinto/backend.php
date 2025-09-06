<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $activity = $_POST['activity'];
    $duration = (float) $_POST['duration']; // minutes
    $weight   = (float) $_POST['weight'];   // kg

    // MET values (Metabolic Equivalent of Task)
    $met_values = [
        "Running"  => 9.8,
        "Walking"  => 3.8,
        "Cycling"  => 7.5,
        "Swimming" => 8.0
    ];

    if (isset($met_values[$activity])) {
        $met = $met_values[$activity];
        // Formula: Calories = MET × Weight (kg) × Duration (hours)
        $calories = $met * $weight * ($duration / 60);
    } else {
        $calories = 0;
    }

    // Load old data
    $dataFile = "data.json";
    if (!file_exists($dataFile)) {
        file_put_contents($dataFile, "[]");
    }
    $activities = json_decode(file_get_contents($dataFile), true);

    // Add new entry
    $activities[] = [
        "date"     => date("Y-m-d H:i"),
        "activity" => $activity,
        "duration" => $duration,
        "weight"   => $weight,
        "calories" => $calories
    ];

    // Save back to file
    file_put_contents($dataFile, json_encode($activities, JSON_PRETTY_PRINT));

    // ✅ Redirect back to tracker page
    header("Location: frontend.php");
    exit;
} else {
    echo "No data submitted.";
}
?>
