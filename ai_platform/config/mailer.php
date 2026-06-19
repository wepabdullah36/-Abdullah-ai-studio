<?php
// Email Configuration - Simple OTP Sender

function sendOTPEmail($email, $otp) {
    // Port 25 ka error khatam karne ke liye settings direct force karein
    ini_set("SMTP", "localhost");
    ini_set("smtp_port", "1025");
    
    // Email details
    $subject = "🔐 Your AI Studio Verification Code";
    
    $htmlBody = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #0B0F19; color: #fff; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #1a1f2e; border-radius: 10px; }
            .header { text-align: center; margin-bottom: 30px; }
            .otp-code { 
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                padding: 20px;
                border-radius: 8px;
                text-align: center;
                font-size: 32px;
                font-weight: bold;
                letter-spacing: 5px;
                margin: 20px 0;
            }
            .footer { text-align: center; color: #888; font-size: 12px; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>AI Studio Verification</h2>
                <p>Welcome back! Yeh aapka verification code hai:</p>
            </div>
            
            <div class='otp-code'>$otp</div>
            
            <p style='text-align: center; color: #aaa;'>
                Yeh code sirf <strong>10 minutes</strong> ke liye valid hai.
            </p>
            
            <div class='footer'>
                &copy; 2026 AI Studio. All rights reserved.
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@aistudio.com" . "\r\n";
    $headers .= "Reply-To: support@aistudio.com" . "\r\n";
    
    // Email send karein
    if (mail($email, $subject, $htmlBody, $headers)) {
        return true;
    } else {
        return false;
    }
}

// OTP generate function
function generateOTP() {
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

// OTP expiry check (10 minutes)
function isOTPExpired($createdAt) {
    $createdTime = strtotime($createdAt);
    $currentTime = time();
    $diffMinutes = ($currentTime - $createdTime) / 60;
    
    return $diffMinutes > 10;
}
?>