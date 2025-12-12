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
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center">

<div class="max-w-md w-full space-y-8 p-8 bg-white shadow-lg rounded-lg">
    <div>
        <div class="flex justify-center">
            <i class="fas fa-graduation-cap text-blue-600 text-5xl"></i>
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Student Management System
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Sign in to your account
        </p>
    </div>

    <form class="mt-8 space-y-6" method="POST" action="/auth/login">
        <?= $this->csrfField() ?>

        <?php if ($error = $this->flash("error")): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <?= $this->escape(is_array($error) ? $error[0] : $error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success = $this->flash("success")): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <?= $this->escape($success) ?>
            </div>
        <?php endif; ?>

        <div class="rounded-md shadow-sm -space-y-px">
            <div>
                <label for="email" class="sr-only">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" required
                       class="appearance-none rounded-t-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                       value="<?= $this->old("email") ?>"
                       placeholder="Email address">
            </div>
            <div>
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       class="appearance-none rounded-b-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                       placeholder="Password">
            </div>
        </div>

        <div>
            <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Sign in
            </button>
        </div>

        <div class="text-center mt-4">
            <a href="/auth/register" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                Don't have an account? Register here
            </a>
        </div>

        <div class="text-center mt-2">
            <a href="/" class="text-xs text-gray-400 hover:text-gray-600">
                Back to Home
            </a>
        </div>
    </form>
</div>

</body>
</html>
