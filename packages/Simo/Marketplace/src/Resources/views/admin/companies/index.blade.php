<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.companies.title')
    </x-slot>

    <div class="grid gap-1.5">
        <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
            @lang('simo-marketplace::app.companies.title')
        </p>

        <p class="!leading-normal text-gray-600 dark:text-gray-300">
            @lang('simo-marketplace::app.companies.subtitle')
        </p>
    </div>

    <!-- Configured delivery providers -->
    <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        @if (empty($providers))
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.companies.no-providers')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.provider')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.status')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.credentials')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.parcels')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($providers as $provider)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4">
                                    <span class="font-semibold text-gray-800 dark:text-white">{{ $provider['label'] }}</span>

                                    @if ($provider['isDefault'])
                                        <span class="ml-2 whitespace-nowrap rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                            @lang('simo-marketplace::app.companies.default-provider')
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    @if ($provider['enabled'])
                                        <span class="whitespace-nowrap rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-200">
                                            @lang('simo-marketplace::app.companies.enabled')
                                        </span>
                                    @else
                                        <span class="whitespace-nowrap rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-800 dark:text-gray-200">
                                            @lang('simo-marketplace::app.companies.disabled')
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    @if ($provider['hasCredentials'])
                                        <span class="whitespace-nowrap rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-200">
                                            @lang('simo-marketplace::app.companies.credentials-set')
                                        </span>
                                    @else
                                        <span class="whitespace-nowrap rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                            @lang('simo-marketplace::app.companies.credentials-missing')
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4 tabular-nums text-gray-800 dark:text-white">{{ $provider['parcelsCount'] }}</td>

                                <td class="p-4">
                                    @if ($provider['isDefault'])
                                        <form method="POST" action="{{ route('admin.delivery-providers.test-connection') }}">
                                            @csrf

                                            <button type="submit" class="secondary-button whitespace-nowrap">
                                                @lang('simo-marketplace::app.companies.test-connection')
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            @lang('simo-marketplace::app.companies.test-default-only')
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Recent parcels -->
    <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
            @lang('simo-marketplace::app.companies.recent-parcels-title')
        </p>

        @if ($recentParcels->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.companies.recent-parcels-empty')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.parcel-code')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.provider')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.order')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.last-status')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.companies.sent-at')</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($recentParcels as $parcel)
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
