<?php
session_start();
include('db.php');

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Get overall statistics (simplified for current schema)
$overall_stats = $conn->query("
    SELECT 
        COUNT(DISTINCT f.id) as total_faculty,
        COUNT(DISTINCT s.id) as total_students,
        COUNT(fb.id) as total_feedback,
        AVG((fb.q1+fb.q2+fb.q3+fb.q4+fb.q5)/5) as overall_avg_rating,
        COUNT(DISTINCT sec.id) as total_sections
    FROM faculty f, students s, feedback fb, sections sec
")->fetch_assoc();

// Get section-wise statistics
$section_stats = $conn->query("
    SELECT 
        s.section_name,
        COUNT(DISTINCT f.id) as faculty_count,
        COUNT(DISTINCT st.id) as student_count,
        COUNT(fb.id) as feedback_count,
        AVG((fb.q1+fb.q2+fb.q3+fb.q4+fb.q5)/5) as avg_rating
    FROM sections s
    LEFT JOIN faculty f ON s.id = f.section_id
    LEFT JOIN students st ON s.section_name = st.section
    LEFT JOIN feedback fb ON s.section_name = fb.section
    GROUP BY s.section_name
    ORDER BY s.section_name
");

// Get top faculty
$top_faculty = $conn->query("
    SELECT 
        faculty_name,
        AVG((q1+q2+q3+q4+q5)/5) as avg_rating,
        COUNT(*) as feedback_count
    FROM feedback 
    GROUP BY faculty_name 
    ORDER BY avg_rating DESC 
    LIMIT 10
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Enhanced Statistics</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container wide-container fade-in">
    <h1>📈 Enhanced Feedback Analytics</h1>
    
    <div style="text-align:center;margin-bottom:2rem;">
        <a href="admin_dashboard.php" style="margin:0 10px;">← Dashboard</a>
        <a href="stats.php" style="margin:0 10px;">📊 Basic Stats</a>
        <a href="logout.php" style="margin:0 10px;">🚪 Logout</a>
    </div>

    <!-- Overall Statistics -->
    <div class="flex-container">
        <div class="card" style="text-align:center;">
            <h3>👨‍🏫 Total Faculty</h3>
            <p class="stat-number"><?= $overall_stats['total_faculty'] ?></p>
        </div>
        <div class="card" style="text-align:center;">
            <h3>🎓 Total Students</h3>
            <p class="stat-number"><?= $overall_stats['total_students'] ?></p>
        </div>
        <div class="card" style="text-align:center;">
            <h3>📝 Total Feedback</h3>
            <p class="stat-number"><?= $overall_stats['total_feedback'] ?></p>
        </div>
        <div class="card" style="text-align:center;">
            <h3>⭐ Overall Rating</h3>
            <p class="stat-number"><?= round($overall_stats['overall_avg_rating'], 2) ?>/5</p>
        </div>
        <div class="card" style="text-align:center;">
            <h3>🏫 Total Sections</h3>
            <p class="stat-number"><?= $overall_stats['total_sections'] ?></p>
        </div>
    </div>

    <!-- Section-wise Statistics -->
    <h3>📊 Section-wise Performance</h3>
    <?php if ($section_stats->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Section</th>
                    <th>Faculty Count</th>
                    <th>Student Count</th>
                    <th>Feedback Count</th>
                    <th>Average Rating</th>
                </tr>
            </thead>
            <tbody>
                <?php while($section = $section_stats->fetch_assoc()): ?>
                <tr>
                    <td><strong>Sec-<?= htmlspecialchars($section['section_name']) ?></strong></td>
                    <td><?= $section['faculty_count'] ?></td>
                    <td><?= $section['student_count'] ?></td>
                    <td><?= $section['feedback_count'] ?></td>
                    <td><strong><?= $section['avg_rating'] ? round($section['avg_rating'], 2) : 'N/A' ?>/5</strong></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No section data available.</div>
    <?php endif; ?>

    <!-- Top Faculty -->
    <h3>🏆 Top Rated Faculty</h3>
    <?php if ($top_faculty->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Faculty Name</th>
                    <th>Average Rating</th>
                    <th>Feedback Count</th>
                    <th>Performance</th>
                </tr>
            </thead>
            <tbody>
                <?php while($faculty = $top_faculty->fetch_assoc()): 
                    $rating = round($faculty['avg_rating'], 2);
                    $percentage = ($rating / 5) * 100;
                    $color = $percentage >= 80 ? 'var(--success-color)' : 
                            ($percentage >= 60 ? 'var(--warning-color)' : 'var(--danger-color)');
                ?>
                <tr>
                    <td><?= htmlspecialchars($faculty['faculty_name']) ?></td>
                    <td><strong><?= $rating ?>/5</strong></td>
                    <td><?= $faculty['feedback_count'] ?></td>
                    <td>
                        <div style="background: var(--border-color); border-radius: 10px; height: 20px; width: 100%;">
                            <div style="background: <?= $color ?>; height: 100%; border-radius: 10px; width: <?= $percentage ?>%;"></div>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">
            No faculty feedback data available yet.
        </div>
    <?php endif; ?>
</div>
</body>
</html>