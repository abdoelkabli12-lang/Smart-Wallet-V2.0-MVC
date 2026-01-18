<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Home Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen p-4">
<div class="container mx-auto max-w-6xl">
    <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-12">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full mb-6">
                    <i class="fas fa-lock text-white text-4xl"></i>
                </div>
                <h1 class="text-5xl font-bold text-white mb-4">Welcome to SecureApp</h1>

                <?php if(isset($_SESSION['user_name'])): ?>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 max-w-2xl mx-auto mb-10">
                        <div class="text-center">
                            <p class="text-2xl text-white mb-4">Hello, <strong class="text-yellow-300"><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>!</p>
                            <p class="text-xl text-gray-200 mb-6">Welcome back to your secure dashboard.</p>
                            <a href="index.php?action=logout"
                               class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white font-semibold rounded-full hover:from-red-600 hover:to-pink-700 transition duration-200 transform hover:-translate-y-0.5">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-xl text-gray-200 mb-10 max-w-3xl mx-auto">A secure platform for managing your digital life. Join our community today or sign in to access your personalized dashboard.</p>

                    <div class="flex flex-col sm:flex-row gap-6 justify-center mb-12">
                        <a href="public/login"
                           class="inline-flex items-center justify-center px-10 py-4 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-full hover:from-purple-700 hover:to-blue-700 transition duration-200 transform hover:-translate-y-0.5">
                            <i class="fas fa-sign-in-alt mr-3"></i>Login to Your Account
                        </a>
                        <a href="public/signup"
                           class="inline-flex items-center justify-center px-10 py-4 bg-gradient-to-r from-pink-600 to-orange-500 text-white font-semibold rounded-full hover:from-pink-700 hover:to-orange-600 transition duration-200 transform hover:-translate-y-0.5">
                            <i class="fas fa-user-plus mr-3"></i>Create New Account
                        </a>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center hover:bg-white/20 transition duration-300">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full mb-6">
                            <i class="fas fa-bolt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">Fast & Secure</h3>
                        <p class="text-gray-200">Industry-leading encryption ensures your data is always protected with lightning-fast access.</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center hover:bg-white/20 transition duration-300">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full mb-6">
                            <i class="fas fa-sync-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">Sync Across Devices</h3>
                        <p class="text-gray-200">Access your account from any device with seamless synchronization.</p>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center hover:bg-white/20 transition duration-300">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-green-500 to-teal-500 rounded-full mb-6">
                            <i class="fas fa-shield-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4">Privacy First</h3>
                        <p class="text-gray-200">We never share your personal data with third parties. Your privacy is our priority.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>