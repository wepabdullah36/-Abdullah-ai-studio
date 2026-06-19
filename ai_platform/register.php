<?php
include_once 'includes/header.php';
require_once 'config/db.php';
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $alternateEmail = trim($_POST['alternate_email'] ?? '');
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        // SQL query mein 'password' column name sahi kar diya gaya hai
        $stmt = $pdo->prepare("INSERT INTO users (username, email, alternate_email, password, role) VALUES (?, ?, ?, ?, 'user')");
        $stmt->execute([$username, $email, $alternateEmail ?: null, $password]);
        $success = "Registration successful! Aap ab login kar sakte hain.";
    } catch (PDOException $e) {
        $error = "Username or Email already exists.";
    }
}
?>
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="glassmorphism w-full max-w-md p-8 rounded-2xl shadow-2xl">
        <h2 class="text-3xl font-bold text-center mb-6">Sign Up</h2>
        <?php if($error): ?> <div class="bg-red-500/20 text-red-300 p-3 rounded-lg mb-4 text-sm"><?= $error ?></div> <?php endif; ?>
        <?php if($success): ?> <div class="bg-green-500/20 text-green-300 p-3 rounded-lg mb-4 text-sm"><?= $success ?></div> <?php endif; ?>
        <form action="register.php" method="POST" class="space-y-4">
            <input type="text" name="username" placeholder="Username" required class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 outline-none text-white">
            <input type="email" name="email" placeholder="Email" required class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 outline-none text-white">
            <input type="email" name="alternate_email" placeholder="Alternate Email (optional)" class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 outline-none text-white">
            <input type="password" name="password" placeholder="Password" required class="w-full p-3 rounded-lg bg-gray-900 border border-gray-700 outline-none text-white">
            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 py-3 rounded-lg font-semibold">Register</button>
        </form>
    </div>
</div>
<?php include_once 'includes/footer.php'; ?>