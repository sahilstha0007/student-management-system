<div class="max-w-2xl mx-auto py-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Edit Student</h1>
        <a href="/students" class="text-blue-600 hover:underline">Back to List</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="/students/edit/<?= $student["id"] ?>">
            <?= $this->csrfField() ?>

            <?php $errors = $this->flash("errors") ?? []; ?>

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="name" value="<?= $this->old(
                        "name",
                        $student["name"],
                    ) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="<?= $this->old(
                        "email",
                        $student["email"],
                    ) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" name="phone" value="<?= $this->old(
                        "phone",
                        $student["phone"],
                    ) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Department</label>
                    <input type="text" name="department" value="<?= $this->old(
                        "department",
                        $student["department"],
                    ) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border"><?= $this->old(
                        "notes",
                        $student["notes"],
                    ) ?></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Student</button>
                </div>
            </div>
        </form>
    </div>
</div>
