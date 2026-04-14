<aside id="logo-sidebar"
    class="fixed top-14 left-0 z-40 w-64 h-[calc(100vh-56px)] transition-transform -translate-x-full sm:translate-x-0
    bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700">

    <div class="h-full px-3 py-4 overflow-y-auto">

        <ul class="space-y-2 font-medium">

            <!-- DASHBOARD -->
            <li>
                <a href="{{ url('/dashboard') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('dashboard') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Dashboard
                </a>
            </li>

            <!-- PRODUCTS -->
            <li>
                <a href="{{ route('products.index') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('products*') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Products
                </a>
            </li>

            <!-- CATEGORIES -->
            @auth
            @if(auth()->user()->hasRole(['admin','manager']))
            <li>
                <a href="{{ route('categories.index') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('categories*') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Categories
                </a>
            </li>
            @endif
            @endauth

            <!-- SUPPLIERS -->
            @auth
            @if(auth()->user()->hasRole(['admin','manager']))
            <li>
                <a href="{{ route('suppliers.index') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('suppliers*') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Suppliers
                </a>
            </li>
            @endif
            @endauth

            <!-- STOCK -->
            <li>
                <a href="{{ route('stock-transactions.index') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('stock-transactions*') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Stock In / Out
                </a>
            </li>

            <li>
                <a href="{{ route('stock-opnames.index') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('stock-opnames*') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Stock Opname
                </a>
            </li>

            <!-- REPORT -->
            @auth
            @if(auth()->user()->hasRole(['admin','manager']))
            <li>
                <a href="{{ route('reports.index') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('reports*') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Reports
                </a>
            </li>
            @endif
            @endauth

            <!-- USERS -->
            @auth
            @if(auth()->user()->hasRole('admin'))
            <li>
                <a href="{{ route('users.index') }}"
                   class="flex items-center p-2 rounded-lg
                   {{ request()->is('users*') ? 'bg-gray-100 dark:bg-gray-700 font-semibold' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    Users
                </a>
            </li>
            @endif
            @endauth

        </ul>

        <!-- LOGOUT -->
        @auth
        <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="button"
                    id="btn-logout"
                    class="w-full text-left p-2 text-red-600 rounded-lg hover:bg-red-50 dark:hover:bg-gray-700">
                    Logout
                </button>
            </form>
        </div>
        @endauth

    </div>
</aside>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

.swal2-confirm {
    background-color: #2563eb !important;
    border: none !important;
    box-shadow: none !important;
}


.swal2-confirm:hover {
    background-color: #2563eb !important;
}


.swal2-confirm:focus {
    box-shadow: none !important;
    outline: none !important;
}


.swal2-cancel {
    background-color: #d41414 !important;
    border: none !important;
}

.swal2-cancel:hover {
    background-color: #eb2525 !important;
}
</style>

<script>
document.getElementById('btn-logout').addEventListener('click', function () {

    Swal.fire({
        title: 'Yakin mau logout?',
        text: "Sesi kamu akan berakhir",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, logout',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });

});
</script>