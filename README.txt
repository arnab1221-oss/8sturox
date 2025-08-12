STUROX - Simple static site + PHP handler
========================================

Files included:
- index.html : Landing page and print prices
- upload.html : Upload files form (posts to send_mail.php)
- delivery.html : Delivery details
- order.html : Order details & price calculator
- payment.html : Payment page with UPI ID and QR image
- send_mail.php : PHP handler (uses PHP mail() to send uploaded files as attachments)
- assets/payment_qr.jpeg : QR image used on payment page
- thanks.html : Thank you page

Important notes & deployment:
1) This package is a static front-end with a simple PHP mail handler. To receive email notifications with attachments in your Gmail inbox, host these files on a PHP-enabled web host and ensure the server can send emails (sendmail/postfix) or configure PHPMailer to use SMTP.

2) For reliable emailing via Gmail SMTP, it is recommended to replace send_mail.php's sending mechanism with PHPMailer and SMTP using your Gmail app password.
   Example config using PHPMailer:
   - Host: smtp.gmail.com
   - SMTPAuth: true
   - Username: sturox528@gmail.com
   - Password: <your app password>
   - SMTPSecure: tls
   - Port: 587

3) Security note: Do NOT put your Gmail credentials into publicly accessible files. Keep them private and protect the files on your server.

4) The front-end expects to POST forms to send_mail.php. The script will attach any uploaded files and (if provided) the payment screenshot.

5) Files accepted: the file input allows multiple files and most common extensions. The server may need php.ini updates to allow large uploads (upload_max_filesize, post_max_size) if you expect big files.

6) If you want the site to directly open payment apps like PhonePe/Paytm on mobile, you may integrate their deep links or use UPI intent URI as provided in payment.html.

Contact:
Email: sturox528@gmail.com
WhatsApp: 8972548589, 6289278035, 7044111285
