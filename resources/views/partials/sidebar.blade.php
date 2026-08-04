<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-gradient-sidebar text-white shadow-2xl transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:z-0">
    <!-- Sidebar Header / Logo -->
    <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 hover:opacity-90 transition-opacity">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 backdrop-blur-md text-white shadow-inner">
                <i class="fa-solid fa-people-roof text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-wider uppercase">HRMS</h1>
                <p class="text-[10px] text-blue-200 tracking-tight">Enterprise Suite</p>
            </div>
        </a>
        <button id="sidebarClose" class="rounded-lg p-1.5 hover:bg-white/10 lg:hidden focus:outline-none focus:ring-2 focus:ring-white/20">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
    </div>

    <!-- Navigation Menu -->
    <div class="flex-1 overflow-y-auto px-4 py-6 custom-scrollbar">
        <p class="px-3 text-[10px] font-bold tracking-widest text-blue-200 uppercase opacity-60 mb-4"> Main Menu </p>
        <ul class="space-y-1.5">
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white shadow-lg shadow-black/10 font-medium' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-chart-line text-lg {{ request()->routeIs('dashboard') ? 'text-white' : 'text-blue-300' }}"></i>
                    <span class="text-sm">Dashboard</span>
                </a>
            </li>
            @if(in_array(session('role'), ['Admin', 'HR']))
                <li>
                    <a href="{{ route('employees.index') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('employees.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10 font-medium' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-id-card-clip text-lg {{ request()->routeIs('employees.*') ? 'text-white' : 'text-blue-300' }}"></i>
                        <span class="text-sm">Employee Master</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('departments.index') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('departments.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10 font-medium' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-sitemap text-lg {{ request()->routeIs('departments.*') ? 'text-white' : 'text-blue-300' }}"></i>
                        <span class="text-sm">Department Master</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('designations.index') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('designations.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10 font-medium' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-user-gear text-lg {{ request()->routeIs('designations.*') ? 'text-white' : 'text-blue-300' }}"></i>
                        <span class="text-sm">Designation Master</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10 font-medium' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-users-gear text-lg {{ request()->routeIs('users.*') ? 'text-white' : 'text-blue-300' }}"></i>
                        <span class="text-sm">User Master</span>
                    </a>
                </li>
            @endif
        </ul>
        <p class="px-3 text-[10px] font-bold tracking-widest text-blue-200 uppercase opacity-60 mb-4 mt-8"> User Profile </p>
        <ul class="space-y-1.5">
            @if(in_array(session('role'), ['Employee', 'HR']))
                <li>
                    <a href="{{ route('employee.profile') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('employee.profile*') ? 'bg-white/15 text-white shadow-lg shadow-black/10 font-medium' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                        <i class="fa-solid fa-circle-user text-lg {{ request()->routeIs('employee.profile*') ? 'text-white' : 'text-blue-300' }}"></i>
                        <span class="text-sm">My Profile</span>
                    </a>
                </li>
            @endif
            <li>
                <a href="{{ route('password.change') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('password.change') ? 'bg-white/15 text-white shadow-lg shadow-black/10 font-medium' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-key text-lg {{ request()->routeIs('password.change') ? 'text-white' : 'text-blue-300' }}"></i>
                    <span class="text-sm">Change Password</span>
                </a>
            </li>
            <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 text-blue-100 hover:bg-red-500/20 hover:text-white">
                    <i class="fa-solid fa-power-off text-lg text-red-300"></i>
                    <span class="text-sm">Logout</span>
                </a>
            </li>
        </ul>
    </div>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</aside>
