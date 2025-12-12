<?php $title = "Dashboard"; ?>
<div class="py-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-2 text-sm text-gray-700">
            Welcome back, <?= $this->escape(
                $_SESSION["user_name"] ?? "User",
            ) ?>!
        </p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Students -->
        <div class="bg-white overflow-hidden shadow rounded-lg p-5 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Total Students</dt>
                    <dd class="text-3xl font-semibold text-gray-900"><?= $totalStudents ?></dd>
                </div>
            </div>
        </div>

        <!-- Departments -->
        <div class="bg-white overflow-hidden shadow rounded-lg p-5 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                    <i class="fas fa-building text-green-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Departments</dt>
                    <dd class="text-3xl font-semibold text-gray-900"><?= $totalDepartments ?></dd>
                </div>
            </div>
        </div>

        <!-- Today's Additions -->
        <div class="bg-white overflow-hidden shadow rounded-lg p-5 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-100 rounded-md p-3">
                    <i class="fas fa-calendar-day text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Added Today</dt>
                    <dd class="text-3xl font-semibold text-gray-900"><?= $todayAdditions ?></dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Paginated Student List -->
    <div class="bg-white shadow rounded-lg flex flex-col">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6 flex justify-between items-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Student Directory</h3>
            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                Page <?= $currentPage ?> of <?= $totalPages ?>
            </span>
        </div>

        <ul class="divide-y divide-gray-200 flex-1">
            <?php if (!empty($recentStudents)): ?>
                <?php foreach ($recentStudents as $student): ?>
                <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 transition duration-150">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center min-w-0">
                            <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">
                                <?= substr($student["name"], 0, 1) ?>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-indigo-600 truncate">
                                    <?= $this->escape($student["name"]) ?>
                                </div>
                                <div class="flex items-center text-xs text-gray-500 mt-0.5">
                                    <i class="fas fa-envelope mr-1.5 text-gray-400"></i>
                                    <?= $this->escape($student["email"]) ?>
                                </div>
                            </div>
                        </div>
                        <div class="ml-4 flex-shrink-0 flex flex-col items-end">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 mb-1">
                                <?= $this->escape($student["department"]) ?>
                            </span>
                            <span class="text-xs text-gray-400">
                                <?= date(
                                    "M j, Y",
                                    strtotime($student["created_at"]),
                                ) ?>
                            </span>
                        </div>
                    </div>
                </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="px-4 py-8 text-center text-gray-500">
                    No students found.
                </li>
            <?php endif; ?>
        </ul>

        <!-- Pagination Controls -->
        <?php if ($totalPages > 1): ?>
        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 sm:px-6 rounded-b-lg">
            <div class="flex items-center justify-between">
                <!-- Mobile Pagination -->
                <div class="flex-1 flex justify-between sm:hidden">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?= $currentPage -
                            1 ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</a>
                    <?php else: ?>
                        <span class="opacity-50 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-gray-100">Previous</span>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?= $currentPage +
                            1 ?>" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</a>
                    <?php else: ?>
                        <span class="opacity-50 ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-gray-100">Next</span>
                    <?php endif; ?>
                </div>

                <!-- Desktop Pagination -->
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing page <span class="font-medium"><?= $currentPage ?></span> of <span class="font-medium"><?= $totalPages ?></span>
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <!-- Previous -->
                            <?php if ($currentPage > 1): ?>
                                <a href="?page=<?= $currentPage -
                                    1 ?>" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <span class="sr-only">Previous</span>
                                    <i class="fas fa-chevron-left h-5 w-5"></i>
                                </a>
                            <?php else: ?>
                                <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-gray-100 text-sm font-medium text-gray-400 cursor-not-allowed">
                                    <i class="fas fa-chevron-left h-5 w-5"></i>
                                </span>
                            <?php endif; ?>

                            <!-- Next -->
                            <?php if ($currentPage < $totalPages): ?>
                                <a href="?page=<?= $currentPage +
                                    1 ?>" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <span class="sr-only">Next</span>
                                    <i class="fas fa-chevron-right h-5 w-5"></i>
                                </a>
                            <?php else: ?>
                                <span class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-gray-100 text-sm font-medium text-gray-400 cursor-not-allowed">
                                    <i class="fas fa-chevron-right h-5 w-5"></i>
                                </span>
                            <?php endif; ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
