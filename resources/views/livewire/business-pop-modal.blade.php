<div>
    @if ($isOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
            wire:keydown.escape="closePopup" tabindex="0">
            <div class="absolute inset-0" wire:click="closePopup"></div>

            <div class="relative z-10 w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 sm:p-8 space-y-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-gray-800">
                        {{ ucfirst($mode) }} Business
                    </h2>
                    <button wire:click="closePopup" class="text-gray-400 hover:text-gray-600 transition">
                        ✕
                    </button>
                </div>

                @if ($business)
                    @if ($mode === 'view')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <div class="text-gray-500">Employee</div>
                                <div class="font-medium">{{ $business->employee->user->name ?? 'N/A' }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Today Business</div>
                                <div class="font-medium">{{ $business->today_business }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Current Business</div>
                                <div class="font-medium">{{ $business->current_business }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Goal Business</div>
                                <div class="font-medium">{{ $business->goal_business }}</div>
                            </div>
                        </div>

                    @elseif ($mode === 'edit')
                        <form wire:submit.prevent="updateBusiness" class="space-y-4">
                            @foreach (['today_business' => 'Today Business', 'current_business' => 'Current Business', 'goal_business' => 'Goal Business'] as $field => $label)
                                <div>
                                    <label class="block text-sm text-gray-700 font-medium">{{ $label }}</label>
                                    <input type="number" step="0.01" min="0" wire:model.defer="{{ $field }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:border-blue-500
                                {{ in_array($field, ['current_business', 'goal_business']) ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                        {{ in_array($field, ['current_business', 'goal_business']) ? 'readonly disabled' : '' }} />
                                    @error($field)
                                        <span class="text-red-600 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="flex justify-end gap-3 pt-2">
                                <button type="button" wire:click="closePopup"
                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                                    Cancel
                                </button>
                                <button type="submit" wire:target="updateBusiness" wire:loading.attr="disabled"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                                    <svg wire:loading wire:target="updateBusiness" class="w-4 h-4 animate-spin text-white"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                        </circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                    </svg>
                                    <span>Update</span>
                                </button>
                            </div>
                        </form>

                    @elseif ($mode === 'delete')
                        <div class="space-y-4">
                            <div class="text-red-600 font-semibold text-base">
                                ⚠️ Confirm Deletion
                            </div>
                            <p class="text-gray-700">
                                Are you sure you want to delete the business entry for
                                <strong>{{ $business->employee->user->name ?? 'N/A' }}</strong>?
                            </p>

                            <div class="flex justify-end gap-3">
                                <button wire:click="closePopup"
                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                                    Cancel
                                </button>
                                <button wire:click="deleteBusiness" wire:target="deleteBusiness" wire:loading.attr="disabled"
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2">
                                    <svg wire:loading wire:target="deleteBusiness" class="w-4 h-4 animate-spin text-white"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                        </circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                    </svg>
                                    <span>Delete</span>
                                </button>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="text-center text-gray-500 text-sm">Loading or invalid business ID.</div>
                @endif
            </div>
        </div>
    @endif

</div>