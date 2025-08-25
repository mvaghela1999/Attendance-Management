<div>

    <div class="flex items-start justify-between gap-x-4 mb-4 w-full">

     

        <button wire:click="openModal" wire:loading.attr="disabled"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow flex items-center gap-2">
            <i class="fas fa-plus"></i> Add New Employee
            <span wire:loading wire:target="openModal"><i class="fas fa-spinner fa-spin"></i></span>
        </button>

    </div>


    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
            wire:click.self="closeModal">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl p-6 space-y-6">
                <div class="flex justify-between items-center border-b pb-2">
                    <h3 class="text-xl font-semibold text-gray-700">Add New Employee</h3>
                    <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700 text-xl">&times;</button>
                </div>

                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <select wire:model="user_id" class="w-full border px-3 py-2 rounded">
                            <option value="">Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>

                        @error('user_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Employee Code</label>
                        <input type="text" wire:model="employee_code" class="w-full border px-3 py-2 rounded text-gray-700">
                        @error('employee_code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <input type="text" wire:model="phone" placeholder="Phone" class="w-full border px-3 py-2 rounded">
                    <input type="text" wire:model="address" placeholder="Address" class="w-full border px-3 py-2 rounded">

                    <input type="date" wire:model="joining_date" class="w-full border px-3 py-2 rounded">
                    @error('joining_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <select wire:model="department_id" class="w-full border px-3 py-2 rounded">
                        <option value="">Select Department</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <select wire:model="designation_id" class="w-full border px-3 py-2 rounded">
                        <option value="">Select Designation</option>
                        @foreach ($designations as $desig)
                            <option value="{{ $desig->id }}">{{ $desig->title }}</option>
                        @endforeach
                    </select>
                    @error('designation_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <div class="flex justify-end space-x-2 pt-4 border-t">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-md text-sm">Cancel</button>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm flex items-center gap-2"
                            wire:loading.attr="disabled">
                            <span>Save</span>
                            <span wire:loading wire:target="save"><i class="fas fa-spinner fa-spin"></i></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>