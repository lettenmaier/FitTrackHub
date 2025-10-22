<?php
session_start();
require 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$message = "";

// --- WORKOUT LOGGING (CRUD: CREATE) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['log_workout'])) {
    $date = $_POST['date'];
    $type = $_POST['type'];
    $duration = $_POST['duration_minutes'];
    
    if (empty($date) || empty($type) || empty($duration)) {
        $message = "Please fill all workout fields.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO WORKOUTS (user_id, date, type, duration_minutes) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $date, $type, $duration]);
        $message = "Workout logged successfully!";
    }
}

// --- WORKOUT RETRIEVAL (CRUD: READ) ---
$stmt = $pdo->prepare("SELECT * FROM WORKOUTS WHERE user_id = ? ORDER BY date DESC");
$stmt->execute([$user_id]);
$workouts = $stmt->fetchAll();

?>

<!DOCTYPE html><html lang="en"><head><title>Dashboard</title></head><body>
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
    <p><a href="logout.php">Logout</a></p>
    
    <?php if ($message) echo "<p style='color:blue;'>$message</p>"; ?>

    <h2>Log New Workout</h2>
    <form method="POST" action="dashboard.php">
        <label>Date: <input type="date" name="date" required></label><br>
        <label>Type: <input type="text" name="type" placeholder="e.g., Running, Weightlifting" required></label><br>
        <label>Duration (minutes): <input type="number" name="duration_minutes" required></label><br>
        <button type="submit" name="log_workout">Log Workout (CRUD: Create)</button>
    </form>
    
    <h2>Your Workout History (CRUD: Read)</h2>
    <?php if (count($workouts) > 0): ?>
        <table border="1">
            <tr><th>Date</th><th>Type</th><th>Duration (min)</th></tr>
            <?php foreach ($workouts as $w): ?>
                <tr>
                    <td><?php echo $w['date']; ?></td>
                    <td><?php echo htmlspecialchars($w['type']); ?></td>
                    <td><?php echo $w['duration_minutes']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No workouts logged yet.</p>
    <?php endif; ?>
</body></html>