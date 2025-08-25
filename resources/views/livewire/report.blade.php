<div id="attendance-content" class="content-section p-6 bg-white rounded-xl shadow-md active">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Report</h2>
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-500 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Total Present Days</div>
            <div class="text-2xl font-bold">{{ $totalPresent }}</div>
        </div>
        <div class="bg-red-500 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Total Absent Days</div>
            <div class="text-2xl font-bold">{{ $totalAbsent }}</div>
        </div>
        <div class="bg-yellow-500 text-white p-4 rounded-lg shadow-md">
            <div class="text-sm opacity-80">Total Leaves</div>
            {{-- Assuming $totalLeaves is passed from the Livewire component. If not, you might need to calculate it or add it to the component. --}}
            <div class="text-2xl font-bold">0</div> 
        </div>
    </div>

    <!-- Filter UI -->
    <form wire:submit.prevent class="mb-6 p-4 bg-gray-50 rounded-lg shadow-sm">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Filters (Left Side) -->
            <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                <div>
                    <label for="month-picker" class="block text-gray-700 text-sm font-semibold mb-1">Month</label>
                    {{-- Changed type to "month" for a better month-only selection UI --}}
                    <input type="month" id="month-picker" wire:model.live="month"
                        class="border px-3 py-2 rounded-md shadow-sm w-full sm:w-auto" />
                </div>
            </div>

            <!-- Generate Button (Right Side) -->
            <div class="flex items-end">
                <button wire:click="exportExcel" wire:loading.attr="disabled"
                    class="bg-green-600 text-white px-4 py-2 rounded-md shadow hover:bg-green-700 transition relative">
                    <span wire:loading.remove>📥 Generate Report</span>
                    <span wire:loading>
                        <svg class="animate-spin h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        Generating...
                    </span>
                </button>
            </div>
        </div>
    </form>

   
</div>
