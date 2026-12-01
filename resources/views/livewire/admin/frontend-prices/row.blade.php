<tr class="hover:bg-gray-50/50 dark:hover:bg-gray-900/50 transition-none border-b border-gray-50 dark:border-gray-700/50 last:border-none">
    <td class="px-6 py-5 font-bold text-blue-600 dark:text-blue-400">{{ $item->id }}</td>
    <td class="px-6 py-5 font-bold text-gray-900 dark:text-white">{{ $item->name }}</td>
    <td class="px-6 py-5 text-emerald-600 dark:text-emerald-400 font-black">€{{ number_format($item->min_price, 0) }} - €{{ number_format($item->max_price, 0) }}</td>
    <td class="px-6 py-5">
        <div class="flex flex-wrap gap-1 max-w-xs">
            @forelse($item->body_types_list as $btName)
                <span class="px-2 py-0.5 rounded bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[9px] font-bold uppercase">{{ $btName }}</span>
            @empty
                <span class="text-xs text-gray-400 italic">{{ __('frontend-prices.All Categories') }}</span>
            @endforelse
        </div>
    </td>
    <td class="px-6 py-5 text-xs text-gray-600 dark:text-gray-300 max-w-xs">
        <p class="truncate max-w-xs" title="{{ $item->notes }}">{{ $item->notes ?: '-' }}</p>
    </td>
    <td class="px-6 py-5 text-center whitespace-nowrap">
        <x-badge :variant="$item->active ? 'success' : 'danger'">
            {{ $item->active ? __('frontend-prices.Active Status') : __('frontend-prices.Inactive Status') }}
        </x-badge>
    </td>
    <td class="px-6 py-5 text-right whitespace-nowrap !transition-none">
        <div class="flex justify-end items-center gap-3 !transition-none">
            @can('edit_frontend_prices')
                <x-a href="{{ route('admin.frontend-prices.edit', $item) }}" class="!rounded-xl !bg-blue-50 dark:!bg-blue-900/30 !text-blue-600 dark:!text-blue-400 !px-4 !py-1.5 !text-[10px] !font-black !uppercase !border-none">Edit</x-a>
            @endcan
            @can('delete_frontend_prices')
                <div x-data="{ confirmation: '' }" x-cloak class="inline-block">
                    <x-modal>
                        <x-slot name="trigger"><button @click="on = true" class="text-[10px] font-black uppercase text-red-400 hover:text-red-600 dark:hover:text-red-300">Delete</button></x-slot>
                        <x-slot name="modalTitle"><div class="text-left dark:text-white">Delete {{ $item->name }}?</div></x-slot>
                        <x-slot name="content"><div class="text-left space-y-2"><p class="text-sm text-gray-500 dark:text-gray-400">This action cannot be undone.</p><input x-model="confirmation" placeholder="Type {{ $item->name }} to confirm" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-red-500 outline-none"></div></x-slot>
                        <x-slot name="footer"><x-button variant="gray" @click="on = false">Cancel</x-button><x-button variant="red" x-bind:disabled="confirmation !== '{{ $item->name }}'" wire:click="$parent.deleteFrontendPrice('{{ $item->id }}')" @click="on = false">Delete</x-button></x-slot>
                    </x-modal>
                </div>
            @endcan
        </div>
    </td>
</tr>
