<nav class="bg-white shadow-md border-b-2" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold text-green-600">
                OnlineStore
            </a>

            <!-- Burger button (shown on mobile only) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Desktop Nav -->
            <div class="hidden sm:flex items-center space-x-4">
                <div class="hidden sm:flex space-x-4">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Home</a>
                    <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Dashboard</a>
                    {{-- <a href="{{ url('/products') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Products</a>
                    <a href="{{ url('/cart') }}" class="text-gray-700 hover:text-green-600 px-3 py-2 text-sm font-medium">Cart</a> --}}
                </div>

                <!-- Auth (desktop only) -->
                <div class="hidden sm:flex items-center space-x-2">
                    @auth
                        <span class="text-gray-700 text-sm">Hi, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-green-600 px-3">Login</a>
                        <a href="{{ route('register') }}" class="text-sm text-gray-700 hover:text-green-600 px-3">Register</a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" class="sm:hidden mt-2 space-y-1">
            <a href="{{ url('/') }}" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-sm">Home</a>
            <a href="{{ url('/products') }}" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-sm">Products</a>
            <a href="{{ url('/cart') }}" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-sm">Cart</a>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="px-3">
                    @csrf
                    <button class="w-full text-left text-red-600 py-2 text-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-sm">Login</a>
                <a href="{{ route('register') }}" class="block text-gray-700 hover:text-green-600 px-3 py-2 text-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>
