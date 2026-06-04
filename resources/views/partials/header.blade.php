<header class="bg-white border-b border-gray-200 shadow-sm">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <a href="index.html" class="text-gray-800 font-bold text-xl">{{ __('Bibliothèque') }}</a>
                </div>
                <div class="hidden md:block">
                    <div class="ms-10 flex items-baseline space-x-4 rtl:space-x-reverse">
                        <a href="{{ route('index') }}"
                            class="text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium">{{ __('Accueil') }}</a>
                        <a href="{{ route('book.index') }}"
                            class="text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium">{{ __('Livres') }}</a>
                        <a href="{{ route('books') }}"
                            class="text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium">{{ __('Recherche') }}</a>
                        <a href="{{ route('about') }}"
                            class="text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium">{{ __('A propos') }}</a>
                        <a href="{{ route('contact') }}"
                            class="text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium">{{ __('Contact') }}</a>
                    </div>

                </div>
            </div>
            <div class="hidden md:block">
                <div class="ms-4 flex items-center md:ms-6">
                    
                    <!-- Language Selector -->
                    <div class="relative me-4" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" type="button" class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 bg-white rounded-full transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1" aria-label="Switch Language" title="Language">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </button>

                        <div x-show="open" x-transition.opacity style="display: none;" class="absolute ltr:right-0 rtl:left-0 ltr:origin-top-right rtl:origin-top-left mt-2 w-32 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <div class="py-1">
                                <a href="{{ route('language.switch', 'en') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">🇬🇧 English</a>
                                <a href="{{ route('language.switch', 'fr') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">🇫🇷 Français</a>
                                <a href="{{ route('language.switch', 'ar') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">🇸🇦 العربية</a>
                            </div>
                        </div>
                    </div>

                    @auth
                        <!-- User Profile Dropdown -->
                        <div class="relative" x-data="{ openProfile: false }" @click.outside="openProfile = false">
                            <button @click="openProfile = !openProfile" type="button" class="flex items-center text-gray-800 font-semibold px-3 py-2 border border-gray-200 rounded-md bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 me-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                {{ Auth::user()->name }}
                                <svg class="-me-1 ms-2 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
 
                            <div x-show="openProfile" x-transition.opacity style="display: none;" class="absolute ltr:right-0 rtl:left-0 ltr:origin-top-right rtl:origin-top-left mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50 overflow-hidden">
                                <div class="py-1">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors flex items-center ltr:text-left rtl:text-right">
                                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ __('Profile') }}
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="w-full m-0 border-t border-gray-100">
                                        @csrf
                                        <button type="submit" class="w-full ltr:text-left rtl:text-right flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            {{ __('Logout') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('register') }}"
                            class="text-gray-600 hover:bg-gray-100 font-medium rounded-md text-sm px-3 py-2 transition-colors">{{ __('Register') }}</a>
                        <a href="{{ route('login') }}"
                            class="ms-3 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-md text-sm px-4 py-2 transition-all">{{ __('Login') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
