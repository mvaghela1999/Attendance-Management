<div class="p-6 bg-white rounded-xl shadow-md">

    <!-- Filters -->
    <div class="mb-6 flex space-x-4">
        <button wire:click="$set('filter', 'all')"
            class="py-2 px-4 rounded-lg text-sm font-semibold transition {{ $filter === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            All ({{ $totalCount }})
        </button>
        <button wire:click="$set('filter', 'unread')"
            class="py-2 px-4 rounded-lg text-sm font-semibold transition {{ $filter === 'unread' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Unread ({{ $unreadCount }})
        </button>
        <input type="date" wire:model.live="filterdate"
            class="px-3 py-2 border rounded-lg text-sm shadow focus:outline-none focus:ring-2 focus:ring-blue-400" />

    </div>

    <!-- Notification List -->
    <div class="space-y-4 max-h-[450px] overflow-y-auto pr-2">
        @forelse ($notifications as $leave)
            @php
                $bgColor = 'white';
                if (!$leave->is_read) {
                    $bgColor = match ($leave->status) {
                        'approved' => 'green-50',
                        'rejected' => 'red-50',
                        'pending' => 'yellow-50',
                        default => 'blue-50',
                    };
                }
            @endphp

            <div wire:key="notification-{{ $leave->id }}"
                class="flex items-start bg-{{ $bgColor }} p-4 rounded-lg shadow-sm border border-gray-200">
                <div class="flex-shrink-0 mr-4 mt-1">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405M18 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159l-1.405 1.405L4 17h5v1a3 3 0 006 0v-1z" />
                    </svg>
                </div>

                <div class="flex-grow">
                    <h3 class="text-lg font-semibold text-blue-800">Leave Request</h3>
                    <p class="text-gray-700 text-sm mt-1">
                        <span class="font-medium">{{ $leave->employee->user->name ?? 'Unknown' }}</span>
                        requested a <span class="font-medium">{{ $leave->leave_type }}</span> leave on
                        {{ \Carbon\Carbon::parse($leave->request_date)->format('d M Y') }}.
                    </p>


                    <!-- Badges -->
                    <div class="flex items-center text-xs text-gray-500 mt-2">
                        <span class="mr-2">{{ $leave->created_at->diffForHumans() }}</span>
                        <span
                            class="inline-block bg-{{ $leave->is_read ? 'green' : 'blue' }}-200 text-{{ $leave->is_read ? 'green' : 'blue' }}-800 px-2 py-0.5 rounded-full font-medium">
                            {{ $leave->is_read ? 'Read' : 'New' }}
                        </span>
                        <span
                            class="inline-block ml-2 bg-{{ $leave->status === 'approved' ? 'green' : ($leave->status === 'rejected' ? 'red' : 'yellow') }}-200 text-{{ $leave->status === 'approved' ? 'green' : ($leave->status === 'rejected' ? 'red' : 'yellow') }}-800 px-2 py-0.5 rounded-full font-medium">
                            {{ ucfirst($leave->status) }}
                        </span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-3 flex flex-wrap gap-2">
                        @if($leave->status === 'pending')
                            <button wire:click="updateStatus({{ $leave->id }}, 'approved')"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-md text-sm font-medium transition">
                                Approve
                            </button>
                            <button wire:click="updateStatus({{ $leave->id }}, 'rejected')"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-sm font-medium transition">
                                Reject
                            </button>
                        @endif

                        @if(!$leave->is_read && $leave->status !== 'pending')
                            <button wire:click="markAsRead({{ $leave->id }})"
                                class="text-blue-600 hover:text-blue-800 font-medium text-sm transition">
                                Mark as Read
                            </button>
                        @elseif(!$leave->is_read && $leave->status === 'pending')
                            <div class="w-full mt-2 text-sm text-yellow-600 font-medium bg-yellow-100 px-3 py-1 rounded">
                                Please approve or reject before marking as read.
                            </div>
                        @endif

                        <button wire:click="deleteNotification({{ $leave->id }})"
                            class="text-red-600 hover:text-red-800 font-medium text-sm transition">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-sm">No notifications found.</p>
        @endforelse
    </div>
</div>