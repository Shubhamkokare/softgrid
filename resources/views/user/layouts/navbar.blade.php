<header class="fixed top-0 left-0 right-0 z-50 bg-white shadow border-b border-gray-200">
    <div class="container mx-auto px-2 sm:px-4 py-2 sm:py-3">
        <div class="flex items-center justify-between">
            <!-- Logo Section - Mobile Responsive -->
            <div class="flex items-center space-x-2 sm:space-x-4">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
    <img src="{{ asset('images/UAS_Logo.png') }}" 
         alt="Logo" 
         class="h-8 sm:h-10 md:h-12 w-auto">

    <span class="hidden lg:block font-bold text-lg">
        UAS Info Pvt. Ltd.
    </span>
</a>



                <h1 class="header-title text-sm sm:text-lg md:text-xl lg:text-2xl xl:text-3xl font-extrabold tracking-tight text-gray-900">
                    <span class="block sm:hidden">UAS</span>
                    <span class="hidden sm:block lg:hidden">UAS Info</span>
                    {{-- <span class="hidden lg:block">UAS Info Pvt. Ltd.</span> --}}
                </h1>
            </div>

            <!-- Mobile Menu Button -->
            <div class="sm:hidden" x-data="{ mobileMenu: false }">
                <button @click="mobileMenu = !mobileMenu"
                    class="p-2 text-gray-600 hover:text-indigo-600 focus:outline-none">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                
                <!-- Mobile Menu Overlay -->
                <div x-show="mobileMenu" x-cloak @click.away="mobileMenu = false" 
                     class="fixed inset-0 top-16 bg-white z-40 shadow-lg">
                    @auth
                    <div class="p-4 space-y-4">
                        <!-- Mobile User Info -->
                        <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                            <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}"
                                alt="Profile" class="w-12 h-12 rounded-full object-cover border">
                            <div>
                                <div class="font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                            </div>
                        </div>

                        <!-- Mobile Menu Items -->
                        <div class="space-y-2">
                            <!--<a href="https://www.UASinfo.in/" target="_blank"-->
                            <a href="{{ route('careers.index') }}"
                                class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-md">
                                <i class="fas fa-arrow-left text-indigo-500"></i>
                                <span>Back to UAS</span>
                            </a>
                            <a href="{{ route('careers.index') }}"
                                class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-md">
                                <i class="fas fa-home text-indigo-500"></i>
                                <span>Home</span>
                            </a>
                            <a href="{{ route('profile.show') }}"
                                class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-md">
                                <i class="fas fa-user text-indigo-500"></i>
                                <span>My Profile</span>
                            </a>
                            <a href="{{ route('my.applications') }}"
                                class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-md">
                                <i class="fas fa-briefcase text-indigo-500"></i>
                                <span>My Applications</span>
                            </a>
                            <a href="{{ route('saved.jobs') }}"
                                class="flex items-center space-x-3 p-3 text-gray-700 hover:bg-gray-100 rounded-md">
                                <i class="fas fa-bookmark text-indigo-500"></i>
                                <span>Saved Jobs</span>
                            </a>
                        </div>

                        <!-- Mobile Logout -->
                       <div wire:ignore>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
            class="flex items-center w-full px-3 md:px-4 py-2 text-red-600 hover:bg-red-50 rounded-md text-sm">
            <i class="fas fa-sign-out-alt w-4"></i>
            <span class="ml-3">Sign Outs</span>
        </button>
    </form>
</div>

                    @else
                    <div class="p-4 space-y-4">
                        <a href="{{ route('login') }}" class="block p-3 text-gray-700 hover:bg-gray-100 rounded-md">Login</a>
                        <a href="{{ route('register') }}" class="block p-3 text-gray-700 hover:bg-gray-100 rounded-md">Register</a>
                    </div>
                    @endauth
                </div>
            </div>

            <!-- Desktop User Section -->
            <div class="hidden sm:flex items-center space-x-2 md:space-x-4">
                @guest
                <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-indigo-600 transition px-2 py-1">Login</a>
                <a href="{{ route(name: 'register') }}" class="text-sm text-gray-700 hover:text-indigo-600 transition px-2 py-1">Register</a>
                @endguest

                @auth
                <!-- External Link - Responsive 
                <a href="https://www.UASinfo.in/" target="_blank"-->
                <a href="{{ route('careers.index') }}"
                    class="text-xs md:text-sm flex items-center space-x-1 md:space-x-2 bg-indigo-50 text-indigo-600 px-2 md:px-4 py-1 md:py-2 rounded-md hover:bg-indigo-100 transition">
                    <i class="fas fa-arrow-left text-xs md:text-sm"></i>
                    <span class="hidden md:inline">Back to UAS</span>
                    <span class="md:hidden">Back</span>
                </a>

                <!-- User Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="flex items-center space-x-1 md:space-x-2 text-sm text-gray-700 hover:bg-gray-100 px-2 md:px-3 py-1 md:py-2 rounded-md transition">
                        <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}"
                            alt="Profile" class="w-6 h-6 md:w-8 md:h-8 rounded-full border object-cover">
                        <span class="hidden lg:inline text-xs md:text-sm">{{ Str::limit(Auth::user()->name, 15) }}</span>
                        <i class="fas fa-chevron-down text-xs" :class="{ 'rotate-180': open }"></i>
                    </button>

                    <!-- Desktop Dropdown Menu -->
                    <div x-show="open" @click.away="open = false" x-cloak
                        class="absolute right-0 mt-2 w-56 md:w-64 bg-white shadow-lg rounded-lg border z-50">
                        <div class="p-3 md:p-4 bg-gray-50 border-b rounded-t-lg">
                            <div class="flex items-center space-x-3">
                                <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}"
                                    alt="Profile" class="w-10 h-10 md:w-12 md:h-12 rounded-full object-cover border">
                                <div>
                                    <div class="font-semibold text-gray-800 text-sm md:text-base">{{ Auth::user()->name }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="p-2">
                            <a href="{{ route('careers.index') }}"
                                class="flex items-center px-3 md:px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md text-sm">
                                <i class="fas fa-home w-4 text-indigo-500"></i>
                                <span class="ml-3">Home</span>
                            </a>
                            <a href="{{ route('profile.show') }}"
                                class="flex items-center px-3 md:px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md text-sm">
                                <i class="fas fa-user w-4 text-indigo-500"></i>
                                <span class="ml-3">My Profile</span>
                            </a>
                            <a href="{{ route('my.applications') }}"
                                class="flex items-center px-3 md:px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md text-sm">
                                <i class="fas fa-briefcase w-4 text-indigo-500"></i>
                                <span class="ml-3">My Applications</span>
                            </a>
                            <a href="{{ route('saved.jobs') }}"
                                class="flex items-center px-3 md:px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md text-sm">
                                <i class="fas fa-bookmark w-4 text-indigo-500"></i>
                                <span class="ml-3">Saved Jobs</span>
                            </a>
                        </div>

                        <div class="p-2 border-t">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center w-full px-3 md:px-4 py-2 text-red-600 hover:bg-red-50 rounded-md text-sm">
                                    <i class="fas fa-sign-out-alt w-4"></i>
                                    <span class="ml-3">Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </div>
</header>