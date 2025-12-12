<div class="max-w-2xl mx-auto py-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Add Student</h1>
        <a href="/students" class="text-blue-600 hover:underline">Back to List</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="/students/create">
            <?= $this->csrfField() ?>

            <?php $errors = $this->flash("errors") ?? []; ?>

            <div class="grid grid-cols-1 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="name" value="<?= $this->old(
                        "name",
                    ) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    <?php if (
                        isset($errors["name"])
                    ): ?><p class="text-red-500 text-xs mt-1"><?= $errors[
    "name"
][0] ?></p><?php endif; ?>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="<?= $this->old(
                        "email",
                    ) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    <?php if (
                        isset($errors["email"])
                    ): ?><p class="text-red-500 text-xs mt-1"><?= $errors[
    "email"
][0] ?></p><?php endif; ?>
                </div>

                <!-- Password Field (Required for Creation) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Assign Password</label>
                    <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    <?php if (
                        isset($errors["password"])
                    ): ?><p class="text-red-500 text-xs mt-1"><?= $errors[
    "password"
][0] ?></p><?php endif; ?>
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" name="phone" value="<?= $this->old(
                        "phone",
                    ) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    <?php if (
                        isset($errors["phone"])
                    ): ?><p class="text-red-500 text-xs mt-1"><?= $errors[
    "phone"
][0] ?></p><?php endif; ?>
                </div>

                <!-- Department Dropdown -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Department</label>
                    <select name="department" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border bg-white">
                        <option value="">Select a Department</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $this->escape(
                                $dept,
                            ) ?>" <?= $this->old("department") === $dept
    ? "selected"
    : "" ?>>
                                <?= $this->escape($dept) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (
                        isset($errors["department"])
                    ): ?><p class="text-red-500 text-xs mt-1"><?= $errors[
    "department"
][0] ?></p><?php endif; ?>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border"><?= $this->old(
                        "notes",
                    ) ?></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save Student</button>
                </div>
            </div>
        </form>
    </div>
</div>
