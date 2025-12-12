<?php
$title = "Register - SMS";
$noLayout = true;
?>
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="flex justify-center">
                <i class="fas fa-user-plus text-blue-600 text-5xl"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Create Account</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Or <a href="/auth/login" class="font-medium text-blue-600 hover:text-blue-500">sign in to existing account</a>
            </p>
        </div>

        <form class="mt-8 space-y-6" method="POST" action="/auth/register">
            <?= $this->csrfField() ?>

            <?php $errors = $this->flash("errors") ?? []; ?>

            <div class="rounded-md shadow-sm -space-y-px">
                <!-- Name -->
                <div>
                    <label class="sr-only">Full Name</label>
                    <input name="name" type="text" required class="appearance-none rounded-t-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Full Name" value="<?= $this->old(
                        "name",
                    ) ?>">
                </div>

                <!-- Email -->
                <div>
                    <label class="sr-only">Email address</label>
                    <input name="email" type="email" required class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Email address" value="<?= $this->old(
                        "email",
                    ) ?>">
                </div>

                <!-- Password -->
                <div>
                    <label class="sr-only">Password</label>
                    <input name="password" type="password" required class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Password (Min 8 chars)">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="sr-only">Confirm Password</label>
                    <input name="confirm_password" type="password" required class="appearance-none rounded-b-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Confirm Password">
                </div>
            </div>

            <!-- Error Display -->
            <?php if (!empty($errors)): ?>
                <div class="text-red-500 text-sm text-center">
                    <?php // Safely handle error array structure
                // Safely handle error array structure
                foreach ($errors as $fieldErrors) {
                        if (is_array($fieldErrors)) {
                            echo $this->escape($fieldErrors[0]) . "<br>";
                        } else {
                            echo $this->escape($fieldErrors) . "<br>";
                        }
                    } ?>
                </div>
            <?php endif; ?>

            <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Register
            </button>
        </form>
    </div>
</div>
