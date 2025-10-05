<?php
header("Content-Type: text/html; charset=UTF-8");
session_start();
include('db.php');

// Ensure student is logged in
if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$student_name = $_SESSION['student'];
$section = $_SESSION['section'];

// Fetch faculty for this section (using your current schema)
$stmt = $conn->prepare("
    SELECT f.faculty_name, f.subject 
    FROM faculty f 
    JOIN sections s ON f.section_id = s.id 
    WHERE s.section_name = ?
");
$stmt->bind_param("s", $section);
$stmt->execute();
$result = $stmt->get_result();

// Display messages if any
if(isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = strpos($message, '❌') !== false ? 'alert-danger' : 'alert-success';
    unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Faculty Feedback - Section <?= htmlspecialchars($section) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container wide-container fade-in">
    <h2>📝 Faculty Feedback - Section <?= htmlspecialchars($section) ?></h2>
    
    <!-- Welcome Message -->
    <div style="text-align: center; margin-bottom: 1.5rem;">
        <p style="color: var(--text-secondary); font-size: 1.1rem;">
            Welcome, <strong><?= htmlspecialchars($student_name) ?></strong> 
            | Section: <strong><?= htmlspecialchars($section) ?></strong>
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 0.5rem;">
            <a href="student_dashboard.php">📊 Dashboard</a>
            <a href="logout.php">🚪 Logout</a>
            <a href="home.php">🏠 Home</a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if(isset($message)): ?>
        <div class="alert <?= $message_type ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form action="submit_feedback.php" method="POST">
        <label>👨‍🏫 Faculty Name:</label>
        <select name="faculty_name" required>
            <option value="">-- Select Faculty --</option>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($row['faculty_name']) ?>">
                    <?= htmlspecialchars($row['faculty_name']) ?> (<?= htmlspecialchars($row['subject']) ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <h3 style="color: var(--accent-color); text-align: center; margin: 2rem 0 1rem 0;">
            📊 Rate from 1 (Poor) → 5 (Excellent)
        </h3>

        <div class="flex-container">
            <div class="flex-item">
                <label>🎯 Clarity of Explanation</label>
                <input type="number" name="q1" min="1" max="5" required placeholder="Enter 1-5">
                
                <label>📚 Subject Knowledge</label>
                <input type="number" name="q2" min="1" max="5" required placeholder="Enter 1-5">
                
                <label>💬 Communication Skills</label>
                <input type="number" name="q3" min="1" max="5" required placeholder="Enter 1-5">
            </div>
            
            <div class="flex-item">
                <label>🔧 Practical Examples / Applications</label>
                <input type="number" name="q4" min="1" max="5" required placeholder="Enter 1-5">
                
                <label>⭐ Overall Satisfaction</label>
                <input type="number" name="q5" min="1" max="5" required placeholder="Enter 1-5">
                
                <label>💭 Additional Comments (Optional)</label>
                <textarea name="comments" rows="3" placeholder="Any additional feedback..."></textarea>
            </div>
        </div>

        <button type="submit" style="margin-top: 1.5rem; padding: 1rem; font-size: 1.2rem;">
            ✅ Submit Feedback
        </button>
    </form>
</div>
</body>
</html>