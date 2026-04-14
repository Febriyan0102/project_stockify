<x-guest-layout>

<div class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900">

    <div class="w-full max-w-md bg-white dark:bg-gray-800 p-6 rounded-xl shadow">

        <!-- TITLE -->
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-6 text-center">
            Register ke Stockify
        </h2>

        <!-- FORM -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NAME -->
            <div class="mb-4">
                <label for="name" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Name
                </label>
                <input type="text" name="name" id="name"
                    value="{{ old('name') }}"
                    class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="Your name"
                    required autofocus>

                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- EMAIL -->
            <div class="mb-4">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Email
                </label>
                <input type="email" name="email" id="email"
                    value="{{ old('email') }}"
                    class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="email@example.com"
                    required>

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- PASSWORD -->
            <div class="mb-4">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Password
                </label>
                <input type="password" name="password" id="password"
                    class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="••••••••"
                    required>

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="mb-5">
                <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Confirm Password
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="••••••••"
                    required>

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- LOGIN LINK -->
            <div class="flex items-center justify-between mb-5">
                <a href="{{ route('login') }}"
                   class="text-sm text-blue-600 hover:underline">
                    Already registered?
                </a>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2.5">
                Register
            </button>

        </form>

    </div>

</div>

</x-guest-layout>
