<?php include_once 'includes/header.php'; ?>
<div class="min-h-screen flex flex-col items-center justify-center text-center px-4">
    <div class="mb-8">
        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 text-white flex items-center justify-center font-bold text-3xl mx-auto mb-4">AI</div>
    </div>
    
    <h1 class="text-5xl font-extrabold mb-4 bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
        Abdullah AI Studio
    </h1>
    
    <p class="text-gray-400 max-w-md mb-8 text-lg">
        🎨 AI-Powered Photo Editing Platform
    </p>
    
    <div class="flex flex-col gap-4 w-full max-w-sm">
        <a href="request-otp.php" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 px-6 py-4 rounded-lg font-semibold text-white transition-all transform hover:scale-105 shadow-lg">
            🚀 Start Editing
        </a>
        <a href="login.php" class="bg-gray-800 hover:bg-gray-700 px-6 py-4 rounded-lg font-semibold text-white transition-all">
            🔑 Direct Login
        </a>
    </div>
    
    <div class="mt-12 max-w-2xl grid grid-cols-3 gap-4 text-center">
        <div>
            <p class="text-2xl mb-2">⚡</p>
            <p class="text-sm text-gray-400">Email-based Login</p>
        </div>
        <div>
            <p class="text-2xl mb-2">🔐</p>
            <p class="text-sm text-gray-400">OTP Verification</p>
        </div>
        <div>
            <p class="text-2xl mb-2">🎯</p>
            <p class="text-sm text-gray-400">Secure & Fast</p>
        </div>
    </div>
</div>
<?php include_once 'includes/footer.php'; ?>