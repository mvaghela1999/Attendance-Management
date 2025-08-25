<div class="p-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Work Detail Summary</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-green-600 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Today Bussiness</div>
            <div class="text-2xl font-bold">10</div>
        </div>
        <div class="bg-red-600 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Current Bussiness</div>
            <div class="text-2xl font-bold">20</div>
        </div>
    </div>

    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold text-gray-800">Daily Work Overview</h3>
        <div class="flex items-center space-x-2">
            <input type="text" wire:model.live.debounce.500ms="search" placeholder="Search by name or reason"
                class="border px-3 py-2 rounded-md shadow-sm" />
            <input type="date" wire:model.live="selectedDate" class="border px-3 py-2 rounded-md shadow-sm" />
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded shadow text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Employee Name</th>
                    <th class="px-4 py-2 text-left">Total Call</th>
                    <th class="px-4 py-2 text-left">Total Message</th>
                    <th class="px-4 py-2 text-left">New Customer</th>
                    <th class="px-4 py-2 text-left">Date</th>
                    <th class="px-4 py-2 text-left">Today Business</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workDetails as $detail)
                    <tr class="border-t hover:bg-gray-50 text-center">
                        <td class="px-4 py-2 font-medium text-gray-800">
                            {{ $detail->employee->user->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-2 text-gray-700">{{ $detail->total_call }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $detail->total_msg }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $detail->new_customer }}</td>
                       
                        <td class="px-4 py-2 text-gray-700">
                            {{ \Carbon\Carbon::parse($detail->created_at)->format('d M Y') }}
                        </td>
                         <td class="px-4 py-2 font-bold text-green-600">₹{{ number_format($detail->today_business, 2) }}</td>
                        <td>
                            <button wire:click="$dispatch('openWorkModal', {{ json_encode([$detail->id, 'view']) }})"
                                class="action-button view">
                                <i class="fas fa-eye"></i>
                            </button>

                            <button wire:click="$dispatch('openWorkModal', {{ json_encode([$detail->id, 'edit']) }})"
                                class="action-button edit">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">No work records found.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
  
   <div class="mt-6 flex justify-end items-center text-sm text-gray-600">
            <div class="flex justify-end">
                <div class="mt-4">
                    {{ $workDetails->links('livewire.pagination') }}
                </div>
            </div>
        </div>

</div>