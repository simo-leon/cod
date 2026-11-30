<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.sellers.edit')
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid gap-1.5">
            <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.sellers.edit') — {{ $seller->shop_name }}
            </p>
        </div>

        <a href="{{ route('admin.simo.sellers.index') }}" class="secondary-button whitespace-nowrap">
            @lang('simo-marketplace::app.sellers.back')
        </a>
    </div>

    <div class="mt-6 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ route('admin.simo.sellers.update', $seller) }}" class="grid gap-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="name">@lang('simo-marketplace::app.sellers.name')</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $seller->name) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="shop_name">@lang('simo-marketplace::app.sellers.shop-name')</label>
                <input id="shop_name" name="shop_name" type="text" required value="{{ old('shop_name', $seller->shop_name) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="slug">@lang('simo-marketplace::app.sellers.slug')</label>
                <input id="slug" name="slug" type="text" required value="{{ old('slug', $seller->slug) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="phone">@lang('simo-marketplace::app.sellers.phone')</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $seller->phone) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="email">@lang('simo-marketplace::app.sellers.email')</label>
                <input id="email" name="email" type="email" value="{{ old('email', $seller->email) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="commission_rate">@lang('simo-marketplace::app.sellers.commission-rate')</label>
                <input id="commission_rate" name="commission_rate" type="number" min="0" max="100" step="0.01" value="{{ old('commission_rate', $seller->commission_rate) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">@lang('simo-marketplace::app.sellers.commission-default', ['rate' => $defaultCommission])</p>
            </div>

            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-white" for="trusted">
                    <input id="trusted" name="trusted" type="checkbox" value="1" @checked(old('trusted', $seller->trusted))>
                    @lang('simo-marketplace::app.sellers.trusted')
                </label>
            </div>

            <div>
                <button type="submit" class="primary-button">@lang('simo-marketplace::app.sellers.save')</button>
            </div>
        </form>
    </div>
</x-admin::layouts>
