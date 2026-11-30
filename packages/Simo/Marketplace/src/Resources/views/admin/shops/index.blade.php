<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.shops.title')
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid gap-1.5">
            <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.shops.title')
            </p>

            <p class="!leading-normal text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.shops.subtitle')
            </p>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        @if ($shops->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.shops.no-shops')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.shops.shop-name')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.shops.seller')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.shops.phone')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.shops.trusted')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.shops.created-at')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($shops as $shop)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $shop->shop_name }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $shop->name }}</td>
                                <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $shop->phone ?? '—' }}</td>
                                <td class="p-4">
                                    @if ($shop->trusted)
                                        <span class="whitespace-nowrap rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-200">@lang('simo-marketplace::app.shops.yes')</span>
                                    @else
                                        <span class="whitespace-nowrap rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-800 dark:text-gray-200">@lang('simo-marketplace::app.shops.no')</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $shop->created_at }}</td>
                                <td class="whitespace-nowrap p-4 text-end">
                                    <a href="{{ route('admin.simo.sellers.edit', $shop) }}" class="font-semibold text-blue-600 hover:underline dark:text-blue-400">
                                        @lang('simo-marketplace::app.shops.edit-seller')
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $shops->links() }}
            </div>
        @endif
    </div>
</x-admin::layouts>
