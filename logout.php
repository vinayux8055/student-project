<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

session_unset();
session_destroy();

set_flash('success', 'You have been logged out.');
redirect(base_url('pages/login.php'));
