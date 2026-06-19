<?php
require_once 'config/db.php';
require_once 'config/mailer.php';

$error = '';
$success = '';
$email_submitted = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $email_submitted = $email;
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Ghalat email format!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        // OTP generate karein
        $otp = generateOTP();
        $currentTime = date('Y-m-d H:i:s');
        
        if ($user) {
            // Existing user - update OTP
            $updateStmt = $pdo->prepare("UPDATE users SET otp_code = ?, otp_created_at = ? WHERE email = ?");
            $updateStmt->execute([$otp, $currentTime, $email]);
        } else {
            // New user - create record with OTP
            $insertStmt = $pdo->prepare("INSERT INTO users (email, otp_code, otp_created_at, is_verified) VALUES (?, ?, ?, 0)");
            $insertStmt->execute([$email, $otp, $currentTime]);
        }
        
        // Email send karein
        if (sendOTPEmail($email, $otp)) {
            $_SESSION['temp_email'] = $email;
            $_SESSION['otp_attempt'] = 0;
            $success = "✅ OTP aapke email par bhej diya gaya! Check karein.";
            $email_submitted = '';
        } else {
            $error = "❌ Email send nahi ho saki. Baad mein try karein.";
        }
    }
}

include_once 'includes/header.php';
?>

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="glassmorphism w-full max-w-md p-8 rounded-2xl shadow-2xl">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold mb-2">🔐 Verification</h2>
            <p class="text-sm text-gray-400">Apni email enter karein</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-500/20 text-red-300 p-3 rounded-lg mb-4 text-sm border border-red-500/30">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="bg-green-500/20 text-green-300 p-3 rounded-lg mb-4 text-sm border border-green-500/30">
                <?= $success ?>
            </div>
            <div class="text-center text-sm text-gray-400 mb-4">
                <p>OTP verify karne ke liye:</p>
                <a href="verify-otp.php" class="text-blue-400 hover:underline font-semibold">Go to Verification →</a>
            </div>
        <?php endif; ?>

        <form action="request-otp.php" method="POST" class="space-y-4">
            <div>
                <input 
                    type="email" 
                    name="email" 
                    placeholder="your@email.com" 
                    value="<?= htmlspecialchars($email_submitted) ?>"
                    required 
                    class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 outline-none text-white focus:border-blue-500 transition"
                >
            </div>
            <button 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 py-3 rounded-lg font-semibold text-white transition-all transform hover:scale-105"
            >
                📧 OTP Bhejein
            </button>
        </form>

        <p class="text-center text-sm text-gray-400 mt-6">
            Pehle se account hai? 
            <a href="login.php" class="text-blue-400 hover:underline">Login karein</a>
        </p>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
