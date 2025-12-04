<!-- Navigation -->
<nav class="bg-white border-b border-gray-200 fixed top-0 left-0 w-full z-50 shadow-sm" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">
                    CampusSafeLine
                </a>
            </div>

            <!-- Primary Navigation Links (Desktop) -->
            <div class="hidden sm:flex sm:space-x-8 sm:ml-6 items-center">

                <!-- Home -->
                <a href="{{ route('home') }}"
                   class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                   {{ request()->routeIs('home') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    Home
                </a>

                @auth
                    {{-- REPORTER NAVIGATION --}}
                    @if(auth()->user()->role === 'reporter')
                        <a href="{{ route('reporter.dashboard') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('reporter.dashboard') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('reporter.create') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('reporter.create') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Submit Report
                        </a>
                        <a href="{{ route('reporter.track') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('reporter.track') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Track Case
                        </a>

                    @if(isset($case))
    <a href="{{ route('reporter.chat', $case->id) }}" 
       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
       {{ request()->routeIs('reporter.chat') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
        Case Messages
    </a>
@endif


                        <a href="{{ route('reporter.settings') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('reporter.settings') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Settings
                        </a>

                        <a href="{{ route('about') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('about') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            About Us
                        </a>
                    @endif

                    {{-- OFFICER NAVIGATION --}}
                    @if(auth()->user()->role === 'officer')
                        <a href="{{ route('officer.dashboard') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('officer.dashboard') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Officer Dashboard
                        </a>

                       <a href="{{ route('officer.cases') }}"
   class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
   {{ request()->routeIs('officer.cases') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
    Manage Cases
</a>


                        <a href="{{ route('officer.messages') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('officer.messages') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Messages
                        </a>
                    @endif

                    {{-- ADMIN NAVIGATION --}}
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('admin.dashboard') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Admin Dashboard
                        </a>

                        <a href="{{ route('admin.users') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('admin.users') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Manage Users
                        </a>

                        <a href="{{ route('admin.reports') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('admin.reports') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Reports
                        </a>

                        <a href="{{ route('admin.settings') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('admin.settings') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Settings
                        </a>
                    @endif
                @endauth

   
                <a href="{{ route('faqs') }}"
                   class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                   {{ request()->routeIs('faqs') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    FAQs
                </a>
            </div>

<!-- Right Side: Notifications + Logout -->
@auth
    <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-6">

        @php
            // Fetch 5 most recent unread notifications for the logged-in user
            $user_notifications = auth()->user()->user_notifications()
                ->where('role', auth()->user()->role)
                ->where('is_read', false)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        @endphp
    <!-- User Email -->
        <div class="flex items-center text-gray-700 font-medium space-x-2 px-3 py-1 rounded hover:bg-gray-100 transition-colors duration-200">
            <span>{{ \Illuminate\Support\Str::limit(auth()->user()->email, 10, '...') }}</span>
        </div>
        <!-- Notifications -->
        <a href="{{ route('reporter.notifications') }}"
           class="relative flex items-center text-gray-600 hover:text-indigo-600 transition-colors duration-200">

            <!-- Bell Icon -->
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 
                      00-5-5.917V4a2 2 0 10-4 0v1.083A6 6 0 004 11v3.159c0 .538-.214 
                      1.055-.595 1.436L2 17h5m8 0v1a3 3 0 
                      11-6 0v-1m6 0H9" />
            </svg>

            <!-- Red Notification Dot -->
            @if($user_notifications->count() > 0)
                <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-600 ring-1 ring-white"></span>
            @endif
        </a>

    

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="inline-flex items-center px-3 py-1 text-gray-600 hover:text-red-600 font-medium rounded hover:bg-gray-100 transition-colors duration-200">
                Logout
            </button>
        </form>

    </div>
@endauth


            <!-- Mobile menu button -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-md 
                               text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    <span class="sr-only">Open main menu</span>

                    <svg class="h-6 w-6" x-show="!open" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                    <svg class="h-6 w-6" x-show="open" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>
</nav>
