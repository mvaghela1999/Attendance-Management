<div class="min-h-[600px] bg-white-50 py-10 px-4 sm:px-8 lg:px-16">
    {{-- ✅ Success Message --}}
    @if (session()->has('success'))
        <div 
            x-data="{ show: true }" 
            x-init="setTimeout(() => show = false, 3000)" 
            x-show="show"
            x-transition
            class="p-4 mb-6 bg-green-100 border border-green-300 text-green-800 text-sm rounded-md shadow"
        >
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 flex items-center gap-2">
            <i class="fas fa-cogs text-blue-600"></i> Settings Panel
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
            {{-- Sidebar Navigation --}}
            <aside class="space-y-3">
                @foreach([
                    'attendance' => ['Attendance Settings', 'clock'],
                    'notifications' => ['Notification Add', 'bell'],
                    'notificationlist' => ['Notification List', 'list']
                ] as $key => [$label, $icon])
                    <button
                        wire:click="$set('activeSection', '{{ $key }}')"
                        class="w-full flex items-center gap-3 px-5 py-3 rounded-lg text-sm font-medium transition
                            {{ $activeSection === $key
                                ? 'bg-blue-600 text-white shadow'
                                : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-100' }}">
                        <i class="fas fa-{{ $icon }} w-5 h-5 text-white"></i>
                        {{ $label }}
                    </button>
                @endforeach
            </aside>

            {{-- Right Panel --}}
            <section class="lg:col-span-3 space-y-6">

                {{-- Attendance Settings --}}
                @if ($activeSection === 'attendance')
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-calendar-check text-blue-500"></i> Attendance Rules
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                              @foreach([
                                'Start Time' => 'start_time',
                                'Close Time' => 'close_time',
                                'Working Hours' => 'working_hours'
                            ] as $label => $model)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>

                                    @if (in_array($model, ['start_time', 'close_time']))
                                        <input type="time" wire:model="{{ $model }}"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                                    @else
                                        <input type="text" step="0.1" wire:model="{{ $model }}"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="text-right pt-4">
                            <button
                                wire:click="save"
                                wire:loading.attr="disabled"
                                wire:target="save"
                                class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-2 rounded-md font-semibold shadow hover:bg-blue-700 transition">
                                <svg wire:loading wire:target="save" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 000 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z" />
                                </svg>
                                Save Attendance Rule
                            </button>
                        </div>
                    </div>
                @endif

                {{-- Add Notification --}}
                @if ($activeSection === 'notifications')
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100 space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-bell text-yellow-500"></i> Notification Center
                        </h3>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notification Message</label>
                            <textarea wire:model="notification_message" rows="4"
                                class="w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-blue-200 focus:border-blue-400"></textarea>
                            <div class="text-right mt-4">
                                <button
                                    wire:click="addNotification"
                                    wire:loading.attr="disabled"
                                    wire:target="addNotification"
                                    class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-2 rounded-md font-semibold shadow hover:bg-blue-700 transition">
                                    <svg wire:loading wire:target="addNotification" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 000 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z" />
                                    </svg>
                                    Add Notification
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Notification List --}}
                @if ($activeSection === 'notificationlist')
                    <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-bell text-yellow-500"></i> Recent Notifications
                        </h3>

                        @forelse ($recentNotifications as $note)
                            <div class="flex items-start gap-3 p-4 bg-gray-50 hover:bg-gray-100 transition rounded-xl border border-gray-200 mb-2">
                                <div class="flex-shrink-0 mt-1">
                                    <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">{{ $note->message }}</p>
                                    <span class="text-xs text-gray-400">{{ $note->created_at->diffForHumans() }}</span>
                                </div>
                                <button
    wire:click="confirmDelete({{ $note->id }})"
    class="text-red-500 hover:text-red-700 ml-3 text-xs">
    <i class="fas fa-trash"></i> Delete
</button>

                            </div>
                        @empty
                            <div class="text-gray-500 italic text-sm bg-gray-50 rounded-lg p-4 text-center">
                                No notifications found.
                            </div>
                        @endforelse
                    </div>
                @endif

            </section>
        </div>
    </div>
    @if($showDeleteModal)
<div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-sm w-full shadow-lg">
        <h2 class="text-lg font-semibold mb-4">Confirm Delete</h2>
        <p class="mb-6">Are you sure you want to delete this notification? This action cannot be undone.</p>
        <div class="flex justify-end gap-4">
            <button
                wire:click="$set('showDeleteModal', false)"
                class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100"
            >
                Cancel
            </button>
            <button
                wire:click="deleteConfirmed"
                class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700"
            >
                Delete
            </button>
        </div>
    </div>
</div>
@endif

</div>
