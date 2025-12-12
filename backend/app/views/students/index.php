<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Students</h1>
        <a href="/students/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Add Student
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <form method="GET" action="/students" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="search" placeholder="Search..." value="<?= $this->escape(
                $search,
            ) ?>" class="border p-2 rounded w-full">

            <!-- Updated Dropdown -->
            <select name="department" class="border p-2 rounded w-full bg-white">
                <option value="">All Departments</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= $this->escape(
                        $dept,
                    ) ?>" <?= $department === $dept ? "selected" : "" ?>>
                        <?= $this->escape($dept) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Filter</button>
        </form>
    </div>

    <!-- Table (Same as before) -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($students as $student): ?>
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900"><?= $this->escape(
                            $student["name"],
                        ) ?></div>
                        <div class="text-sm text-gray-500">ID: <?= $student[
                            "id"
                        ] ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900"><?= $this->escape(
                            $student["email"],
                        ) ?></div>
                        <div class="text-sm text-gray-500"><?= $this->escape(
                            $student["phone"],
                        ) ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <?= $this->escape($student["department"]) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium">
                        <a href="/students/view/<?= $student[
                            "id"
                        ] ?>" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                        <a href="/students/edit/<?= $student[
                            "id"
                        ] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                        <form method="POST" action="/students/delete/<?= $student[
                            "id"
                        ] ?>" class="inline" onsubmit="return confirm('Delete this student?');">
                            <?= $this->csrfField() ?>
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
