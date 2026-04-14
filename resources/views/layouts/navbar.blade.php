<nav class="fixed top-0 left-0 z-50 w-full h-16 bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    
    <div class="flex items-center justify-between h-full px-4 lg:px-6">

        <!-- LEFT -->
        <div class="flex items-center gap-3">

            <!-- TOGGLE SIDEBAR (MOBILE) -->
            <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                aria-controls="logo-sidebar" type="button"
                class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700">
                
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M2 4h16M2 10h16M2 16h16"
                        clip-rule="evenodd" />
                </svg>
            </button>

            <!-- LOGO -->
            <span class="text-xl font-bold text-gray-800 dark:text-white">
                Stockify
            </span>
        </div>

        <!-- RIGHT -->
        <div class="flex items-center gap-4">

            @auth
                <!-- USER NAME -->
                <span class="hidden sm:block text-gray-700 dark:text-gray-300">
                    {{ auth()->user()->name }}
                </span>

                <!-- AVATAR -->
                <div class="relative">
                    <button type="button"
                        class="flex text-sm bg-gray-800 rounded-full focus:ring-2 focus:ring-gray-300 dark:focus:ring-gray-600"
                        data-dropdown-toggle="user-dropdown">

                        <img class="w-8 h-8 rounded-full"
                            src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}"
                            alt="user">
                    </button>

                    <!-- DROPDOWN -->
                    <div id="user-dropdown"
                        class="hidden z-50 my-4 text-base list-none bg-white divide-y divide-gray-100 rounded shadow dark:bg-gray-700">

                        <div class="px-4 py-3">
                            <span class="block text-sm text-gray-900 dark:text-white">
                                {{ auth()->user()->name }}
                            </span>
                            <span class="block text-sm text-gray-500 truncate dark:text-gray-400">
                                {{ auth()->user()->email }}
                            </span>
                        </div>

                        <ul class="py-1">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button
                                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-red-400">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>

                    </div>
                </div>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="text-sm text-blue-600 hover:underline">
                   Login
                </a>
            @endguest

        </div>

    </div>
</nav>