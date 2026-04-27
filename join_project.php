<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailer.php';

require_login($BASE_URL);

if (!is_post()) {
    redirect(base_url('projects.php'));
}

$projectId = (int)($_POST['project_id'] ?? 0);
if ($projectId <= 0) {
    set_flash('error', 'Invalid project selection.');
    redirect(base_url('projects.php'));
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare('SELECT p.project_name, p.owner_id, u.email AS owner_email FROM projects p JOIN users u ON u.id = p.owner_id WHERE p.id = ? LIMIT 1');
$stmt->bind_param('i', $projectId);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();

if (!$project) {
    set_flash('error', 'Project not found.');
    redirect(base_url('projects.php'));
}

if ((int)$project['owner_id'] === $userId) {
    set_flash('error', 'You cannot join your own project.');
    redirect(base_url('projects.php'));
}

$stmt = $conn->prepare('SELECT id FROM join_requests WHERE project_id = ? AND user_id = ? LIMIT 1');
$stmt->bind_param('ii', $projectId, $userId);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    set_flash('error', 'You have already requested to join this project.');
    redirect(base_url('projects.php'));
}

$stmt = $conn->prepare('INSERT INTO join_requests (project_id, user_id, status) VALUES (?, ?, "pending")');
$stmt->bind_param('ii', $projectId, $userId);
$stmt->execute();

send_join_request_email(
    $project['owner_email'],
    $_SESSION['user_name'] ?? 'User',
    $_SESSION['user_skills'] ?? 'Not specified',
    $_SESSION['user_email'] ?? '',
    $project['project_name']
);

set_flash('success', 'Join request sent! The owner has been notified.');
redirect(base_url('projects.php'));
