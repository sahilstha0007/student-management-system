<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->escape($title ?? "Student Management System") ?></title>
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<body class="h-full">
    <?php if (isset($noLayout) && $noLayout): ?>
        <?= $content ?>
    <?php else: ?>

    <div class="min-h-full">
        <!-- Sidebar (Desktop) -->
        <div class="hidden md:fixed md:inset-y-0 md:flex md:w-64 md:flex-col">
            <div class="flex min-h-0 flex-1 flex-col bg-gray-800">
                <div class="flex h-16 flex-shrink-0 items-center bg-gray-900 px-4">
                    <i class="fas fa-graduation-cap text-blue-400 text-2xl mr-3"></i>
                    <h1 class="text-white font-bold text-xl">SMS Admin</h1>
                </div>
                <div class="flex flex-1 flex-col overflow-y-auto">
                    <nav class="flex-1 space-y-1 px-2 py-4">
                        <?php
                        $uri = $_SERVER["REQUEST_URI"] ?? "/";
                        $isDashboard = $uri === "/dashboard" || $uri === "/";
                        $isStudents = strpos($uri, "/students") === 0;
                        $isAdmin = ($_SESSION["user_role"] ?? "") === "admin";
                        ?>

                        <a href="/dashboard" class="<?= $isDashboard
                            ? "bg-gray-900 text-white"
                            : "text-gray-300 hover:bg-gray-700 hover:text-white" ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-home mr-3 flex-shrink-0 h-6 w-6 text-center pt-1"></i>
                            Dashboard
                        </a>

                        <?php if ($isAdmin): ?>
                        <a href="/students" class="<?= $isStudents
                            ? "bg-gray-900 text-white"
                            : "text-gray-300 hover:bg-gray-700 hover:text-white" ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-users mr-3 flex-shrink-0 h-6 w-6 text-center pt-1"></i>
                            Students
                        </a>
                        <?php endif; ?>
                    </nav>
                </div>
                <div class="bg-gray-900 px-4 py-4">
                     <a href="/auth/logout" class="text-gray-300 hover:text-white flex items-center text-sm font-medium">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Sign Out
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Header -->
        <div class="flex flex-col md:pl-64">
            <div class="sticky top-0 z-10 flex h-16 flex-shrink-0 bg-white shadow">
                <div class="flex flex-1 justify-between px-4">
                    <div class="flex flex-1 items-center">
                        <h2 class="text-lg font-semibold text-gray-800"><?= $this->escape(
                            $title ?? "Dashboard",
                        ) ?></h2>
                    </div>
                    <div class="ml-4 flex items-center md:hidden">
                        <button type="button" onclick="document.querySelector('.md\\:hidden.sidebar-mobile').classList.toggle('hidden')" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                    <div class="hidden md:ml-4 md:flex md:items-center">
                        <span class="text-sm text-gray-500 mr-2">Logged in as</span>
                        <span class="text-sm font-medium text-gray-900"><?= $this->escape(
                            $_SESSION["user_name"] ?? "User",
                        ) ?></span>
                    </div>
                </div>
            </div>

            <!-- Mobile Sidebar -->
            <div class="sidebar-mobile hidden fixed inset-0 z-40 md:hidden" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-gray-600 bg-opacity-75" onclick="this.parentElement.classList.add('hidden')"></div>
                <div class="relative flex w-full max-w-xs flex-1 flex-col bg-gray-800 pt-5 pb-4">
                    <div class="flex items-center justify-between px-4">
                        <div class="text-white font-bold text-xl">SMS Admin</div>
                        <button onclick="this.closest('.sidebar-mobile').classList.add('hidden')" class="text-white">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <nav class="mt-5 space-y-1 px-2">
                        <a href="/dashboard" class="text-white block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
                        <?php if ($isAdmin): ?>
                        <a href="/students" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Students</a>
                        <?php endif; ?>
                        <a href="/auth/logout" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium mt-4">Sign Out</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <main class="flex-1">
                <div class="py-6">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 md:px-8">
                        <?= $content ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <?php endif; ?>

    <!-- Toastify Logic for Dashboard -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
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

        <?php if ($error = $this->flash("error")): ?>
            Toastify({
                text: "<?= $this->escape($error) ?>",
                duration: 4000,
                close: true,
                gravity: "top",
                position: "right",
                style: { background: "#EF4444" }
            }).showToast();
        <?php endif; ?>
    </script>
</body>
</html>
