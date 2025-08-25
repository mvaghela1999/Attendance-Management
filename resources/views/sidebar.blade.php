<aside id="sidebar"
    class="w-64 bg-white shadow-lg rounded-r-xl p-4 flex flex-col fixed h-full z-20 overflow-y-auto transform -translate-x-full lg:translate-x-0 lg:static lg:flex transition-transform duration-300 ease-in-out no-scrollbar"
    style="height: 720px;">

    <div class="flex items-center space-x-2 p-4 border-b border-gray-200">
        <img src="https://placehold.co/32x32/3B82F6/FFFFFF?text=A" alt="Hope UI Logo" class="rounded-full" />
        <span class="text-xl font-bold text-gray-800">CRM Admin</span>
    </div>

    <nav class="mt-6 flex-grow">
        <div class="text-xs text-gray-500 px-4 py-2 uppercase font-semibold">Home</div>
        <ul>
            @php
                $menu = [
                    ['route' => 'index', 'icon' => 'fa-home', 'label' => 'Dashboard'],
                    ['route' => 'employes', 'icon' => 'fa-users', 'label' => 'Employees'],
                    ['route' => 'attendance', 'icon' => 'fa-calendar-alt', 'label' => 'Attendance'],
                    ['route' => 'business', 'icon' => 'fa-chart-line', 'label' => 'Business'],
                    ['route' => 'workdetail', 'icon' => 'fa-sign-out', 'label' => 'Work Detail'],
                    ['route' => 'livebussiness', 'icon' => 'fa-rocket', 'label' => 'Live Bussiness'],
                    ['route' => 'report', 'icon' => 'fa-id-card', 'label' => 'Reports'],
                    ['route' => 'setting', 'icon' => 'fa-cog', 'label' => 'Settings'],

                ];
            @endphp

            @foreach($menu as $item)
                <li class="mb-2">
                    <a href="{{ isset($item['url']) ? url($item['url']) : route($item['route']) }}"
                        class="flex items-center p-3 rounded-lg transition-colors duration-200 hover:bg-gray-100 {{ Route::currentRouteName() === $item['route'] ? 'active-tab' : '' }}">
                        <i class="fas {{ $item['icon'] }} w-5 h-5 mr-3"></i>
                        <span class="flex-grow">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach

        </ul>
    </nav>
</aside>

<div id="sidebar-overlay"
    class="fixed inset-0 bg-black opacity-0 lg:hidden z-10 transition-opacity duration-300 ease-in-out pointer-events-none">
</div>