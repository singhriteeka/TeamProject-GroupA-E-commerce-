<?php
/**
 * 4. 👨‍💼 Admin Management Section — Logout
 * File: admin/logout.php
 */
require_once __DIR__ . '/../config/database.php';

unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);

setFlashMessage('info', 'You have been safely signed out.');
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
