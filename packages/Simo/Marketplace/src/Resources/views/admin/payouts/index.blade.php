<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.payouts.title')
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid gap-1.5">
            <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.payouts.title')
            </p>

            <p class="!leading-normal text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.payouts.subtitle')
            </p>
        </div>

        <a href="{{ route('admin.simo.payouts.export') }}" class="secondary-button whitespace-nowrap">
            @lang('simo-marketplace::app.payouts.export')
        </a>
    </div>

    <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-800 dark:border-amber-900 dark:bg-amber-900/30 dark:text-amber-200">
        @lang('simo-marketplace::app.payouts.cash-note', [
            'method' => __('simo-marketplace::app.payouts.method-'.str_replace('_', '-', $configuredMethod)),
            'timing' => __('simo-marketplace::app.payouts.timing-'.str_replace('_', '-', $configuredTiming)),
        ])
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-base font-semibold text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.payouts.new-request')
            </p>

            <form method="POST" action="{{ route('admin.simo.payouts.store') }}" class="mt-3 grid gap-3">
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="seller_id">@lang('simo-marketplace::app.payouts.seller')</label>
                    <select id="seller_id" name="seller_id" required class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="">@lang('simo-marketplace::app.payouts.select-seller')</option>

                        @foreach ($approvedSellers as $seller)
                            <option value="{{ $seller->id }}">{{ $seller->shop_name }} ({{ $seller->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="amount">@lang('simo-marketplace::app.payouts.amount')</label>
                    <input id="amount" name="amount" type="number" min="0.01" step="0.01" required value="{{ old('amount') }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="note">@lang('simo-marketplace::app.payouts.note')</label>
                    <input id="note" name="note" type="text" value="{{ old('note') }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <div>
                    <button type="submit" class="primary-button">@lang('simo-marketplace::app.payouts.save')</button>
                </div>
            </form>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 lg:col-span-2">
            <form method="GET" action="{{ route('admin.simo.payouts.index') }}" class="flex flex-wrap items-end gap-2 border-b border-gray-200 p-4 dark:border-gray-800">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="status">@lang('simo-marketplace::app.payouts.status')</label>
                    <select id="status" name="status" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="">@lang('simo-marketplace::app.payouts.all-statuses')</option>
                        <option value="requested" @selected($status === 'requested')>@lang('simo-marketplace::app.payouts.status-requested')</option>
                        <option value="approved" @selected($status === 'approved')>@lang('simo-marketplace::app.payouts.status-approved')</option>
                        <option value="paid" @selected($status === 'paid')>@lang('simo-marketplace::app.payouts.status-paid')</option>
                        <option value="rejected" @selected($status === 'rejected')>@lang('simo-marketplace::app.payouts.status-rejected')</option>
                    </select>
                </div>

                <button type="submit" class="secondary-button">@lang('simo-marketplace::app.sellers.filter')</button>
            </form>

            @if ($payouts->isEmpty())
                <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-marketplace::app.payouts.no-payouts')
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-start text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.payouts.seller')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.payouts.amount')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.payouts.method')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.payouts.status')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.payouts.paid-at')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.payouts.actions')</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($payouts as $payout)
                                <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                    <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $payout->seller?->shop_name ?? $payout->seller?->name ?? '—' }}</td>
                                    <td class="p-4 tabular-nums text-gray-800 dark:text-white">{{ $payout->amount }} DH</td>
                                    <td class="p-4 text-gray-800 dark:text-white">@lang('simo-marketplace::app.payouts.method-'.str_replace('_', '-', $payout->method))</td>
                                    <td class="p-4">
                                        <span class="whitespace-nowrap rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-800 dark:text-gray-200">@lang('simo-marketplace::app.payouts.status-'.$payout->status)</span>
                                    </td>
                                    <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $payout->paid_at ?? '—' }}</td>
                                    <td class="whitespace-nowrap p-4">
                                        <div class="flex flex-wrap gap-2">
                                            @if ($payout->status === 'requested')
                                                <form method="POST" action="{{ route('admin.simo.payouts.approve', $payout) }}">
                                                    @csrf
                                                    <button type="submit" class="primary-button">@lang('simo-marketplace::app.payouts.approve')</button>
                                                </form>
                                            @endif

                                            @if ($payout->status === 'approved')
                                                <form method="POST" action="{{ route('admin.simo.payouts.pay', $payout) }}">
                                                    @csrf
                                                    <button type="submit" class="primary-button">@lang('simo-marketplace::app.payouts.pay')</button>
                                                </form>
                                            @endif

                                            @if ($payout->status !== 'paid' && $payout->status !== 'rejected')
                                                <form method="POST" action="{{ route('admin.simo.payouts.reject', $payout) }}">
                                                    @csrf
                                                    <button type="submit" class="secondary-button">@lang('simo-marketplace::app.payouts.reject')</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $payouts->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin::layouts>
