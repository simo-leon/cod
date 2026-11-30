<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.sellers.title')
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid gap-1.5">
            <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.sellers.title')
            </p>

            <p class="!leading-normal text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.sellers.subtitle')
            </p>
        </div>

        <a href="{{ route('admin.simo.sellers.create') }}" class="primary-button whitespace-nowrap">
            @lang('simo-marketplace::app.sellers.create')
        </a>
    </div>

    <form method="GET" action="{{ route('admin.simo.sellers.index') }}" class="mt-6 flex flex-wrap items-end gap-2">
        <div>
            <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="status">@lang('simo-marketplace::app.sellers.status')</label>
            <select id="status" name="status" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <option value="">@lang('simo-marketplace::app.sellers.all-statuses')</option>
                <option value="pending" @selected($status === 'pending')>@lang('simo-marketplace::app.sellers.status-pending')</option>
                <option value="approved" @selected($status === 'approved')>@lang('simo-marketplace::app.sellers.status-approved')</option>
                <option value="rejected" @selected($status === 'rejected')>@lang('simo-marketplace::app.sellers.status-rejected')</option>
            </select>
        </div>

        <button type="submit" class="secondary-button">@lang('simo-marketplace::app.sellers.filter')</button>
    </form>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        @if ($sellers->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.sellers.no-sellers')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.name')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.shop-name')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.phone')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.email')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.commission-rate')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.status')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.trusted')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sellers.actions')</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($sellers as $seller)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $seller->name }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $seller->shop_name }}</td>
                                <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $seller->phone ?? '—' }}</td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $seller->email ?? '—' }}</td>
                                <td class="whitespace-nowrap p-4 tabular-nums text-gray-800 dark:text-white">{{ $seller->commission_rate ?? $defaultCommission }}%</td>
                                <td class="p-4">
                                    <span class="whitespace-nowrap rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-800 dark:text-gray-200">@lang('simo-marketplace::app.sellers.status-'.$seller->status)</span>
                                </td>
                                <td class="p-4 text-gray-800 dark:text-white">{{ $seller->trusted ? __('simo-marketplace::app.shops.yes') : __('simo-marketplace::app.shops.no') }}</td>
                                <td class="whitespace-nowrap p-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.simo.sellers.edit', $seller) }}" class="secondary-button">@lang('simo-marketplace::app.sellers.edit')</a>

                                        @if ($seller->status !== 'approved')
                                            <form method="POST" action="{{ route('admin.simo.sellers.approve', $seller) }}">
                                                @csrf
                                                <button type="submit" class="primary-button">@lang('simo-marketplace::app.sellers.approve')</button>
                                            </form>
                                        @endif

                                        @if ($seller->status !== 'rejected')
                                            <form method="POST" action="{{ route('admin.simo.sellers.reject', $seller) }}">
                                                @csrf
                                                <button type="submit" class="secondary-button">@lang('simo-marketplace::app.sellers.reject')</button>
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
                {{ $sellers->links() }}
            </div>
        @endif
    </div>
</x-admin::layouts>
