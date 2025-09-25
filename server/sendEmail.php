<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Send email using PHPMailer
 * @param string $toEmail Recipient email address
 * @param string $toName Recipient name
 * @param string $subject Email subject
 * @param string $customerSubject The subject from contact form
 * @return bool True if email sent successfully, false otherwise
 */
function sendEmail($toEmail, $toName, $subject, $customerSubject = 'General Inquiry') {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings for Gmail
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rahil@techflux.in';
        $mail->Password   = 'drun hgqe nkib zgms';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom('rahil@techflux.in', 'Techflux');
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo('rahil@techflux.in', 'Techflux Support');

        // Generate reference number and date
        $refNumber = 'REF-' . rand(10000, 99999);
        $submissionDate = date('F j, Y');

        // Content - Using HEREDOC syntax to avoid string issues
        $mail->isHTML(true);
        $mail->Subject = $subject;
        
        $mail->Body = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Contacting Us</title>
    <style>
        body, html { margin: 0; padding: 0; font-family: Arial, sans-serif; line-height: 1.6; color: #333333; background-color: #f7f7f7; }
        .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }
        .header { background: linear-gradient(135deg, #4f6df5, #3a56d6); padding: 30px 20px; text-align: center; color: white; }
        .logo { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .header h1 { margin: 0; font-size: 28px; font-weight: 600; }
        .content { padding: 30px; }
        .greeting { font-size: 18px; margin-bottom: 20px; color: #444444; }
        .message { margin-bottom: 25px; font-size: 16px; color: #555555; }
        .highlight-box { background-color: #f0f7ff; border-left: 4px solid #4f6df5; padding: 15px; margin: 20px 0; border-radius: 0 4px 4px 0; }
        .next-steps { margin: 25px 0; }
        .next-steps h3 { color: #4f6df5; margin-bottom: 10px; }
        .next-steps ul { padding-left: 20px; }
        .next-steps li { margin-bottom: 8px; }
        .contact-info { background-color: #f9f9f9; padding: 20px; border-radius: 6px; margin: 25px 0; }
        .contact-info h3 { color: #4f6df5; margin-top: 0; }
        .footer { background-color: #2c3e50; color: #ecf0f1; padding: 20px; text-align: center; font-size: 14px; }
        .social-links { margin: 15px 0; }
        .social-links a { display: inline-block; margin: 0 10px; color: #ecf0f1; text-decoration: none; }
        .unsubscribe { margin-top: 15px; font-size: 12px; color: #bdc3c7; }
        @media screen and (max-width: 600px) { .content { padding: 20px; } .header h1 { font-size: 24px; } }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">Techflux</div>
            <h1>Thank You for Contacting Us</h1>
        </div>
        <div class="content">
            <p class="greeting">Dear $toName,</p>
            <p class="message">Thank you for reaching out to us! We have successfully received your message and appreciate you taking the time to contact our team.</p>
            <div class="highlight-box">
                <strong>Reference Number:</strong> $refNumber<br>
                <strong>Date Submitted:</strong> $submissionDate<br>
                <strong>Subject:</strong> $customerSubject
            </div>
            <p class="message">Our team is currently reviewing your inquiry and we will get back to you as soon as possible. We typically respond within 24-48 hours during business days.</p>
            <div class="next-steps">
                <h3>What Happens Next?</h3>
                <ul>
                    <li>Your message has been forwarded to the appropriate department</li>
                    <li>We will review your inquiry carefully</li>
                    <li>You will receive a personalized response from our team</li>
                </ul>
            </div>
            <div class="contact-info">
                <h3>Need Immediate Assistance?</h3>
                <p>If your matter is urgent, please feel free to contact us directly:</p>
                <p>
                    <strong>Phone:</strong> +1 (555) 123-4567<br>
                    <strong>Email:</strong> rahil@techflux.in<br>
                    <strong>Business Hours:</strong> Monday-Friday, 9:00 AM - 6:00 PM EST
                </p>
            </div>
            <p class="message">Thank you again for your interest in our services. We look forward to assisting you!</p>
            <p class="message">Best regards,<br><strong>The Techflux Team</strong></p>
        </div>
        <div class="footer">
            <p>&copy; 2023 Techflux. All rights reserved.</p>
            <div class="social-links">
                <a href="#">Website</a> | <a href="#">Facebook</a> | <a href="#">Twitter</a> | <a href="#">LinkedIn</a>
            </div>
            <p>Techflux Address, City, State, ZIP Code</p>
            <div class="unsubscribe"><a href="#">Unsubscribe</a> from these emails</div>
        </div>
    </div>
</body>
</html>
HTML;

        // Plain text version
        $mail->AltBody = "Dear $toName,\n\nThank you for contacting Techflux! We have received your message regarding \"$customerSubject\" and will get back to you within 24-48 hours.\n\nReference Number: $refNumber\nSubmission Date: $submissionDate\n\nBest regards,\nThe Techflux Team";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $toEmail = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $toName  = htmlspecialchars(trim($_POST['name'] ?? ''));
    $customerSubject = htmlspecialchars(trim($_POST['subject'] ?? 'General Inquiry'));
    $emailSubject = "Thank you for contacting Techflux";

    // Basic validation
    if (empty($toEmail) || empty($toName) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid input. Please check your email and name.']);
        exit;
    }

    // Send email
    if (sendEmail($toEmail, $toName, $emailSubject, $customerSubject)) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Your message has been sent. Thank you!']);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Failed to send email. Please try again later.']);
    }
} else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
}
?>