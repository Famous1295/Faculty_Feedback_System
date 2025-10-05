<?php
session_start();
include('db.php');

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Optional: filter by section
$section_filter = isset($_GET['section']) ? $_GET['section'] : '';

$query = "SELECT faculty_name,
                 AVG(q1) AS avg_q1,
                 AVG(q2) AS avg_q2,
                 AVG(q3) AS avg_q3,
                 AVG(q4) AS avg_q4,
                 AVG(q5) AS avg_q5,
                 COUNT(*) AS total_feedback
          FROM feedback";

if ($section_filter) {
    $query .= " WHERE section = ?";
    $stmt = $conn->prepare($query . " GROUP BY faculty_name");
    $stmt->bind_param("s", $section_filter);
} else {
    $stmt = $conn->prepare($query . " GROUP BY faculty_name");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Faculty Feedback Statistics</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:800px;margin:auto;">
    <h2>📊 Faculty Feedback Statistics</h2>
    <p><a href="home.php">← Home</a> | <a href="logout.php">Logout</a></p>

    <table border="1" cellpadding="8" cellspacing="0" style="width:100%;text-align:center;">
        <tr style="background:#0284c7;color:#fff;">
            <th>Faculty Name</th>
            <th>Q1 Avg</th>
            <th>Q2 Avg</th>
            <th>Q3 Avg</th>
            <th>Q4 Avg</th>
            <th>Q5 Avg</th>
            <th>Total Feedback</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['faculty_name']) ?></td>
            <td><?= round($row['avg_q1'],2) ?></td>
            <td><?= round($row['avg_q2'],2) ?></td>
            <td><?= round($row['avg_q3'],2) ?></td>
            <td><?= round($row['avg_q4'],2) ?></td>
            <td><?= round($row['avg_q5'],2) ?></td>
            <td><?= $row['total_feedback'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
