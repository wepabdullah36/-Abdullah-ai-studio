<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>AI Platform</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="css/style.css">
</head>
<body class="text-gray-100">
    <header class="bg-slate-800/50 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="/" class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 text-white flex items-center justify-center font-bold">AI</div><span class="font-semibold">AI Studio</span></a>
            </div>
            <nav class="flex items-center gap-3">
                <a href="index.php" class="text-sm hover:underline">Home</a>
                <a href="dashboard.php" class="text-sm hover:underline">Dashboard</a>
                <?php if(!empty($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="text-sm hover:underline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="text-sm hover:underline">Login</a>
                    <a href="register.php" class="text-sm hover:underline">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="max-w-7xl mx-auto px-4 py-6">