<div>
    <div class="relative w-full max-w-md mx-8">
        <input type="text" wire:model.live="query" placeholder="Search users by name or email..."
            class="w-full py-2 pl-10 pr-4 rounded-xl border border-gray-300 shadow-inner focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm bg-white transition duration-200" />
        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>

        @if(strlen($query) >= 2)
            <div class="absolute bg-white w-full mt-2 rounded-xl shadow-lg z-50 max-h-60 overflow-auto">
                @forelse($users as $user)
                    <div class="px-4 py-2 hover:bg-gray-100 cursor-pointer border-b">
                        <div>
                            <strong>{{ $user->name }}</strong> ({{ $user->email }})
                        </div>

                        @if($user->employee && $user->employee->business->count())
                            <div class="flex justify-between gap-4 text-xs text-gray-600 mt-1">
                                <div>
                                    <span class="font-semibold">Today’s:</span>
                                    {{ $user->employee->business->sum('today_business') }}
                                </div>
                                <div>
                                    <span class="font-semibold">Current:</span>
                                    {{ $user->employee->business->sum('current_business') }}
                                </div>
                            </div>
                        @endif
                    </div>

                @empty
                    <div class="px-4 py-2 text-gray-500">No users found</div>
                @endforelse
            </div>
        @endif
    </div>

</div>