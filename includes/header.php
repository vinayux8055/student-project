<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$page_title = $page_title ?? 'CollabConnect';
$flash_success = get_flash('success');
$flash_error = get_flash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url('css/style.css'); ?>">
</head>
<body>
<div class="page">
    <header class="site-header">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand" href="<?php echo base_url('index.php'); ?>">CollabConnect</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="<?php echo base_url('projects.php'); ?>">Projects</a></li>
                        <?php if (is_logged_in()): ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo base_url('create_project.php'); ?>">Create</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/dashboard.php'); ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/profile.php'); ?>">Profile</a></li>
                            <li class="nav-item"><a class="btn btn-primary ms-lg-2" href="<?php echo base_url('logout.php'); ?>">Logout</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo base_url('pages/login.php'); ?>">Login</a></li>
                            <li class="nav-item"><a class="btn btn-primary ms-lg-2" href="<?php echo base_url('pages/register.php'); ?>">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <?php if ($flash_success): ?>
            <div class="container mt-3">
                <div class="alert alert-success"><?php echo e($flash_success); ?></div>
            </div>
        <?php endif; ?>
        <?php if ($flash_error): ?>
            <div class="container mt-3">
                <div class="alert alert-danger"><?php echo e($flash_error); ?></div>
            </div>
        <?php endif; ?>
