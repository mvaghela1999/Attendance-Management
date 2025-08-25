<div>
    @if($isOpen)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm px-4 py-8 overflow-y-auto">
            <div class="bg-white w-full max-w-3xl rounded-2xl shadow-xl p-8 relative">

                {{-- Modal Title --}}
                <h2 class="text-2xl font-bold text-gray-800 border-b pb-4 mb-6">
                    @if(!$attendance)
                        📝 Manual Attendance Entry
                    @elseif($isEdit)
                        ✏️ Edit Attendance
                    @elseif($isDelete)
                        🗑️ Delete Attendance
                    @else
                        👤 Attendance Profile
                    @endif
                </h2>

                {{-- Success Flash --}}
                @if(session('success'))
                    <div class="mb-4 p-4 rounded border border-green-300 bg-green-50 text-green-800 font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- FORM: CREATE / EDIT --}}
                @if(!$isDelete && ($isEdit || !$attendance))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        @if(!$attendance)
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Employee</label>
                                <select wire:model="employee_id"
                                    class="w-full rounded-md border border-gray-300 px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">
                                            {{ $emp->user->name ?? 'N/A' }} ({{ $emp->employee_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                            <input type="date" wire:model="date"
                                class="w-full rounded-md border border-gray-300 px-4 py-2 focus:ring-blue-500 focus:border-blue-500" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select wire:model="status"
                                class="w-full rounded-md border border-gray-300 px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select</option>
                                <option value="present">Present</option>
                                <option value="leave">Leave</option>
                                <option value="absent">Absent</option>
                                <option value="holiday">Holiday</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Check In</label>
                            <input type="time" wire:model="check_in"
                                class="w-full rounded-md border border-gray-300 px-4 py-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Check Out</label>
                            <input type="time" wire:model="check_out"
                                class="w-full rounded-md border border-gray-300 px-4 py-2" />
                        </div>

                       

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Break Time (Min)</label>
                            <input type="number" wire:model="early_leave"
                                class="w-full rounded-md border border-gray-300 px-4 py-2" />
                        </div>

                      
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-6 flex justify-end gap-3">
                        <button wire:click="save" wire:loading.attr="disabled" wire:target="save"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold shadow-sm flex items-center justify-center">
                            <span wire:loading.remove wire:target="save">
                                {{ $attendance ? 'Update' : 'Save' }}
                            </span>
                            <span wire:loading wire:target="save" class="animate-spin ml-2">
                                <i class="fas fa-spinner"></i>
                            </span>
                        </button>

                        <button wire:click="closePopup" wire:loading.attr="disabled" wire:target="closePopup"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg shadow-sm flex items-center justify-center">
                            <span wire:loading.remove wire:target="closePopup">Cancel</span>
                            <span wire:loading wire:target="closePopup" class="animate-spin ml-2">
                                <i class="fas fa-spinner text-sm"></i>
                            </span>
                        </button>
                    </div>


                    {{-- DELETE CONFIRMATION --}}
                @elseif($isDelete)
                    <div class="text-center text-gray-700 py-6">
                        <p class="text-lg">Are you sure you want to delete the attendance record for:</p>
                        <p class="font-bold text-xl text-red-600 mt-4 mb-6">
                            {{ $attendance->employee->user->name ?? 'N/A' }}
                        </p>

                        <div class="flex justify-center gap-4">
                            <button wire:click="delete" wire:loading.attr="disabled" wire:target="delete"
                                class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-semibold flex items-center justify-center">
                                <span wire:loading.remove wire:target="delete">Confirm Delete</span>
                                <span wire:loading wire:target="delete" class="animate-spin ml-2">
                                    <i class="fas fa-spinner text-sm"></i>
                                </span>
                            </button>

                            <button wire:click="closePopup" wire:loading.attr="disabled" wire:target="closePopup"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg flex items-center justify-center">
                                <span wire:loading.remove wire:target="closePopup">Cancel</span>
                                <span wire:loading wire:target="closePopup" class="animate-spin ml-2">
                                    <i class="fas fa-spinner text-sm"></i>
                                </span>
                            </button>
                        </div>

                    </div>

                    {{-- PROFILE VIEW --}}
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-800">
                        <div class="col-span-2">
                            <p class="font-semibold text-lg text-blue-800 mb-2">👤
                                {{ $attendance->employee->user->name ?? 'N/A' }}
                            </p>
                        </div>
                        <div><strong>Date:</strong> {{ $attendance->date }}</div>
                        <div><strong>Status:</strong> {{ ucfirst($attendance->status) }}</div>
                        <div><strong>Check In:</strong> {{ $attendance->check_in ?? '--' }}</div>
                        <div><strong>Check Out:</strong> {{ $attendance->check_out ?? '--' }}</div>
                        <div><strong>Late By:</strong> {{ $attendance->late_by ?? '0' }} Min</div>
                        <div><strong>Break Time:</strong> {{ $attendance->early_leave ?? '0' }} Min</div>
                        <div><strong>Overtime:</strong> {{ $attendance->overtime_hours ?? '0' }} Hrs</div>
                        <div><strong>Latitude:</strong> {{ $attendance->latitude ?? '-' }}</div>
                        <div><strong>Longitude:</strong> {{ $attendance->longitude ?? '-' }}</div>
                    </div>

                    <div class="mt-6 text-right">
                        <button wire:click="closePopup" wire:loading.attr="disabled" wire:target="closePopup"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg flex items-center justify-center">
                            <span wire:loading.remove wire:target="closePopup">Close</span>
                            <span wire:loading wire:target="closePopup" class="animate-spin ml-2">
                                <i class="fas fa-spinner text-sm"></i>
                            </span>
                        </button>
                    </div>

                @endif
            </div>
        </div>
    @endif
</div>