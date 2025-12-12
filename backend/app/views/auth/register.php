<?php
$title = "Create Account - SMS";
$noLayout = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

<div class="max-w-md w-full space-y-8 p-8 bg-white shadow-lg rounded-xl">
    <div>
        <div class="flex justify-center">
            <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-plus text-blue-600 text-3xl"></i>
            </div>
        </div>
        <h2 class="mt-4 text-center text-3xl font-extrabold text-gray-900">
            Create Account
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Join the Student Management System
        </p>
    </div>

    <form class="mt-8 space-y-6" method="POST" action="/auth/register">
        <?= $this->csrfField() ?>

        <div class="space-y-4">
            <!-- Full Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400"></i>
                    </div>
                    <input type="text" name="name" id="name" required
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2 border"
                           placeholder="John Doe"
                           value="<?= $this->old("name") ?>">
                </div>
                <?php if (isset($errors["name"])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= $errors[
                        "name"
                    ][0] ?></p>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input type="email" name="email" id="email" required
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2 border"
                           placeholder="you@example.com"
                           value="<?= $this->old("email") ?>">
                </div>
                <?php if (isset($errors["email"])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= $errors[
                        "email"
                    ][0] ?></p>
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" name="password" id="password" required
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2 border"
                           placeholder="•••••••• (Min 6 chars)">
                </div>
                <?php if (isset($errors["password"])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= $errors[
                        "password"
                    ][0] ?></p>
                <?php endif; ?>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input type="password" name="confirm_password" id="confirm_password" required
                           class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2 border"
                           placeholder="••••••••">
                </div>
                <?php if (isset($errors["confirm_password"])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= $errors[
                        "confirm_password"
                    ][0] ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <button type="submit" class="group relative w-full flex justify-center py-2.5 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <i class="fas fa-user-plus text-blue-500 group-hover:text-blue-400"></i>
                </span>
                Create Account
            </button>
        </div>

        <div class="text-center mt-4">
            <span class="text-sm text-gray-600">Already have an account? </span>
            <a href="/auth/login" class="font-medium text-blue-600 hover:text-blue-500">
                Sign in here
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
    // Logic to show PHP Flash Messages as Toasts
    <?php if ($error = $this->flash("error")): ?>
        Toastify({
            text: "<?= $this->escape(is_array($error) ? $error[0] : $error) ?>",
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            style: { background: "#EF4444" } // Red
        }).showToast();
    <?php endif; ?>

    <?php if ($success = $this->flash("success")): ?>
        Toastify({
            text: "<?= $this->escape($success) ?>",
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            style: { background: "#10B981" } // Green
        }).showToast();
    <?php endif; ?>
</script>

</body>
</html>
