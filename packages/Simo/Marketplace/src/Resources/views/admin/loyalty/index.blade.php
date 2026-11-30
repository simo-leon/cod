<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.loyalty.title')
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid gap-1.5">
            <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.loyalty.title')
            </p>

            <p class="!leading-normal text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.loyalty.subtitle')
            </p>

            <p class="text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.loyalty.rates', ['earn' => $earnRateDh, 'redeem' => $redeemPoints, 'value' => $redeemValueDh])
            </p>
        </div>
    </div>

    <div class="mt-8 grid gap-4 lg:grid-cols-3">
        <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 lg:col-span-2">
            <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
                @lang('simo-marketplace::app.loyalty.customers')
            </p>

            @if ($customers->isEmpty())
                <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-marketplace::app.loyalty.no-customers')
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-start text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.customer')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.email')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.total-points')</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($customers as $customer)
                                <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                    <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $customer->first_name }} {{ $customer->last_name }}</td>
                                    <td class="p-4 text-gray-800 dark:text-white">{{ $customer->email }}</td>
                                    <td class="p-4 font-semibold tabular-nums text-gray-800 dark:text-white">{{ $customer->points_total }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-base font-semibold text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.loyalty.adjust')
            </p>

            <form method="GET" action="{{ route('admin.simo.loyalty.index') }}" class="mt-3 flex flex-wrap items-end gap-2">
                <div class="min-w-[160px] flex-1">
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="q">@lang('simo-marketplace::app.loyalty.search-customers')</label>
                    <input id="q" name="q" type="text" value="{{ $search }}" placeholder="@lang('simo-marketplace::app.loyalty.search-placeholder')" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <button type="submit" class="secondary-button">@lang('simo-marketplace::app.loyalty.search')</button>
            </form>

            <form method="POST" action="{{ route('admin.simo.loyalty.adjust') }}" class="mt-3 grid gap-3">
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="customer_id">@lang('simo-marketplace::app.loyalty.customer')</label>
                    <select id="customer_id" name="customer_id" required class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="">@lang('simo-marketplace::app.loyalty.select-customer')</option>

                        @foreach ($matchingCustomers as $matchingCustomer)
                            <option value="{{ $matchingCustomer->id }}">{{ $matchingCustomer->first_name }} {{ $matchingCustomer->last_name }} ({{ $matchingCustomer->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="points">@lang('simo-marketplace::app.loyalty.adjust-points')</label>
                    <input id="points" name="points" type="number" step="1" required value="{{ old('points') }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="note">@lang('simo-marketplace::app.loyalty.note')</label>
                    <input id="note" name="note" type="text" value="{{ old('note') }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <div>
                    <button type="submit" class="primary-button">@lang('simo-marketplace::app.loyalty.save')</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
            @lang('simo-marketplace::app.loyalty.ledger')
        </p>

        @if ($ledger->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.loyalty.no-entries')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.customer')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.points')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.source')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.note')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.loyalty.date')</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($ledger as $entry)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $entry->customer ? $entry->customer->first_name.' '.$entry->customer->last_name : '—' }}</td>
                                <td class="p-4 font-semibold tabular-nums text-gray-800 dark:text-white">{{ $entry->points > 0 ? '+' : '' }}{{ $entry->points }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">@lang('simo-marketplace::app.loyalty.source-'.$entry->source)</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $entry->note ?? '—' }}</td>
                                <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $entry->created_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin::layouts>
