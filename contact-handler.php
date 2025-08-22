<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get form data
$firstName = isset($_POST['firstName']) ? trim($_POST['firstName']) : '';
$lastName = isset($_POST['lastName']) ? trim($_POST['lastName']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$company = isset($_POST['company']) ? trim($_POST['company']) : '';
$service = isset($_POST['service']) ? trim($_POST['service']) : '';
$budget = isset($_POST['budget']) ? trim($_POST['budget']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate required fields
if (empty($firstName) || empty($lastName) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
    exit;
}

// Email configuration
$to = 'info@andamanwebstudio.in';
$subject = 'New Contact Form Submission - Andaman Web Studio';
$headers = [
    'From: ' . $email,
    'Reply-To: ' . $email,
    'Content-Type: text/html; charset=UTF-8',
    'MIME-Version: 1.0'
];

// Create email body
$emailBody = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #007bff; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Contact Form Submission</h2>
        </div>
        <div class="content">
            <div class="field">
                <span class="label">Name:</span> ' . htmlspecialchars($firstName . ' ' . $lastName) . '
            </div>
            <div class="field">
                <span class="label">Email:</span> ' . htmlspecialchars($email) . '
            </div>';

if (!empty($phone)) {
    $emailBody .= '
            <div class="field">
                <span class="label">Phone:</span> ' . htmlspecialchars($phone) . '
            </div>';
}

if (!empty($company)) {
    $emailBody .= '
            <div class="field">
                <span class="label">Company:</span> ' . htmlspecialchars($company) . '
            </div>';
}

if (!empty($service)) {
    $emailBody .= '
            <div class="field">
                <span class="label">Service Interested In:</span> ' . htmlspecialchars($service) . '
            </div>';
}

if (!empty($budget)) {
    $emailBody .= '
            <div class="field">
                <span class="label">Budget:</span> ' . htmlspecialchars($budget) . '
            </div>';
}

$emailBody .= '
            <div class="field">
                <span class="label">Message:</span><br>
                ' . nl2br(htmlspecialchars($message)) . '
            </div>
        </div>
        <div class="footer">
            <p>This email was sent from the contact form on andamanwebstudio.in</p>
            <p>Submitted on: ' . date('Y-m-d H:i:s') . '</p>
        </div>
    </div>
</body>
</html>';

// Send email
$success = mail($to, $subject, $emailBody, implode("\r\n", $headers));

if ($success) {
    // Send auto-reply to customer
    $customerSubject = 'Thank you for contacting Andaman Web Studio';
    $customerHeaders = [
        'From: info@andamanwebstudio.in',
        'Reply-To: info@andamanwebstudio.in',
        'Content-Type: text/html; charset=UTF-8',
        'MIME-Version: 1.0'
    ];
    
    $customerEmailBody = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #007bff; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>Thank You for Contacting Us!</h2>
            </div>
            <div class="content">
                <p>Dear ' . htmlspecialchars($firstName) . ',</p>
                
                <p>Thank you for reaching out to Andaman Web Studio. We have received your message and will get back to you within 24 hours.</p>
                
                <p><strong>Your submitted information:</strong></p>
                <ul>
                    <li><strong>Name:</strong> ' . htmlspecialchars($firstName . ' ' . $lastName) . '</li>
                    <li><strong>Email:</strong> ' . htmlspecialchars($email) . '</li>';
    
    if (!empty($service)) {
        $customerEmailBody .= '<li><strong>Service:</strong> ' . htmlspecialchars($service) . '</li>';
    }
    
    $customerEmailBody .= '
                </ul>
                
                <p>In the meantime, feel free to:</p>
                <ul>
                    <li>Browse our <a href="http://localhost:8080/andamanwebstudio.in/portfolio.html">portfolio</a></li>
                    <li>Read our <a href="http://localhost:8080/andamanwebstudio.in/blog.html">latest blog posts</a></li>
                    <li>Connect with us on social media</li>
                </ul>
                
                <p>If you have any urgent questions, feel free to call us at <a href="tel:+919531828099">+91 95318 28099</a>.</p>
                
                <p>Best regards,<br>
                The Andaman Web Studio Team</p>
            </div>
        </div>
    </body>
    </html>';
    
    mail($email, $customerSubject, $customerEmailBody, implode("\r\n", $customerHeaders));
    
    echo json_encode(['success' => true, 'message' => 'Thank you for your message! We will get back to you within 24 hours.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Sorry, there was an error sending your message. Please try again or contact us directly.']);
}
?>
