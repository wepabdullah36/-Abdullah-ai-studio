<?php
require_once 'config/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR alternate_email = ?");
    $stmt->execute([$email, $email]);
    $user = $stmt->fetch();

    // Aapke table structure ke mutabiq password check (password_hash check)
    if ($user && password_verify($password, $user['password'])) {
        // Direct session start karein jo dashboard.php mangta hai
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        session_regenerate_id(true);
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Ghalat Email ya Password!";
    }
}

include_once 'includes/header.php';
?>
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="glassmorphism w-full max-w-md p-8 rounded-2xl shadow-2xl">
        <h2 class="text-3xl font-bold text-center mb-6">User Login</h2>
        <?php if($error): ?>
            <div class="bg-red-500/20 text-red-300 p-3 rounded-lg mb-4 text-sm"><?= $error ?></div>
        <?php endif; ?>
        <form action="login.php" method="POST" class="space-y-4">
            <input type="email" name="email" placeholder="Email Address" required class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 outline-none text-white">
            <input type="password" name="password" placeholder="Password" required class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 outline-none text-white">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-lg font-semibold text-white transition-all">Login</button>
        </form>
    </div>
</div>
<?php include_once 'includes/footer.php'; ?>