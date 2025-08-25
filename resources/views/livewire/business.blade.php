<div class="p-4">
    {{-- Summary --}}
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Business Report</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-green-600 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Total Goal Business</div>
            <div class="text-2xl font-bold">{{ number_format($this->totalGoal) }}</div>
        </div>
        <div class="bg-blue-600 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Current Business</div>
            <div class="text-2xl font-bold">{{ number_format($this->totalCurrent) }}</div>
        </div>
        <div class="bg-yellow-500 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Remaining Business</div>
            <div class="text-2xl font-bold">{{ number_format($this->totalRemaining) }}</div>
        </div>
    </div>

    {{-- Header & Filters --}}
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold text-gray-800">Daily Business Overview</h3>
        <div class="flex items-center space-x-2">
            <input type="date" wire:model.live="start_date" class="border px-3 py-2 rounded-md shadow-sm" />
            <input type="date" wire:model.live="end_date" class="border px-3 py-2 rounded-md shadow-sm" />
            <select wire:model.live="employee_id" class="border px-3 py-2 rounded-md shadow-sm">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->user->name ?? 'N/A' }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded shadow text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">EMP Code</th>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Today Business</th>
                    <th class="px-4 py-2 text-left">Current Business</th>
                    <th class="px-4 py-2 text-left">Remaining</th>
                    <th class="px-4 py-2 text-center">Date</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($businesses as $b)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">
                            <span class="time-button orange">
                                {{ strtoupper($b->employee->employee_code ?? 'NA') }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <span class="time-button green">
                                {{ strtoupper($b->employee->user->name ?? 'N/A') }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <span class="time-button orange">
                                {{ number_format($b['today_business']) }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <span class="time-button green">
                                @php
                                    $currentBusiness = \App\Models\BusinessMetric::where('employee_id', $b->employee->id)
                                        ->whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->sum('today_business');
                                @endphp
                                {{ number_format($currentBusiness) }}
                            </span>
                        </td>

                        <td class="px-4 py-2">
                            <span class="time-button danger">
                                {{ number_format($b['goal_business'] - $currentBusiness) }}
                            </span>
                        </td>

                        <td class="px-4 py-2">
                            <span class="time-button yellow">
                                {{ \Carbon\Carbon::parse($b['created_at'])->format('d-m-Y') }}
                            </span>
                        </td>

                        <td class="px-4 py-2 text-center">
                            <div class="flex justify-center space-x-2">
                                <button wire:key="btn-{{ $b->id }}-view" wire:click="showPopup('{{ $b->id }}', 'view')"
                                    wire:loading.attr="disabled" wire:target="showPopup('{{ $b->id }}', 'view')"
                                    class="action-button view relative">
                                    <span wire:loading.remove wire:target="showPopup('{{ $b->id }}', 'view')"><i
                                            class="fas fa-eye"></i></span>
                                    <span wire:loading wire:target="showPopup('{{ $b->id }}', 'view')"
                                        class="animate-spin"><i class="fas fa-spinner text-xs"></i></span>
                                </button>
                                <button wire:key="btn-{{ $b->id }}-edit" wire:click="showPopup('{{ $b->id }}', 'edit')"
                                    wire:loading.attr="disabled" wire:target="showPopup('{{ $b->id }}', 'edit')"
                                    class="action-button edit relative">
                                    <span wire:loading.remove wire:target="showPopup('{{ $b->id }}', 'edit')"><i
                                            class="fas fa-pencil-alt"></i></span>
                                    <span wire:loading wire:target="showPopup('{{ $b->id }}', 'edit')"
                                        class="animate-spin"><i class="fas fa-spinner text-xs"></i></span>
                                </button>
                                <button wire:key="btn-{{ $b->id }}-delete" wire:click="showPopup('{{ $b->id }}', 'delete')"
                                    wire:loading.attr="disabled" wire:target="showPopup('{{ $b->id }}', 'delete')"
                                    class="action-button delete relative">
                                    <span wire:loading.remove wire:target="showPopup('{{ $b->id }}', 'delete')"><i
                                            class="fas fa-trash-alt"></i></span>
                                    <span wire:loading wire:target="showPopup('{{ $b->id }}', 'delete')"
                                        class="animate-spin"><i class="fas fa-spinner text-xs"></i></span>
                                </button>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-2 text-center text-gray-500">No data found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-end items-center text-sm text-gray-600">
        <div class="flex justify-end">
            <div class="mt-4">
                {{ $businesses->links('livewire.pagination') }}
            </div>
        </div>
    </div>
</div>