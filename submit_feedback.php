<?php
session_start();
include('db.php');

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

// Get student data from session
$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student'];
$section = $_SESSION['section'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty_name = $conn->real_escape_string($_POST['faculty_name']);
    $q1 = (int)$_POST['q1'];
    $q2 = (int)$_POST['q2'];
    $q3 = (int)$_POST['q3'];
    $q4 = (int)$_POST['q4'];
    $q5 = (int)$_POST['q5'];
    $comments = isset($_POST['comments']) ? $conn->real_escape_string($_POST['comments']) : '';

    // Validate ratings
    if ($q1 < 1 || $q1 > 5 || $q2 < 1 || $q2 > 5 || $q3 < 1 || $q3 > 5 || $q4 < 1 || $q4 > 5 || $q5 < 1 || $q5 > 5) {
        $_SESSION['message'] = "❌ All ratings must be between 1 and 5!";
        header("Location: index.php");
        exit();
    }

    // Check if student has already submitted feedback for this faculty
    $check_stmt = $conn->prepare("SELECT id FROM feedback WHERE student_id = ? AND faculty_name = ?");
    $check_stmt->bind_param("is", $student_id, $faculty_name);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $_SESSION['message'] = "❌ You have already submitted feedback for $faculty_name.";
        header("Location: index.php");
        exit();
    }

    // Check if comments column exists
    $column_check = $conn->query("SHOW COLUMNS FROM feedback LIKE 'comments'");
    $comments_column_exists = $column_check->num_rows > 0;

    // Insert feedback (handle both with and without comments column)
    if ($comments_column_exists) {
        $insert_stmt = $conn->prepare("INSERT INTO feedback (student_id, faculty_name, q1, q2, q3, q4, q5, section, comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("isiiiiiss", $student_id, $faculty_name, $q1, $q2, $q3, $q4, $q5, $section, $comments);
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO feedback (student_id, faculty_name, q1, q2, q3, q4, q5, section) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("isiiiiis", $student_id, $faculty_name, $q1, $q2, $q3, $q4, $q5, $section);
    }

    if ($insert_stmt->execute()) {
        $_SESSION['message'] = "✅ Feedback submitted successfully for $faculty_name!";
    } else {
        $_SESSION['message'] = "❌ Error submitting feedback: " . $conn->error;
    }

    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>