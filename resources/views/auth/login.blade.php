<x-guest-layout>

<div class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900">

    <div class="w-full max-w-md bg-white dark:bg-gray-800 p-6 rounded-xl shadow">

        <!-- TITLE -->
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-6 text-center">
            Login ke Stockify
        </h2>

        <!-- ✅ NOTIF SUCCESS DARI REGISTER -->
        @if(session('success'))
            <div class="mb-4 p-3 text-green-800 bg-green-100 rounded-lg text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- SESSION STATUS -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- EMAIL -->
            <div class="mb-4">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                    Email
                </label>
                <input type="email" name="email" id="email"
                    value="{{ old('email') }}"
                    class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="email@example.com"
                    required autofocus>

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

            <!-- REMEMBER + FORGOT -->
            <div class="flex items-center justify-between mb-5">

                <label class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                    <input type="checkbox" name="remember"
                        class="w-4 h-4 mr-2 border-gray-300 rounded">
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-blue-600 hover:underline">
                        Forgot password?
                    </a>
                @endif

            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-4 py-2.5">
                Login
            </button>

            <!-- REGISTER LINK -->
            <p class="text-sm text-center mt-4 text-gray-600 dark:text-gray-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">
                    Daftar sekarang
                </a>
            </p>

        </form>

    </div>

</div>

</x-guest-layout>