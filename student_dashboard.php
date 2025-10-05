<?php
session_start();
include('db.php');

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student'];
$section = $_SESSION['section'];

// Check if submitted_at column exists
$column_check = $conn->query("SHOW COLUMNS FROM feedback LIKE 'submitted_at'");
$submitted_at_exists = $column_check->num_rows > 0;

// Get student's feedback history
if ($submitted_at_exists) {
    $feedback_history = $conn->prepare("
        SELECT faculty_name, q1, q2, q3, q4, q5, comments, submitted_at 
        FROM feedback 
        WHERE student_id = ? 
        ORDER BY submitted_at DESC
    ");
} else {
    $feedback_history = $conn->prepare("
        SELECT faculty_name, q1, q2, q3, q4, q5, comments
        FROM feedback 
        WHERE student_id = ? 
        ORDER BY id DESC
    ");
}
$feedback_history->bind_param("i", $student_id);
$feedback_history->execute();
$history_result = $feedback_history->get_result();

// Get statistics
$stats = $conn->prepare("
    SELECT 
        COUNT(*) as total_feedback,
        AVG((q1+q2+q3+q4+q5)/5) as avg_rating
    FROM feedback 
    WHERE student_id = ?
");
$stats->bind_param("i", $student_id);
$stats->execute();
$stats_result = $stats->get_result();
$student_stats = $stats_result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container wide-container fade-in">
    <h1>🎓 Student Dashboard</h1>
    
    <!-- Student Info -->
    <div style="text-align: center; margin-bottom: 2rem;">
        <p style="font-size: 1.2rem; color: var(--text-secondary);">
            Welcome back, <strong style="color: var(--accent-color);"><?= htmlspecialchars($student_name) ?></strong>
        </p>
        <p>Section: <strong><?= htmlspecialchars($section) ?></strong></p>
    </div>

    <!-- Statistics Cards -->
    <div class="flex-container">
        <div class="card" style="background: var(--card-bg); padding: 1.5rem; border-radius: 12px; text-align: center;">
            <h3>📊 Total Feedback</h3>
            <p class="stat-number" style="font-size: 2.5rem; font-weight: bold; color: var(--accent-color);">
                <?= $student_stats['total_feedback'] ?>
            </p>
        </div>
        
        <div class="card" style="background: var(--card-bg); padding: 1.5rem; border-radius: 12px; text-align: center;">
            <h3>⭐ Average Rating</h3>
            <p class="stat-number" style="font-size: 2.5rem; font-weight: bold; color: var(--success-color);">
                <?= $student_stats['avg_rating'] ? round($student_stats['avg_rating'], 2) : '0' ?>/5
            </p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="text-align: center; margin: 2rem 0;">
        <a href="index.php" class="btn-success" style="padding: 12px 24px; display: inline-block; margin: 0 10px;">
            📝 Give New Feedback
        </a>
        <a href="home.php" style="padding: 12px 24px; display: inline-block; margin: 0 10px;">
            🏠 Home
        </a>
        <a href="logout.php" class="btn-danger" style="padding: 12px 24px; display: inline-block; margin: 0 10px;">
            🚪 Logout
        </a>
    </div>

    <!-- Feedback History -->
    <h3>📋 Your Feedback History</h3>
    <?php if ($history_result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Faculty</th>
                    <th>Q1</th>
                    <th>Q2</th>
                    <th>Q3</th>
                    <th>Q4</th>
                    <th>Q5</th>
                    <th>Avg</th>
                    <?php if ($submitted_at_exists): ?>
                        <th>Date</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $history_result->fetch_assoc()): 
                    $avg = ($row['q1'] + $row['q2'] + $row['q3'] + $row['q4'] + $row['q5']) / 5;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['faculty_name']) ?></td>
                        <td><?= $row['q1'] ?></td>
                        <td><?= $row['q2'] ?></td>
                        <td><?= $row['q3'] ?></td>
                        <td><?= $row['q4'] ?></td>
                        <td><?= $row['q5'] ?></td>
                        <td><strong><?= round($avg, 2) ?></strong></td>
                        <?php if ($submitted_at_exists): ?>
                            <td><?= date('M j, Y', strtotime($row['submitted_at'])) ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">
            You haven't submitted any feedback yet. 
            <a href="index.php">Give your first feedback</a>!
        </div>
    <?php endif; ?>
</div>
</body>
</html>