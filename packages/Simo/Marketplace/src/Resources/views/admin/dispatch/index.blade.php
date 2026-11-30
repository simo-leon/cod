<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.dispatch.title')
    </x-slot>

    <div class="grid gap-1.5">
        <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
            @lang('simo-marketplace::app.dispatch.title')
        </p>

        <p class="!leading-normal text-gray-600 dark:text-gray-300">
            @lang('simo-marketplace::app.dispatch.subtitle')
        </p>
    </div>

    @if ($canViewSouk && $pendingSoukTasks > 0)
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900 dark:bg-amber-900/30">
            <div>
                <p class="text-base font-semibold text-amber-800 dark:text-amber-200">
                    @lang('simo-marketplace::app.dispatch.souk-title')
                </p>

                <p class="mt-1 text-sm text-amber-700 dark:text-amber-300">
                    @lang('simo-marketplace::app.dispatch.souk-text', ['count' => $pendingSoukTasks])
                </p>
            </div>

            <a href="{{ route('admin.cod.souk.index') }}" class="primary-button whitespace-nowrap">
                @lang('simo-marketplace::app.dispatch.view-souk-board')
            </a>
        </div>
    @endif

    <!-- Confirmed orders ready to ship -->
    <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
            @lang('simo-marketplace::app.dispatch.ready-title')
        </p>

        @if ($readyOrders->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.dispatch.ready-empty')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.order')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.customer')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.phone')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.city')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.total')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($readyOrders as $readyOrder)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4">
                                    <a
                                        href="{{ route('admin.cod.orders.show', $readyOrder) }}"
                                        class="font-semibold text-blue-600 hover:underline dark:text-blue-400"
                                    >
                                        #{{ $readyOrder->external_id ?? $readyOrder->id }}
                                    </a>
                                </td>

                                <td class="p-4 text-gray-800 dark:text-white">{{ $readyOrder->customer_name }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $readyOrder->customer_phone }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $readyOrder->city }}</td>
                                <td class="whitespace-nowrap p-4 tabular-nums text-gray-800 dark:text-white">{{ core()->formatPrice($readyOrder->grand_total) }}</td>

                                <td class="p-4">
                                    <form method="POST" action="{{ route('admin.sales.orders.send-to-delivery', ['id' => $readyOrder->order_id]) }}">
                                        @csrf

                                        <button type="submit" class="primary-button whitespace-nowrap">
                                            @lang('simo-marketplace::app.dispatch.send-to-delivery')
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Parcels in transit -->
    <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
            @lang('simo-marketplace::app.dispatch.parcels-title')
        </p>

        @if ($parcels->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.dispatch.parcels-empty')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.parcel-code')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.provider')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.order')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.last-status')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.dispatch.sent-at')</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($parcels as $parcel)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $parcel->parcel_code ?? '—' }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $parcel->provider }}</td>

                                <td class="p-4">
                                    @if ($parcel->order)
                                        <a
                                            href="{{ route('admin.sales.orders.view', ['id' => $parcel->order->id]) }}"
                                            class="font-semibold text-blue-600 hover:underline dark:text-blue-400"
                                        >
                                            #{{ $parcel->order->increment_id }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="p-4 text-gray-800 dark:text-white">{{ $parcel->last_status ?? $parcel->status }}</td>
                                <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $parcel->sent_at?->format('Y-m-d H:i') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin::layouts>
