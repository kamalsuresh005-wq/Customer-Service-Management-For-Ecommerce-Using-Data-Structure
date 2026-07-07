<?php
require_once 'auth.php';
requireLogin();

/*
 * resolve.php — Resolve a complaint and move to stack
 */

// Check if ID parameter is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: records.php?error=invalid_id");
    exit();
}

$complaintIndex = (int)$_GET['id'];
$complaintsFile = 'data/complaints.json';

// Load complaints
if (!file_exists($complaintsFile)) {
    header("Location: records.php?error=no_complaints_file");
    exit();
}

$complaints = json_decode(file_get_contents($complaintsFile), true) ?? [];

// Check if index is valid
if ($complaintIndex < 0 || $complaintIndex >= count($complaints)) {
    header("Location: records.php?error=invalid_index");
    exit();
}

// Check if complaint is already resolved
if ($complaints[$complaintIndex]['status'] === 'Resolved') {
    header("Location: records.php?error=already_resolved");
    exit();
}

// Resolve the complaint (move to stack)
$complaints[$complaintIndex]['status'] = 'Resolved';
$complaints[$complaintIndex]['resolved_date'] = date('Y-m-d H:i:s');

// Save updated complaints
file_put_contents($complaintsFile, json_encode($complaints, JSON_PRETTY_PRINT));

// Redirect back with success message
header("Location: records.php?success=resolved&ticket=" . urlencode($complaints[$complaintIndex]['ticket']));
exit();
?>