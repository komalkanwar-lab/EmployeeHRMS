<header class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-slate-150/80 shadow-sm px-4 md:px-8 py-3.5">
    <div class="flex justify-between items-center">
        <!-- Mobile toggle & Search -->
        <div class="flex items-center gap-4">
            <button id="sidebarToggle" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors focus:outline-none">
                <i class="fa-solid fa-bars-staggered text-xl"></i>
            </button>
        </div>

        <!-- Utility / Profile menu -->
        <div class="flex items-center gap-3 sm:gap-6">
            <!-- Live Clock / Calendar -->
            <div class="hidden sm:flex items-center gap-3.5 text-slate-500 text-xs font-medium">
                <div class="flex items-center gap-1.5 bg-slate-150/50 px-3 py-1.5 rounded-lg border border-slate-200/40">
                    <i class="fa-regular fa-calendar text-blue-500"></i>
                    <span>{{ now()->format('d M Y') }}</span>
                </div>
                <div class="flex items-center gap-1.5 bg-slate-150/50 px-3 py-1.5 rounded-lg border border-slate-200/40">
                    <i class="fa-regular fa-clock text-indigo-500"></i>
                    <span>{{ now()->format('h:i A') }}</span>
                </div>
            </div>

            <!-- Notifications -->
            <button class="relative p-2.5 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition-all focus:outline-none">
                <i class="fa-regular fa-bell text-lg"></i>
                <span class="absolute top-1.5 right-1.5 flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                </span>
            </button>

            <!-- User Dropdown Area -->
            <div class="relative">
                <button id="profileDropdownButton" class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-100 transition-colors focus:outline-none text-left">
                    <div class="w-9 h-9 rounded-xl bg-gradient-employee-card flex items-center justify-center text-white font-bold shadow-md shadow-blue-500/20">
                        {{ strtoupper(substr(session('full_name') ?? 'A', 0, 1)) }}
                    </div>
                    <div class="hidden sm:block pr-1">
                        <div class="font-semibold text-sm text-slate-800 leading-tight">
                            {{ session('full_name') ?? 'Administrator' }}
                        </div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-tight mt-0.5">
                            {{ session('role') === 'Admin' ? 'ADMIN' : (session('role') ?? 'ADMIN') }}
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 hidden sm:block"></i>
                </button>

                <!-- Profile Dropdown Menu -->
                <div id="profileDropdown" class="absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-slate-100 py-2 shadow-xl ring-1 ring-black/5 hidden transition-all duration-300 z-50">
                    <div class="px-4 py-2 border-b border-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider"> My Account </div>
                    @if(in_array(session('role'), ['Employee', 'HR']))
                        <a href="{{ route('employee.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                            <i class="fa-regular fa-user text-slate-400 w-4"></i> Profile Information
                        </a>
                    @endif
                    <a href="{{ route('password.change') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-key text-slate-400 w-4"></i> Change Password
                    </a>
                    <a href="{{ route('password.change') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-shield-halved text-slate-400 w-4"></i> Security
                    </a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors border-t border-slate-100 mt-1">
                        <i class="fa-solid fa-power-off text-red-400 w-4"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
