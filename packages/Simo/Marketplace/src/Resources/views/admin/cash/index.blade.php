<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.cash.title')
    </x-slot>

    <div class="grid gap-1.5">
        <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
            @lang('simo-marketplace::app.cash.title')
        </p>

        <p class="!leading-normal text-gray-600 dark:text-gray-300">
            @lang('simo-marketplace::app.cash.subtitle')
        </p>
    </div>

    <!-- Totals from the real tables -->
    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="min-w-0 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="truncate text-sm text-gray-600 dark:text-gray-300">@lang('simo-marketplace::app.cash.expected-title')</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-gray-800 dark:text-white">{{ core()->formatPrice($cashExpected) }}</p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-marketplace::app.cash.expected-info')</p>
        </div>

        <div class="min-w-0 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="truncate text-sm text-gray-600 dark:text-gray-300">@lang('simo-marketplace::app.cash.paid-out-title')</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-gray-800 dark:text-white">{{ core()->formatPrice($soukPaidOut) }}</p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-marketplace::app.cash.paid-out-info')</p>
        </div>

        <div class="min-w-0 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="truncate text-sm text-gray-600 dark:text-gray-300">@lang('simo-marketplace::app.cash.accepted-title')</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-gray-800 dark:text-white">{{ core()->formatPrice($acceptedHandoversTotal) }}</p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">@lang('simo-marketplace::app.cash.accepted-info')</p>
        </div>
    </div>

    <!-- Payout method (Simo's decision: cash at settlement) -->
    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <p class="text-base font-semibold text-gray-800 dark:text-white">
            @lang('simo-marketplace::app.cash.payout-method-title'): {{ $payoutMethod === 'bank_transfer' ? __('simo-marketplace::app.cash.payout-method-bank-transfer') : __('simo-marketplace::app.cash.payout-method-cash') }}
        </p>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            @lang('simo-marketplace::app.cash.payout-method-note')
        </p>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            @if ($approvalRequired)
                @lang('simo-marketplace::app.cash.approval-required-note')
            @else
                @lang('simo-marketplace::app.cash.auto-accepted-note')
            @endif
        </p>
    </div>

    <!-- New handover form -->
    <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
            @lang('simo-marketplace::app.cash.new-handover-title')
        </p>

        <form method="POST" action="{{ route('admin.simo.cash.handovers.store') }}" class="grid gap-4 p-4">
            @csrf

            <div class="grid gap-1.5">
                <label for="amount" class="text-sm font-semibold text-gray-800 dark:text-white">
                    @lang('simo-marketplace::app.cash.amount')
                </label>

                <input
                    type="number"
                    id="amount"
                    name="amount"
                    step="0.01"
                    min="0.01"
                    required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                >
            </div>

            <div class="grid gap-1.5">
                <label for="note" class="text-sm font-semibold text-gray-800 dark:text-white">
                    @lang('simo-marketplace::app.cash.note')
                </label>

                <textarea
                    id="note"
                    name="note"
                    rows="2"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                ></textarea>
            </div>

            <div>
                <button type="submit" class="primary-button">
                    @lang('simo-marketplace::app.cash.submit')
                </button>
            </div>
        </form>
    </div>

    <!-- Handovers list -->
    <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
            @lang('simo-marketplace::app.cash.handovers-title')
        </p>

        @if ($handovers->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.cash.handovers-empty')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.cash.handed-by')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.cash.amount')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.cash.status')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.cash.note')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.cash.reviewed-by')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.cash.created-at')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($handovers as $handover)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4 text-gray-800 dark:text-white">{{ $handover->admin?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap p-4 font-semibold tabular-nums text-gray-800 dark:text-white">{{ core()->formatPrice($handover->amount) }}</td>

                                <td class="p-4">
                                    @if ($handover->status === 'accepted')
                                        <span class="whitespace-nowrap rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-200">
                                            @lang('simo-marketplace::app.cash.status-accepted')
                                        </span>
                                    @elseif ($handover->status === 'rejected')
                                        <span class="whitespace-nowrap rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800 dark:bg-red-900 dark:text-red-200">
                                            @lang('simo-marketplace::app.cash.status-rejected')
                                        </span>
                                    @else
                                        <span class="whitespace-nowrap rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                            @lang('simo-marketplace::app.cash.status-requested')
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4 text-gray-800 dark:text-white">{{ $handover->note ?? '—' }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $handover->reviewed_by ? ($reviewers[$handover->reviewed_by] ?? $handover->reviewed_by) : '—' }}</td>
                                <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $handover->created_at?->format('Y-m-d H:i') ?? '—' }}</td>

                                <td class="p-4">
                                    @if ($handover->status === 'requested')
                                        <div class="flex gap-2">
                                            <form method="POST" action="{{ route('admin.simo.cash.handovers.accept', ['handover' => $handover->id]) }}">
                                                @csrf

                                                <button type="submit" class="primary-button whitespace-nowrap">
                                                    @lang('simo-marketplace::app.cash.accept')
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.simo.cash.handovers.reject', ['handover' => $handover->id]) }}">
                                                @csrf

                                                <button type="submit" class="secondary-button whitespace-nowrap">
                                                    @lang('simo-marketplace::app.cash.reject')
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin::layouts>
