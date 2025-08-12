<?php
// send_mail.php
// Simple PHP script to receive uploads and send them as email attachments to sturox528@gmail.com
// IMPORTANT: For reliable delivery, install and configure a proper mail transport (sendmail/postfix) or use PHPMailer with SMTP.
//
// This script accepts:
// - stage = upload_files or payment
// - user_fullname, user_id (from upload page)
// - delivery fields if present
// - files in userfile[] and payment_screenshot
//
// It will save uploaded files to /tmp and attach them to the email.

$to = "sturox528@gmail.com";
$subject = "STUROX Order Notification";
$boundary = "==Multipart_Boundary_x".md5(time())."x";

$headers = "From: STUROX <no-reply@sturox.local>\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n\r\n";

$message = "--{$boundary}\r\n";
$message .= "Content-Type: text/plain; charset=\"utf-8\"\r\n";
$message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";

$body_lines = array();
$body_lines[] = "New STUROX order notification:";
if(isset($_POST['stage'])) $body_lines[] = "Stage: " . $_POST['stage'];
if(isset($_POST['user_fullname'])) $body_lines[] = "Uploader name: " . $_POST['user_fullname'];
if(isset($_POST['user_id'])) $body_lines[] = "Uploader ID: " . $_POST['user_id'];
if(isset($_POST['del_fullname'])) $body_lines[] = "Delivery name: " . $_POST['del_fullname'];
if(isset($_POST['del_phone'])) $body_lines[] = "Delivery phone: " . $_POST['del_phone'];
if(isset($_POST['del_address'])) $body_lines[] = "Delivery address: " . $_POST['del_address'];
if(isset($_POST['del_pincode'])) $body_lines[] = "Pin code: " . $_POST['del_pincode'];
if(isset($_POST['o_name'])) $body_lines[] = "Order name: " . $_POST['o_name'];
if(isset($_POST['o_id'])) $body_lines[] = "Order ID: " . $_POST['o_id'];
if(isset($_POST['bw'])) $body_lines[] = "B/W pages: " . $_POST['bw'];
if(isset($_POST['col'])) $body_lines[] = "Colour pages: " . $_POST['col'];
if(isset($_POST['payment_mode'])) $body_lines[] = "Payment mode: " . $_POST['payment_mode'];
if(isset($_POST['upi_id'])) $body_lines[] = "UPI ID: " . $_POST['upi_id'];

$body_lines[] = "";
$body_lines[] = "Contact numbers: 8972548589, 6289278035, 7044111285";
$body_lines[] = "Prices: B/W = Rs.1/page, Colour = Rs.3/page";

$message .= implode("\r\n", $body_lines) . "\r\n\r\n";

// Attach uploaded files (userfile[])
$attachments = array();

if(!empty($_FILES['userfile'])) {
    foreach($_FILES['userfile']['tmp_name'] as $i => $tmp_name) {
        if(is_uploaded_file($tmp_name)) {
            $filename = basename($_FILES['userfile']['name'][$i]);
            $data = chunk_split(base64_encode(file_get_contents($tmp_name)));
            $message .= "--{$boundary}\r\n";
            $message .= "Content-Type: application/octet-stream; name=\"{$filename}\"\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n";
            $message .= "Content-Disposition: attachment; filename=\"{$filename}\"\r\n\r\n";
            $message .= $data . "\r\n\r\n";
            $attachments[] = $filename;
        }
    }
}

// Attach payment screenshot if uploaded
if(!empty($_FILES['payment_screenshot']) && is_uploaded_file($_FILES['payment_screenshot']['tmp_name'])) {
    $fn = basename($_FILES['payment_screenshot']['name']);
    $data = chunk_split(base64_encode(file_get_contents($_FILES['payment_screenshot']['tmp_name'])));
    $message .= "--{$boundary}\r\n";
    $message .= "Content-Type: application/octet-stream; name=\"{$fn}\"\r\n";
    $message .= "Content-Transfer-Encoding: base64\r\n";
    $message .= "Content-Disposition: attachment; filename=\"{$fn}\"\r\n\r\n";
    $message .= $data . "\r\n\r\n";
    $attachments[] = $fn;
}

// Final boundary
$message .= "--{$boundary}--\r\n";

// Send email
$sent = mail($to, $subject, $message, $headers);

if($sent) {
    header('Location: thanks.html');
    exit;
} else {
    echo "<h2>Failed to send notification email.</h2>";
    echo "<p>If you are hosting this on your server, ensure PHP mail() is configured or replace this script with PHPMailer and SMTP configuration (see README).</p>";
}
?>