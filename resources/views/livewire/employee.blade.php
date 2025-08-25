<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-800">Employees</h2>


        @if ($successMessage)
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-cloak
                x-transition.opacity.duration.300ms
                class="bg-green-50 border border-green-300 text-green-800 px-4 py-2 rounded-md shadow text-sm font-medium mr-4">
                {{ $successMessage }}
            </div>
        @endif


        {{-- Buttons Side by Side --}}
        <div class="flex space-x-2">
            <button wire:click="openModal" wire:loading.attr="disabled"
                class="bg-blue-600 hover:bg-blue-700     text-white px-4 py-2 rounded shadow flex items-center gap-2 text-sm h-10">
                <i class="fas fa-plus"></i>
                <span>Add New User</span>
                <span wire:loading wire:target="openModal">
                    <i class="fas fa-spinner fa-spin ml-2"></i>
                </span>
            </button>


            @livewire('add-employee-modal')
        </div>


    </div>


    <div class="overflow-x-auto">
        <table class="min-w-full text-sm bg-white rounded shadow" id="employeeTable">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Employee ID</th>
                    <th class="px-4 py-2 text-left">Department</th>
                    <th class="px-4 py-2 text-left">Position</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr class="border-t">
                        <td class="px-4 py-2 flex items-center space-x-3">
                            @php
                                $name = $employee->user->name;
                                $initials = strtoupper(collect(explode(' ', $name))->map(fn($n) => substr($n, 0, 1))->implode(''));
                                $colors = ['bg-blue-500', 'bg-orange-500', 'bg-green-500', 'bg-purple-500'];
                                $colorClass = $colors[$loop->index % count($colors)];
                            @endphp
                            <div
                                class="w-8 h-8 rounded-full flex items-center justify-center text-white font-semibold text-xs {{ $colorClass }}">
                                {{ $initials }}
                            </div>
                            <span>{{ $name }}</span>
                        </td>
                        <td class="px-4 py-2">{{ $employee->employee_code }}</td>
                        <td class="px-4 py-2">{{ $employee->department->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $employee->designation->title ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $employee->user->email }}</td>
                        <td class="px-4 py-2 text-center space-x-2">
                            {{-- View Button --}}
                            <button wire:key="btn-{{ $employee->id }}-view"
                                wire:click="showEmployeeModal('{{ $employee->id }}', 'view')" wire:loading.attr="disabled"
                                wire:target="showEmployeeModal('{{ $employee->id }}','view')"
                                class="relative action-button view bg-blue-500 hover:bg-blue-600 text-white p-2 text-xs transition duration-150 ease-in-out">
                                <span wire:loading.remove wire:target="showEmployeeModal('{{ $employee->id }}','view')">
                                    <i class="fas fa-eye"></i>
                                </span>
                                <span wire:loading wire:target="showEmployeeModal('{{ $employee->id }}','view')"
                                    class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                </span>
                            </button>


                            {{-- Edit Button --}}
                            <button wire:key="btn-{{ $employee->id }}-edit"
                                wire:click="showEmployeeModal('{{ $employee->id }}', 'edit')" wire:loading.attr="disabled"
                                wire:target="showEmployeeModal('{{ $employee->id }}','edit')"
                                class="relative action-button edit bg-yellow-500 hover:bg-yellow-600 text-white p-2 text-xs transition duration-150 ease-in-out">
                                <span wire:loading.remove wire:target="showEmployeeModal('{{ $employee->id }}','edit')">
                                    <i class="fas fa-pencil-alt"></i>
                                </span>
                                <span wire:loading wire:target="showEmployeeModal('{{ $employee->id }}','edit')"
                                    class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                </span>
                            </button>


                            {{-- Delete Button --}}
                            <button wire:key="btn-{{ $employee->id }}-delete"
                                wire:click="showEmployeeModal('{{ $employee->id }}', 'delete')" wire:loading.attr="disabled"
                                wire:target="showEmployeeModal('{{ $employee->id }}','delete')"
                                class="relative action-button delete bg-red-500 hover:bg-red-600 text-white p-2 text-xs transition duration-150 ease-in-out">
                                <span wire:loading.remove wire:target="showEmployeeModal('{{ $employee->id }}','delete')">
                                    <i class="fas fa-trash-alt"></i>
                                </span>
                                <span wire:loading wire:target="showEmployeeModal('{{ $employee->id }}','delete')"
                                    class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                </span>
                            </button>
                            <button wire:click="downloadReport({{ $employee->id }})" wire:loading.attr="disabled"
                                class="relative action-button report bg-green-500 hover:bg-green-600 text-white p-2 text-xs transition duration-150 ease-in-out">
                                <i class="fas fa-file-pdf"></i>
                            </button>

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">No employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Links --}}
    <div class="mt-6">
        {{ $employees->links('livewire.pagination') }}
    </div>

    {{-- Include the separate modal component --}}
    <livewire:employe-modal />
    <div>
        @if ($showModal)
            <div class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                <div class="bg-white rounded-lg w-full max-w-md p-6 space-y-4">
                    <h3 class="text-xl font-semibold text-gray-800">Add New User</h3>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" wire:model="name"
                                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-indigo-200" />
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" wire:model="email"
                                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-indigo-200" />
                            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" wire:model="password"
                                class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-indigo-200" />
                            @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end space-x-2 mt-4">
                        <button wire:click="$set('showModal', false)"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded">Cancel</button>
                        <button wire:click="saveUser"
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">Save</button>
                    </div>
                </div>
            </div>
        @endif
    </div>

</div>