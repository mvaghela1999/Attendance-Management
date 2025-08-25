<div>
    @if($show)
    <div class="fixed inset-0 bg-black bg-opacity-40 z-40 flex items-center justify-center">
        <div class="bg-white w-full max-w-lg rounded-xl p-6 shadow-xl relative">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 capitalize">{{ $mode }} Work Detail</h2>

            <div class="space-y-4">
                <div><strong>Employee:</strong> {{ $work->employee->user->name ?? 'N/A' }}</div>

                @if($mode === 'view')
                    <div><strong>Total Call:</strong> {{ $total_call }}</div>
                    <div><strong>Total Message:</strong> {{ $total_msg }}</div>
                    <div><strong>New Customer:</strong> {{ $new_customer }}</div>
                    <div><strong>Today Business:</strong> ₹{{ number_format($today_business, 2) }}</div>
                @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Total Call</label>
                        <input type="number" wire:model="total_call" class="w-full px-3 py-2 border rounded" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Total Message</label>
                        <input type="number" wire:model="total_msg" class="w-full px-3 py-2 border rounded" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">New Customer</label>
                        <input type="number" wire:model="new_customer" class="w-full px-3 py-2 border rounded" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Today Business</label>
                        <input type="text" wire:model="today_business" class="w-full px-3 py-2 border rounded" />
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-end space-x-2">
                <button wire:click="$set('show', false)" class="px-4 py-2 bg-gray-500 text-white rounded">Close</button>

                @if($mode === 'edit')
                    <button wire:click="update" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
