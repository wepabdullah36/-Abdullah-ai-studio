<?php
require_once 'config/db.php';
require_once 'config/mailer.php';

$error = '';
$success = '';

// Check if user ne email submit kiya hai
if (!isset($_SESSION['temp_email'])) {
    header("Location: request-otp.php");
    exit();
}

$email = $_SESSION['temp_email'];
$attempt = isset($_SESSION['otp_attempt']) ? $_SESSION['otp_attempt'] : 0;

// 5 se zyada attempts block karein
if ($attempt >= 5) {
    $error = "❌ Bohot sari galat attempts! Baad mein try karein.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $attempt < 5) {
    $user_otp = trim($_POST['otp']);
    
    // Email se user find karein
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Check OTP expiry
        if (isOTPExpired($user['otp_created_at'])) {
            $error = "⏰ OTP expire ho gaya! Naya OTP manga.";
        } elseif ($user['otp_code'] === $user_otp && !empty($user_otp)) {
            // ✅ OTP bilkul sahi!
            
            // Mark as verified
            $updateStmt = $pdo->prepare("UPDATE users SET otp_code = NULL, is_verified = 1 WHERE id = ?");
            $updateStmt->execute([$user['id']]);
            
            // Session set karein
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['username'] = $user['username'];
            
            // Temporary session clean karein
            unset($_SESSION['temp_email']);
            unset($_SESSION['otp_attempt']);
            
            // Dashboard par bhejo
            header("Location: dashboard.php");
            exit();
        } else {
            // Wrong OTP
            $_SESSION['otp_attempt'] = $attempt + 1;
            $remaining = 5 - ($_SESSION['otp_attempt']);
            $error = "❌ Ghalat Code! $remaining attempts baaki hain.";
        }
    } else {
        $error = "❌ Email nahi mila!";
    }
}

include_once 'includes/header.php';
?>

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="glassmorphism w-full max-w-md p-8 rounded-2xl shadow-2xl">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold mb-2">🔐 Verify Code</h2>
            <p class="text-sm text-gray-400">
                <?php echo htmlspecialchars($email); ?>
            </p>
            <p class="text-xs text-gray-500 mt-2">6-digit code check karein</p>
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
        <?php endif; ?>

        <?php if($attempt < 5): ?>
            <form action="verify-otp.php" method="POST" class="space-y-4">
                <div>
                    <input 
                        type="text" 
                        name="otp" 
                        maxlength="6" 
                        placeholder="000000" 
                        required 
                        autocomplete="off"
                        class="w-full p-4 text-center text-3xl tracking-widest font-mono font-bold rounded-lg bg-gray-900 border border-gray-700 outline-none text-white focus:border-purple-500 transition"
                    >
                </div>
                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 py-3 rounded-lg font-semibold text-white transition-all transform hover:scale-105"
                >
                    ✓ Verify & Login
                </button>
            </form>
        <?php else: ?>
            <div class="bg-yellow-500/20 border border-yellow-500/30 text-yellow-300 p-4 rounded-lg text-sm text-center">
                <p>Bahut sari galat attempts!</p>
                <a href="request-otp.php" class="text-yellow-400 hover:underline mt-2 inline-block">Naya OTP manga →</a>
            </div>
        <?php endif; ?>

        <div class="mt-6 text-center text-sm">
            <p class="text-gray-400">OTP nahi mila?</p>
            <a href="request-otp.php" class="text-blue-400 hover:underline font-semibold">Naya OTP bhejwayein</a>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
