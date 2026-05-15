<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Bwarak Secure</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #15803d 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md px-6 py-3 rounded-2xl">
                <i class="fa-solid fa-shield-halved text-4xl text-white"></i>
                <div>
                    <h1 class="text-3xl font-bold text-white">Bwarak Secure</h1>
                    <p class="text-white/80 text-sm">Community Policing</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <h2 class="text-2xl font-semibold text-gray-800 text-center mb-2">Create Account</h2>
                <p class="text-gray-500 text-center mb-8">Join Bwarak Secure Community</p>

                <?php if(isset($_GET['error'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <?php if(isset($_GET['success'])): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm">
                        Account created successfully! You can now login.
                    </div>
                <?php endif; ?>

                <form action="register_process.php" method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="full_name" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-green-500"
                               placeholder="Enter your full name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" name="phone_number" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-green-500"
                               placeholder="08012345678">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email (Optional)</label>
                        <input type="email" name="email"
                               class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-green-500"
                               placeholder="your@email.com">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-green-500"
                               placeholder="Create strong password">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-green-500"
                               placeholder="Confirm password">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" class="w-full px-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:border-green-500">
                            <option value="citizen">Citizen / Resident</option>
                            <option value="student">Student (FUEP)</option>
                            <option value="vigilante">Vigilante</option>
                            <option value="community_head">Community Head</option>
                        </select>
                    </div>

                    <button type="submit" name="register"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-4 rounded-2xl transition duration-300">
                        Create Account
                    </button>
                </form>

                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Already have an account? 
                        <a href="login.php" class="text-green-600 font-medium hover:underline">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple password match validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            if (pass !== confirm) {
                e.preventDefault();
                alert("Passwords do not match!");
            }
        });
    </script>
</body>
</html>