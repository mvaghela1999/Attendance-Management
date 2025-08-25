<div class="space-y-8 p-6">
    <h2 class="text-2xl font-bold text-gray-800">📊 Live Excel Update</h2>

    {{-- Success & Error Messages --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
            class="p-3 text-sm text-green-700 bg-green-100 border border-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if ($errorMessage)
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
            class="p-3 text-sm text-red-600 bg-red-100 border border-red-200 rounded">
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-blue-600 text-white p-5 rounded-lg shadow">
            <p class="text-sm opacity-80">Today’s Business</p>
            <h3 class="text-2xl font-bold">₹{{ number_format($todayOverallTotal, 2) }}</h3>
        </div>
        <div class="bg-red-600 text-white p-5 rounded-lg shadow">
            <p class="text-sm opacity-80">Current Month Business</p>
            <h3 class="text-2xl font-bold">₹{{ number_format($currentMonthTotal, 2) }}</h3>
        </div>
    </div>

    {{-- Filters & Inputs --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
            <label class="text-sm font-semibold text-gray-700">Employee</label>
            {{-- Added .live to ensure the state is always in sync with the server --}}
            <select wire:model.live="selectedEmployee"
                class="px-3 py-2 border rounded text-sm text-gray-700 focus:ring focus:ring-blue-500">
                <option value="all">All Employees</option>
                @foreach ($employees as $emp)
                    @php
                        $hasTodayEntry = $emp->business->isNotEmpty();
                        $empName = $emp->user->name ?? 'Unknown';
                    @endphp
                    <option value="{{ $emp->id }}">
                        {{ $hasTodayEntry ? '✅' : '❌' }} {{ $empName }}
                    </option>
                @endforeach
            </select>
            @error('selectedEmployee') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label class="text-sm font-semibold text-gray-700">Date</label>
            <input type="date" wire:model.live="date"
                class="px-3 py-2 border rounded text-sm text-gray-700 focus:ring focus:ring-blue-500" />
            @error('date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label class="text-sm font-semibold text-gray-700">Amount</label>
            <input type="text" wire:model.defer="amount" placeholder="Enter business amount"
                class="px-3 py-2 border rounded text-sm text-gray-700 focus:ring focus:ring-green-500" />
            @error('amount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-2">
            <button wire:click="confirmAddBusiness"
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm font-medium">
                Add Business
            </button>
            <button wire:click="exportExcel"
                class="flex-1 px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm font-medium">
                Export Excel
            </button>

            {{-- Toggle Button --}}
            <button wire:click="toggleExcelColors" title="Toggle Excel Color Settings"
                class="p-2 border rounded text-gray-600 hover:text-blue-600 hover:border-blue-400 transition">
                @if ($useExcelColors)
                    <i class="fas fa-paint-brush"></i>
                @else
                    <i class="fas fa-palette"></i>
                @endif
            </button>
        </div>
    </div>

    {{-- Excel Color Customization Options --}}
    @if ($useExcelColors)
        <div class="mt-6 bg-gray-50 border border-gray-200 p-4 rounded-lg shadow-inner space-y-4">
            <h3 class="text-lg font-bold text-gray-700 border-b pb-2">🎨 Excel Export Color Settings</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Your color inputs --}}
                <div class="flex flex-col gap-1">
                    <label for="excelDateHeaderColor" class="text-sm font-medium text-gray-700">Date Header</label>
                    <input type="color" id="excelDateHeaderColor" wire:model.live="frontendDateHeaderColor"
                        class="w-full h-10 rounded border cursor-pointer" title="Date Header Color">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="excelHeaderBgColor" class="text-sm font-medium text-gray-700">Header Background</label>
                    <input type="color" id="excelHeaderBgColor" wire:model.live="frontendHeaderBgColor"
                        class="w-full h-10 rounded border cursor-pointer" title="Header Background Color">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="excelDataRowBgColor" class="text-sm font-medium text-gray-700">Data Row Background</label>
                    <input type="color" id="excelDataRowBgColor" wire:model.live="frontendDataRowBgColor"
                        class="w-full h-10 rounded border cursor-pointer" title="Data Row Color">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="excelBusinessAmountBgColor" class="text-sm font-medium text-gray-700">Business
                        Amount</label>
                    <input type="color" id="excelBusinessAmountBgColor" wire:model.live="frontendBusinessAmountBgColor"
                        class="w-full h-10 rounded border cursor-pointer" title="Business Amount Color">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="excelTotalRowBgColor" class="text-sm font-medium text-gray-700">Total Row</label>
                    <input type="color" id="excelTotalRowBgColor" wire:model.live="frontendTotalRowBgColor"
                        class="w-full h-10 rounded border cursor-pointer" title="Total Row Color">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="excelGrandTotalBgColor" class="text-sm font-medium text-gray-700">Grand Total</label>
                    <input type="color" id="excelGrandTotalBgColor" wire:model.live="frontendGrandTotalBgColor"
                        class="w-full h-10 rounded border cursor-pointer" title="Grand Total Color">
                </div>
            </div>
        </div>
    @endif

    {{-- Business Table --}}
    <div class="overflow-x-auto rounded-lg shadow border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 font-semibold">
                <tr>
                    <th class="px-4 py-3">EMP ID</th>
                    <th class="px-4 py-3">Employee</th>
                    <th class="px-4 py-3">Today’s Business</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($filteredRecords as $record)
                    {{-- Added wire:key to help Livewire track elements accurately --}}
                    <tr wire:key="{{ $record->id }}">
                        <td class="px-4 py-3">
                            <span
                                class="inline-block px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                                {{ $record->employee->employee_code }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold text-gray-800">
                            <span
                                class="inline-flex items-center px-2 py-1 text-xs font-semibold text-slate-800 bg-slate-100 rounded">
                                {{ $record->employee->user->name }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded">
                                ₹{{ number_format($record->today_business, 2) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            {{-- This button now has a reliable wire:click handler --}}
                            <button wire:click="openEditModal({{ $record->id }})" class="text-blue-600 hover:text-blue-800"
                                title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-center text-gray-500">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6 flex justify-between items-center text-sm text-gray-600">
        @if ($filteredRecords->count())
            <div>
                Showing <span class="font-semibold">{{ $filteredRecords->firstItem() }}</span> to
                <span class="font-semibold">{{ $filteredRecords->lastItem() }}</span> of
                <span class="font-semibold">{{ $filteredRecords->total() }}</span> results
            </div>
        @else
            <div>No data available.</div>
        @endif


        <div class="mt-6 flex justify-end items-center text-sm text-gray-600">
            <div class="flex justify-end">
                <div class="mt-4">
                    {{ $filteredRecords->links('livewire.pagination') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Confirmation Modal (for Add Business) --}}
    @if ($showConfirmModal)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div class="bg-white p-6 rounded-lg shadow w-full max-w-sm">
                <h2 class="text-lg font-semibold mb-4">Confirm Business Entry</h2>
                <p class="text-sm text-gray-700 mb-4">
                    Are you sure you want to add ₹{{ $amount }} for
                    <strong>{{ $employees->find($selectedEmployee)->user->name ?? '' }}</strong>
                    on <strong>{{ $date }}</strong>?
                </p>
                <div class="flex justify-end gap-3">
                    <button wire:click="$set('showConfirmModal', false)"
                        class="px-4 py-2 rounded border text-sm">Cancel</button>
                    <button wire:click="addBusinessConfirmed"
                        class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">Confirm</button>
                </div>
            </div>
        </div>
    @endif

    {{-- New: Edit Business Modal --}}
    @if ($showEditModal)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div class="bg-white p-6 rounded-lg shadow w-full max-w-md">
                <h2 class="text-lg font-semibold mb-4">Edit Business Entry</h2>

                <div class="space-y-4">
                    <div>
                        <label for="editEmployee" class="block text-sm font-medium text-gray-700">Employee</label>
                        <select id="editEmployee" wire:model="editEmployeeId"
                            class="mt-1 block w-full px-3 py-2 border rounded text-sm text-gray-700 focus:ring focus:ring-blue-500">
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->user->name ?? 'Unknown' }}</option>
                            @endforeach
                        </select>
                        @error('editEmployeeId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="editDate" class="block text-sm font-medium text-gray-700">Date</label>
                        <input type="date" id="editDate" wire:model="editDate"
                            class="mt-1 block w-full px-3 py-2 border rounded text-sm text-gray-700 focus:ring focus:ring-blue-500" />
                        @error('editDate') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="editAmount" class="block text-sm font-medium text-gray-700">Amount</label>
                        <input type="text" id="editAmount" wire:model.defer="editAmount" placeholder="Enter new amount"
                            class="mt-1 block w-full px-3 py-2 border rounded text-sm text-gray-700 focus:ring focus:ring-green-500" />
                        @error('editAmount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button wire:click="closeEditModal" class="px-4 py-2 rounded border text-sm">Cancel</button>
                    <button wire:click="updateBusiness"
                        class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Update</button>
                </div>
            </div>
        </div>
    @endif
</div>
