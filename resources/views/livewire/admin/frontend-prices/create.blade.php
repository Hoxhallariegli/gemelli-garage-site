<div class="space-y-10">
    <div class="flex items-center justify-between gap-4 px-1">
        <div>
            <x-h1>{{ __('frontend-prices.Add FrontendPrice') }}</x-h1>
            <x-short-description class="dark:text-gray-400">{{ __('frontend-prices.New record') }}</x-short-description>
        </div>
        <x-back-btn route="admin.frontend-prices.index" />
    </div>

    @include('errors.errors')

    <div class="bg-white dark:bg-gray-800 p-8 sm:p-12 rounded-[2.5rem] shadow-sm border border-gray-50 dark:border-gray-700">
        <form wire:submit.prevent="store" class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                <div class="space-y-6">
                    <x-form.input name="name" type="text" wire:model="name" :label="__('frontend-prices.Name')" :placeholder="__('frontend-prices.Name Placeholder')" class="dark:bg-gray-900" />

                    <div class="grid grid-cols-2 gap-4">
                        <x-form.input name="min_price" type="number" step="1" wire:model="min_price" :label="__('frontend-prices.Min Price')" placeholder="1000" class="dark:bg-gray-900" />
                        <x-form.input name="max_price" type="number" step="1" wire:model="max_price" :label="__('frontend-prices.Max Price')" placeholder="1300" class="dark:bg-gray-900" />
                    </div>
                </div>

                <div class="space-y-6">
                    <x-form.textarea name="notes" wire:model="notes" :label="__('frontend-prices.Notes')" :placeholder="__('frontend-prices.Notes Placeholder')" class="dark:bg-gray-900" rows="4" />
                    <div class="pt-2">
                        <x-form.checkbox name="active" wire:model="active" :label="__('frontend-prices.Active')" />
                    </div>
                </div>

                {{-- Visual Car BodyTypes Selection Grid with Photos --}}
                <div class="space-y-3 pt-6 border-t border-gray-100 dark:border-gray-700 md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-700 dark:text-gray-300">{{ __('frontend-prices.Select Categories') }}</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 max-h-96 overflow-y-auto p-4 rounded-3xl bg-gray-50/50 dark:bg-gray-900/50 border border-gray-100 dark:border-gray-700 custom-scrollbar">
                        @foreach($allBodyTypes as $bt)
                            @php
                                $isSelected = in_array($bt->id, $body_type_ids ?? []);
                            @endphp
                            <label wire:key="bt-check-{{ $bt->id }}" class="flex items-center gap-3 p-3 rounded-2xl border transition-all cursor-pointer {{ $isSelected ? 'bg-blue-50/80 dark:bg-blue-900/30 border-blue-500 text-blue-600 dark:text-blue-400 shadow-sm' : 'bg-white dark:bg-gray-800 border-gray-100 dark:border-gray-700/80 text-gray-700 dark:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600' }}">
                                <input type="checkbox" wire:model.live="body_type_ids" value="{{ $bt->id }}" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 size-4 shrink-0">
                                <img src="{{ $bt->resolved_image }}" alt="{{ $bt->name }}" class="w-12 h-9 object-contain shrink-0 mix-blend-multiply dark:mix-blend-normal">
                                <div class="flex flex-col min-w-0">
                                    <span class="text-xs font-bold truncate">{{ $bt->name }}</span>
                                    <span class="text-[9px] font-medium text-gray-400 dark:text-gray-500 italic">{{ $bt->wrap_meters }}m wrap</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-10 flex justify-end">
                <x-button type="submit" variant="blue" class="w-full sm:w-auto !px-12 !py-4 !rounded-2xl">{{ __('frontend-prices.Save') }}</x-button>
            </div>
        </form>
    </div>
</div>
