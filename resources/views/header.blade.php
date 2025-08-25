<header class="bg-gray-100 shadow-inner p-5 rounded-bl-2xl rounded-br-2xl flex items-center justify-between z-20">
    <div class="flex items-center space-x-4">
        <div class="bg-white p-2 rounded-2xl shadow-md hover:shadow-lg transition duration-200">
            <i class="fas fa-layer-group text-blue-600 text-2xl"></i>
        </div>
        <span
            class="text-xl font-extrabold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent tracking-wide">
            SEEAM DIGITAL
        </span>
    </div>

    @livewire('user-search')


    <div class="flex items-center space-x-5">
        @php
            $unreadCount = \App\Models\Leave::where('is_read', 0)->count();
        @endphp

        <a href="{{ route('notification') }}">
            <button class="relative bg-white p-2 rounded-2xl shadow-md hover:shadow-lg transition duration-200">
                <i class="fas fa-bell text-gray-500 text-lg"></i>

                @if($unreadCount > 0)
                    <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full animate-ping"></span>
                    <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full"></span>
                @endif
            </button>
        </a>
        <a href="{{route('setting')}}">
            <button class="bg-white p-2 rounded-2xl shadow-md hover:shadow-lg transition duration-200">
                <i class="fas fa-cog text-gray-500 text-lg"></i>
            </button>
        </a>

        <div
            class="flex items-center bg-white px-3 py-2 rounded-2xl shadow-md hover:shadow-lg transition duration-200 space-x-2 cursor-pointer">
            <img src="https://static.vecteezy.com/system/resources/previews/005/544/718/non_2x/profile-icon-design-free-vector.jpg"
                alt="User" class="h-8 w-8 rounded-full object-cover ring-2 ring-blue-400">
            <span class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</span>
        </div>
    </div>
</header>   