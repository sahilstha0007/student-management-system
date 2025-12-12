<div class="max-w-3xl mx-auto py-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Student Details</h1>
        <div class="space-x-3">
            <a href="/students/edit/<?= $student[
                "id"
            ] ?>" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</a>
            <a href="/students" class="text-gray-600 hover:underline">Back</a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h2 class="text-xl font-semibold"><?= $this->escape(
                $student["name"],
            ) ?></h2>
            <p class="text-gray-500"><?= $this->escape(
                $student["department"],
            ) ?></p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-gray-900"><?= $this->escape(
                    $student["email"],
                ) ?></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 text-gray-900"><?= $this->escape(
                    $student["phone"],
                ) ?></dd>
            </div>  
            <div class="col-span-2">
                <dt class="text-sm font-medium text-gray-500">Notes</dt>
                <dd class="mt-1 text-gray-900 bg-gray-50 p-3 rounded">
                    <?= $student["notes"]
                        ? $this->escape($student["notes"])
                        : "No notes." ?>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Joined Date</dt>
                <dd class="mt-1 text-gray-900"><?= date(
                    "M j, Y",
                    strtotime($student["created_at"]),
                ) ?></dd>
            </div>
        </div>
    </div>
</div>
