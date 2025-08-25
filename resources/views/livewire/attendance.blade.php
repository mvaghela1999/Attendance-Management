<div>
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Attendance</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-500 text-white p-4 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <div class="text-sm font-medium opacity-80">Total Present</div>
                <div id="total-present" class="text-2xl font-bold">{{ $present }}</div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-70" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="bg-red-500 text-white p-4 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <div class="text-sm font-medium opacity-80">Total Leave</div>
                <div id="total-absent" class="text-2xl font-bold">{{ $leave }}</div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-70" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2A9 9 0 111 10a9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="bg-yellow-500 text-white p-4 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <div class="text-sm font-medium opacity-80">Total Employee</div>
                <div id="total-leaves" class="text-2xl font-bold">{{ $total }}</div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-70" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
    </div>
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Daily Attendance Overview</h3>
            <div class="flex items-center space-x-2">

                <input type="date" wire:model.live="selectedDate" class="border px-3 py-2 rounded-md shadow-sm" />


                <button wire:click="showPopup('', 'manual')" wire:loading.attr="disabled"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow flex items-center relative">

                    @if (!$loadingManual)
                        <i class="fas fa-plus mr-2"></i> Manual Entry
                    @else
                        <span class="absolute right-4 animate-spin">
                            <i class="fas fa-spinner text-white"></i>
                        </span>
                        <span class="invisible">Manual Entry</span>
                    @endif

                </button>




            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded shadow text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left">EMP Code</th>
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Check In</th>
                        <th class="px-4 py-2 text-left">Check Out</th>
                        <th class="px-4 py-2 text-left">Working Hrs</th>
                        <th class="px-4 py-2 text-left">Break Time</th>
                        <th class="px-4 py-2 text-left">Extra Hrs</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <tbody>
                    @foreach ($attendanceList as $attendance)
                        <tr class="border-t">
                            <td class="px-4 py-2 flex items-center space-x-3">
                                <span class="time-button orange">
                                    {{ strtoupper($attendance->employee?->employee_code ?? 'NA') }}
                                </span>

                            </td>
                            <td class="px-4 py-2">
                                <span class="time-button green">
                                    {{ strtoupper($attendance->employee?->user?->name ?? 'NA') }}
                                </span>
                            </td>

                            <td class="px-4 py-2">
                                <span class="time-button green">
                                    {{ $attendance->check_in ?? '--' }}
                                </span>
                            </td>

                            <td class="px-4 py-2">
                                <span class="time-button green">
                                    {{ $attendance->check_out ?? '--' }}
                                </span>
                            </td>

                            <td class="px-4 py-2">
                                <span class="time-button green">
                                    {{$attendance->worked_hours ?? '0Min'}}
                                </span>
                            </td>

                            <td class="px-4 py-2">
                                <span class="time-button orange">
                                    {{ $attendance->early_leave ? $attendance->early_leave . ' Min' : '0 Min' }}

                            </td>


                            <td class="px-4 py-2">
                                <span class="time-button orange">
                                    {{$attendance->extra_hours ?? '-' }}
                                </span>
                            </td>

                            <td class="px-4 py-2">
                                <span
                                    class="status-badge {{ $attendance->status === 'present' ? 'in-time' : ($attendance->status === 'leave' ? 'leave' : 'holiday') }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>

                            <td class="px-4 py-2 text-center space-x-2">
                                <!-- View -->
                                <button wire:key="btn-{{ $attendance->id }}-view"
                                    wire:click="showPopup('{{ $attendance->id }}', 'view')" wire:loading.attr="disabled"
                                    wire:target="showPopup('{{ $attendance->id }}', 'view')"
                                    class="action-button view relative">

                                    <span wire:loading.remove wire:target="showPopup('{{ $attendance->id }}', 'view')">
                                        <i class="fas fa-eye"></i>
                                    </span>

                                    <span wire:loading wire:target="showPopup('{{ $attendance->id }}', 'view')"
                                        class="animate-spin">
                                        <i class="fas fa-spinner text-xs"></i>
                                    </span>
                                </button>




                                <!-- Edit -->
                                <button wire:key="btn-{{ $attendance->id }}-edit"
                                    wire:click="showPopup('{{ $attendance->id }}', 'edit')" wire:loading.attr="disabled"
                                    wire:target="showPopup('{{ $attendance->id }}', 'edit')"
                                    class="action-button edit relative">

                                    <span wire:loading.remove wire:target="showPopup('{{ $attendance->id }}', 'edit')">
                                        <i class="fas fa-pencil-alt"></i>
                                    </span>
                                    <span wire:loading wire:target="showPopup('{{ $attendance->id }}', 'edit')"
                                        class="animate-spin">
                                        <i class="fas fa-spinner text-xs"></i>
                                    </span>
                                </button>



                                <!-- Delete -->
                                <button wire:key="btn-{{ $attendance->id }}-delete"
                                    wire:click="showPopup('{{ $attendance->id }}', 'delete')" wire:loading.attr="disabled"
                                    wire:target="showPopup('{{ $attendance->id }}', 'delete')"
                                    class="action-button delete relative">

                                    <span wire:loading.remove wire:target="showPopup('{{ $attendance->id }}', 'delete')">
                                        <i class="fas fa-trash-alt"></i>
                                    </span>
                                    <span wire:loading wire:target="showPopup('{{ $attendance->id }}', 'delete')"
                                        class="animate-spin">
                                        <i class="fas fa-spinner text-xs"></i>
                                    </span>
                                </button>



                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
        <div class="lex justify-end items-center text-sm text-gray-600">
            <div class="flex justify-end">
                {{ $attendanceList->links('livewire.pagination') }}
            </div>
        </div>

    </div>
</div>