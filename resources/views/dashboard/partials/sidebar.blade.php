<button id="menuBtn"
    class="md:hidden fixed top-4 left-4 z-50 bg-teal-600 text-white w-11 h-11 rounded-lg shadow-lg">
    <i class="fa-solid fa-bars"></i>
</button>

<aside id="sidebar"
    class="fixed md:static top-0 left-[-100%] md:left-0 z-40 w-64 h-full bg-teal-700 text-white transition-all duration-300 flex flex-col">

    <div
        class="p-5 text-2xl font-bold border-b border-teal-600 flex justify-between items-center">

        EMS Admin

        <button id="closeBtn" class="md:hidden">
            <i class="fa-solid fa-xmark text-2xl"></i>
        </button>

    </div>

    <nav class="flex-1 p-4 space-y-2">

        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 p-3 rounded-lg transition {{ ($activePage ?? '') === 'dashboard' ? 'bg-white/20' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-chart-line"></i>
            Dashboard
        </a>

        <a href="{{ route('employees') }}"
            class="flex items-center gap-3 p-3 rounded-lg transition {{ ($activePage ?? '') === 'employees' ? 'bg-white/20' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-users"></i>
            Employees
        </a>

        <a href="{{ route('attendance') }}"
            class="flex items-center gap-3 p-3 rounded-lg transition {{ ($activePage ?? '') === 'attendance' ? 'bg-white/20' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-user-check"></i>
            Attendance
        </a>

        <a href="{{ route('payroll') }}"
            class="flex items-center gap-3 p-3 rounded-lg transition {{ ($activePage ?? '') === 'payroll' ? 'bg-white/20' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-money-bill"></i>
            Payroll
        </a>

        <a href="{{ route('leave') }}"
            class="flex items-center gap-3 p-3 rounded-lg transition {{ ($activePage ?? '') === 'leave' ? 'bg-white/20' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-calendar"></i>
            Leave
        </a>

        <a href="{{ route('settings') }}"
            class="flex items-center gap-3 p-3 rounded-lg transition {{ ($activePage ?? '') === 'settings' ? 'bg-white/20' : 'hover:bg-white/10' }}">
            <i class="fa-solid fa-gear"></i>
            Settings
        </a>

    </nav>

    <div class="p-4 border-t border-teal-600">

        <a href="{{ route('logout') }}"
            class="w-full block bg-red-500 hover:bg-red-600 text-center py-2 rounded-lg transition">
            Logout
        </a>

    </div>

</aside>
