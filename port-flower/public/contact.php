<?php
/**
 * Contact Page
 */

require_once '../config/config.php';

$pageTitle = 'Contact Us';
include INCLUDES_PATH . 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch with our team</p>
        <div class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <span>/</span>
            <span>Contact</span>
        </div>
    </div>
</div>

<section class="contact-section">
    <div class="container">
        <div class="contact-content">
            <div class="contact-info">
                <h3>Contacts and communication with us</h3>
                <p>Call center open from 9:00 to 20:00.<br>Orders are accepted every day, without weekends.</p>
                <p>If you have any questions, leave your details for communication and we will call you back!</p>

                <?php if (hasFlash('success')): ?>
                    <div class="alert alert-success"><?php echo escape(getFlash('success')); ?></div>
                <?php endif; ?>

                <?php if (hasFlash('error')): ?>
                    <div class="alert alert-error"><?php echo escape(getFlash('error')); ?></div>
                <?php endif; ?>

                <form class="contact-form" action="api/contact.php" method="POST"
                    style="background:none;box-shadow:none;padding:0;">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" class="form-control" placeholder="Phone" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <textarea name="message" class="form-control" rows="4" placeholder="Your message"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                    <p style="font-size:12px;color:var(--text-muted);margin-top:15px;">
                        By clicking the button, you agree to the <a href="#" style="color:var(--accent-purple);">Privacy
                            Policy</a>
                    </p>
                </form>
            </div>

            <div class="contact-card">
                <div class="contact-card-image"
                    style="background: linear-gradient(135deg, var(--accent-purple) 0%, var(--accent-light) 100%);">
                </div>
                <div class="contact-card-overlay">
                    <div class="contact-details">
                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                    </path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div class="contact-detail-text">
                                <h4>Email</h4>
                                <p>info@portflower.com</p>
                            </div>
                        </div>
                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>
                            </div>
                            <div class="contact-detail-text">
                                <h4>Phone</h4>
                                <p>+977 9801234567</p>
                            </div>
                        </div>
                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div class="contact-detail-text">
                                <h4>Address</h4>
                                <p>Naxal, Kathmandu</p>
                            </div>
                        </div>
                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div class="contact-detail-text">
                                <h4>Working Hours</h4>
                                <p>Daily: 9:00 - 20:00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . 'footer.php'; ?>