<?php
// Load JSON data
$dataFile = "data.json";
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, "[]");
}
$activities = json_decode(file_get_contents($dataFile), true);

// Stats
$total_calories = array_sum(array_column($activities, "calories"));

// Get last activity safely
$last_activity = null;
if (!empty($activities)) {
    $last_activity = array_slice($activities, -1)[0]; // pinakahuli
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calorie Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h2 class="mb-4 text-center">Calorie Tracker</h2>

  <!-- Total Calories -->
  <div class="alert alert-info">
    <strong>Total Calories Burned:</strong> <?= round($total_calories, 2) ?> kcal
  </div>

  <!-- Last Activity -->
  <?php if ($last_activity): ?>
    <div class="card mb-4">
      <div class="card-header bg-success text-white">Most Recent Activity</div>
      <div class="card-body">
        <p><strong>Date:</strong> <?= $last_activity['date'] ?></p>
        <p><strong>Activity:</strong> <?= $last_activity['activity'] ?></p>
        <p><strong>Duration:</strong> <?= $last_activity['duration'] ?> min</p>
        <p><strong>Weight:</strong> <?= $last_activity['weight'] ?> kg</p>
        <p><strong>Calories Burned:</strong> <?= round($last_activity['calories'], 2) ?> kcal</p>
      </div>
    </div>
  <?php else: ?>
    <p class="text-muted">No activity recorded yet.</p>
  <?php endif; ?>

  <!-- Log Form -->
  <div class="card">
    <div class="card-header bg-primary text-white">Log Activity</div>
    <div class="card-body">
      <form action="backend.php" method="POST">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Activity</label>
            <select name="activity" class="form-select" required>
              <option value="">-- Select --</option>
              <option value="Running">Running</option>
              <option value="Walking">Walking</option>
              <option value="Cycling">Cycling</option>
              <option value="Swimming">Swimming</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Duration (min)</label>
            <input type="number" name="duration" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Weight (kg)</label>
            <input type="number" name="weight" class="form-control" required>
          </div>
        </div>
        <div class="text-end mt-3">
          <button type="submit" class="btn btn-success">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
