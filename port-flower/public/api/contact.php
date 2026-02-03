<?php
/**
 * Contact Form API
 * Handles contact form submissions
 */

require_once '../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(SITE_URL . 'contact.php');
}

// Verify CSRF token
if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Invalid request. Please try again.');
    redirect(SITE_URL . 'contact.php');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
if (empty($name) || empty($email) || empty($message)) {
    setFlash('error', 'Name, email, and message are required.');
    redirect(SITE_URL . 'contact.php');
}

if (!isValidEmail($email)) {
    setFlash('error', 'Please enter a valid email address.');
    redirect(SITE_URL . 'contact.php');
}

// In a real application, you would:
// 1. Store the message in database
// 2. Send an email notification
// 3. Add spam protection (reCAPTCHA)

// For now, just show success message
setFlash('success', 'Thank you for your message! We will get back to you soon.');
redirect(SITE_URL . 'contact.php');
