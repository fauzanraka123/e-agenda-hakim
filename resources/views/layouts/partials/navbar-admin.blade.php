{{-- Navbar Admin --}}
<header class="flex h-16 items-center justify-between border-b border-gray-100 bg-white px-6 shadow-sm">

    {{-- Hamburger (mobile) --}}
    <button @click="sidebarOpen = !sidebarOpen"
            class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 lg:hidden"
            aria-label="Toggle sidebar">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    {{-- Page Title --}}
    <div class="hidden lg:block">
        <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
    </div>

    {{-- Right Actions --}}
    <div class="flex items-center gap-3" x-data="{ dropdownOpen: false }">

        {{-- Date --}}
        <span class="hidden text-sm text-gray-500 sm:block">
            {{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y') }}
        </span>

        {{-- Divider --}}
        <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

        {{-- User Dropdown --}}
        <div class="relative">
            <button @click="dropdownOpen = !dropdownOpen"
                    class="flex items-center gap-2 rounded-xl p-1.5 transition hover:bg-gray-50">
                <img src="{{ auth()->user()->avatar_url }}" alt="Avatar"
                     class="h-8 w-8 rounded-full object-cover ring-2 ring-blue-100">
                <div class="hidden text-left sm:block">
                    <p class="text-sm font-semibold text-gray-800 leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 leading-tight">Admin / Panitera</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            {{-- Dropdown Menu --}}
            <div x-show="dropdownOpen"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 @click.outside="dropdownOpen = false"
                 class="absolute right-0 mt-2 w-48 origin-top-right rounded-xl bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 z-50">

                <div class="border-b border-gray-100 px-4 py-2">
                    <p class="text-xs font-medium text-gray-500">Masuk sebagai</p>
                    <p class="truncate text-sm font-semibold text-gray-800">{{ auth()->user()->email }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
