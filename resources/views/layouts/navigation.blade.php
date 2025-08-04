<nav x-data="{ open: false }" class="bg-primary border-b border-gray-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex justify-between h-20 items-center">
            <!-- Kiri: Logo dan Menu -->
            <div class="flex items-center space-x-8">
                <!-- Logo teks sederhana -->
              <a href="{{ url('/') }}" class="shrink-0">
<img src="{{ asset('images/logoweb.gif') }}" alt="Logo Kelurahan" class="h-14 w-auto">
</a>


                <!-- Desktop Menu -->
                <div class="hidden sm:flex space-x-6">
                    <x-nav-link :href="url('/')" :active="request()->is('/')" class="text-white hover:text-secondary text-lg">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.index')" class="text-white hover:text-secondary text-lg">
                        {{ __('Artikel') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/peta')" :active="request()->is('peta')" class="text-white hover:text-secondary text-lg">
                        {{ __('Peta') }}
                    </x-nav-link>
                    <x-nav-link :href="route('pelayanan')" :active="request()->is('pelayanan')" class="text-white hover:text-secondary text-lg">
    {{ __('Pelayanan') }}
</x-nav-link>

                </div>
            </div>

            <!-- Kanan: Auth Menu -->
            <div class="hidden sm:flex items-center ml-auto space-x-4">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm font-medium text-white hover:text-secondary focus:outline-none transition">
                                <div>{{ Auth::user()->name }}</div>
                                <svg class="ml-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-sm text-white hover:text-secondary px-3">Login</a>
                @endguest
            </div>

            <!-- Hamburger Menu Mobile -->
            <div class="sm:hidden flex items-center">
                <button @click="open = ! open"
                    class="p-2 rounded-md text-white hover:text-secondary focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="sm:hidden hidden bg-primary text-white">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="url('/')" :active="request()->is('/')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.index')">
                {{ __('Artikel') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/peta')" :active="request()->is('peta')">
                {{ __('Peta') }}
            </x-responsive-nav-link>
        </div>

        @auth
            <div class="pt-4 pb-1 border-t border-gray-700">
                <div class="px-4">
                    <div class="font-medium text-base">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-300">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth

        @guest
            <div class="pt-4 pb-1 border-t border-gray-700">
                <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-white hover:text-secondary">Login</a>
            </div>
        @endguest
    </div>
</nav>
