<div>
    @if ($isOpen)
       <div
    x-data="{ open: @entangle('isOpen') }"
    x-show="open"
    x-transition.opacity
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
            <div class="bg-white w-full max-w-3xl p-6 rounded-xl shadow-lg relative">
                <button wire:click="closeModal"
                        class="absolute top-4 right-4 text-2xl text-gray-400 hover:text-gray-700">&times;</button>
                
                @if ($mode === 'view' && $selectedEmployee)
                    <div class="flex flex-col sm:flex-row gap-6">
                        {{-- Left Profile Panel --}}
                        <div class="sm:w-1/3 bg-gradient-to-br from-indigo-500 to-purple-500 text-white p-6 rounded-xl shadow-lg">
                            <div class="text-center">
                                @php
                                    $name = $selectedEmployee->user->name;
                                    $initials = strtoupper(collect(explode(' ', $name))->map(fn($n) => substr($n, 0, 1))->implode(''));
                                @endphp
                                <div class="w-24 h-24 mx-auto rounded-full flex items-center justify-center text-2xl font-bold bg-white text-indigo-600 shadow">
                                    {{ $initials }}
                                </div>
                                <h2 class="mt-4 text-xl font-semibold">{{ $selectedEmployee->user->name }}</h2>
                                <p class="text-sm opacity-80 mt-1">
                                    {{ $selectedEmployee->designation->title ?? '—' }}<br>
                                    {{ $selectedEmployee->department->name ?? '—' }}
                                </p>
                                <div class="mt-4">
                                    @if ($selectedEmployee->user->status === 'Active')
                                        <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs">Active</span>
                                    @else
                                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs">Inactive</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Right Details Panel --}}
                        <div class="sm:w-2/3 bg-gray-50 p-6 rounded-xl shadow text-sm text-gray-800">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><div class="font-semibold text-gray-500">Employee ID</div><div>{{ $selectedEmployee->id }}</div></div>
                                <div><div class="font-semibold text-gray-500">Employee Code</div><div>{{ $selectedEmployee->employee_code }}</div></div>
                                <div><div class="font-semibold text-gray-500">User ID</div><div>{{ $selectedEmployee->user_id }}</div></div>
                                <div><div class="font-semibold text-gray-500">Joining Date</div><div>{{ $selectedEmployee->joining_date }}</div></div>
                                <div><div class="font-semibold text-gray-500">Phone</div><div>{{ $selectedEmployee->phone }}</div></div>
                                <div><div class="font-semibold text-gray-500">Email</div><div>{{ $selectedEmployee->user->email }}</div></div>
                                <div class="sm:col-span-2"><div class="font-semibold text-gray-500">Address</div><div>{{ $selectedEmployee->address }}</div></div>
                            </div>
                        </div>
                    </div>

                @elseif ($mode === 'edit' && $selectedEmployee)
                    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Employee</h2>
                    <form wire:submit.prevent="save" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
                        <div>
                            <label class="block mb-1 font-semibold">Name</label>
                            <input type="text" wire:model="name" class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-1 font-semibold">Email</label>
                            <input type="email" wire:model="email" class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-1 font-semibold">Employee Code</label>
                            <input type="text" wire:model="employee_code" class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('employee_code') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-1 font-semibold">Phone</label>
                            <input type="text" wire:model="phone" class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block mb-1 font-semibold">Address</label>
                            <input type="text" wire:model="address" class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block mb-1 font-semibold">Joining Date</label>
                            <input type="date" wire:model="joining_date" class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('joining_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <div>
    <label class="block mb-1 font-semibold">Department</label>
    <select wire:model="department_id" class="w-full border rounded-lg px-3 py-2">
        <option value="">Select Department</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}">{{ $department->name }}</option>
        @endforeach
    </select>
    @error('department_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
</div>

                        </div>
                        <div>
                           <div>
    <label class="block mb-1 font-semibold">Designation</label>
    <select wire:model="designation_id" class="w-full border rounded-lg px-3 py-2">
        <option value="">Select Designation</option>
        @foreach ($designations as $designation)
            <option value="{{ $designation->id }}">{{ $designation->title }}</option>
        @endforeach
    </select>
    @error('designation_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
</div>

                        <div class="sm:col-span-2 flex justify-end gap-2 mt-4">
                            <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Changes</button>
                        </div>
                    </form>

                @elseif ($mode === 'delete' && $selectedEmployee)
                    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Delete Employee</h2>
                    <p class="text-gray-700 mb-4">Are you sure you want to delete <strong>{{ $selectedEmployee->user->name }}</strong>? This action cannot be undone.</p>
                    <div class="flex justify-end gap-2">
                        <button wire:click="closeModal" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Cancel</button>
                        <button wire:click="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>