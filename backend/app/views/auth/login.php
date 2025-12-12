<?php
$title = "Login - Student Management System";
$noLayout = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

<div class="max-w-md w-full space-y-8 p-8 bg-white shadow-lg rounded-xl">
    <div>
        <div class="flex justify-center">
            <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-graduation-cap text-blue-600 text-3xl"></i>
            </div>
        </div>
        <h2 class="mt-4 text-center text-3xl font-extrabold text-gray-900">
            Welcome Back
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Sign in to access your dashboard
        </p>
    </div>

    <form class="mt-8 space-y-6" method="POST" action="/auth/login">
        <?= $this->csrfField() ?>

        <div class="space-y-4">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2 border"
                           value="<?= $this->old("email") ?>"
                           placeholder="you@example.com">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2 border"
                           placeholder="••••••••">
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="group relative w-full flex justify-center py-2.5 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <i class="fas fa-sign-in-alt text-blue-500 group-hover:text-blue-400"></i>
                </span>
                Sign in
            </button>
        </div>

        <div class="text-center mt-4">
            <span class="text-sm text-gray-600">New here? </span>
            <a href="/auth/register" class="font-medium text-blue-600 hover:text-blue-500">
                Create an account
            </a>
        </div>

        <div class="text-center">
            <a href="/" class="text-xs text-gray-400 hover:text-gray-600 transition">
                &larr; Back to Home
            </a>
        </div>
    </form>
</div>

<!-- Toastify JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
    <?php if ($error = $this->flash("error")): ?>
        Toastify({
            text: "<?= $this->escape(is_array($error) ? $error[0] : $error) ?>",
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            style: { background: "#EF4444" }
        }).showToast();
    <?php endif; ?>

    <?php if ($success = $this->flash("success")): ?>
        Toastify({
            text: "<?= $this->escape($success) ?>",
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            style: { background: "#10B981" }
        }).showToast();
    <?php endif; ?>
</script>

</body>
</html>
