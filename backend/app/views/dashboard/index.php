<?php $title = "Dashboard"; ?>
<div class="py-6">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-2 text-sm text-gray-700">
            Welcome back, <?= $this->escape(
                $_SESSION["user_name"] ?? "Admin",
            ) ?>!
        </p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Students -->
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Total Students</dt>
                    <dd class="text-3xl font-semibold text-gray-900"><?= $totalStudents ?></dd>
                </div>
            </div>
        </div>

        <!-- Departments -->
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                    <i class="fas fa-building text-white text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Departments</dt>
                    <dd class="text-3xl font-semibold text-gray-900"><?= $totalDepartments ?></dd>
                </div>
            </div>
        </div>

        <!-- Today's Additions -->
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                    <i class="fas fa-calendar-day text-white text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Added Today</dt>
                    <dd class="text-3xl font-semibold text-gray-900"><?= $todayAdditions ?></dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Recently Added Students</h3>
        </div>
        <ul class="divide-y divide-gray-200">
            <?php foreach ($recentStudents as $student): ?>
            <li class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium text-blue-600 truncate">
                        <?= $this->escape($student["name"]) ?>
                    </div>
                    <div class="ml-2 flex-shrink-0 flex">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            <?= $this->escape($student["department"]) ?>
                        </span>
                    </div>
                </div>
                <div class="mt-2 sm:flex sm:justify-between">
                    <div class="sm:flex">
                        <p class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-envelope mr-1.5 text-gray-400"></i>
                            <?= $this->escape($student["email"]) ?>
                        </p>
                    </div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
