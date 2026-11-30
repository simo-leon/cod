<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.pos.title')
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid gap-1.5">
            <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.pos.title')
            </p>

            <p class="!leading-normal text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.pos.subtitle')
            </p>
        </div>
    </div>

    @if ($lastSale)
        <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-base font-semibold text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.pos.receipt') #{{ $lastSale->id }}
            </p>

            <div class="mt-3 grid gap-1 text-sm text-gray-600 dark:text-gray-300">
                <p>{{ $lastSale->product_name }} ({{ $lastSale->sku }}) × {{ $lastSale->qty }}</p>
                <p>@lang('simo-marketplace::app.pos.price'): {{ $lastSale->price }} DH</p>
                <p>@lang('simo-marketplace::app.pos.discount'): {{ $lastSale->discount }} DH</p>
                <p>@lang('simo-marketplace::app.pos.payment-method'): @lang('simo-marketplace::app.pos.cash')</p>
                <p class="font-semibold text-gray-800 dark:text-white">@lang('simo-marketplace::app.pos.total'): {{ $lastSale->total }} DH</p>
            </div>
        </div>
    @endif

    <div class="mt-8 grid gap-4 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
                @lang('simo-marketplace::app.pos.registers')
            </p>

            @if ($registers->isEmpty())
                <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-marketplace::app.pos.no-registers')
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[480px] text-start text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.name')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.status')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.opened-at')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($registers as $register)
                                <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                    <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $register->name }}</td>
                                    <td class="p-4">
                                        @if ($register->status === 'open')
                                            <span class="whitespace-nowrap rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-200">@lang('simo-marketplace::app.pos.open')</span>
                                        @else
                                            <span class="whitespace-nowrap rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-800 dark:text-gray-200">@lang('simo-marketplace::app.pos.closed')</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $register->opened_at }}</td>
                                    <td class="whitespace-nowrap p-4 text-end">
                                        @if ($register->status === 'open')
                                            <form method="POST" action="{{ route('admin.simo.pos.registers.close', $register) }}">
                                                @csrf
                                                <button type="submit" class="secondary-button">@lang('simo-marketplace::app.pos.close')</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.simo.pos.registers.store') }}" class="flex flex-wrap items-end gap-2 border-t border-gray-200 p-4 dark:border-gray-800">
                @csrf

                <div class="min-w-[200px] flex-1">
                    <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="register-name">@lang('simo-marketplace::app.pos.open-register')</label>
                    <input id="register-name" name="name" type="text" required value="{{ old('name') }}" placeholder="@lang('simo-marketplace::app.pos.name')" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <button type="submit" class="primary-button">@lang('simo-marketplace::app.pos.open-register')</button>
            </form>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
                @lang('simo-marketplace::app.pos.record-sale')
            </p>

            @if (! $openRegister)
                <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-marketplace::app.pos.no-open-register')
                </p>
            @else
                <form method="GET" action="{{ route('admin.simo.pos.index') }}" class="flex flex-wrap items-end gap-2 border-b border-gray-200 p-4 dark:border-gray-800">
                    <div class="min-w-[200px] flex-1">
                        <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="q">@lang('simo-marketplace::app.pos.search-products')</label>
                        <input id="q" name="q" type="text" value="{{ $search }}" placeholder="@lang('simo-marketplace::app.pos.search-placeholder')" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    </div>

                    <button type="submit" class="secondary-button">@lang('simo-marketplace::app.pos.search')</button>
                </form>

                <form method="POST" action="{{ route('admin.simo.pos.sales.store') }}" class="grid gap-3 p-4">
                    @csrf

                    <input type="hidden" name="register_id" value="{{ $openRegister->id }}">

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="product_id">@lang('simo-marketplace::app.pos.product')</label>
                        <select id="product_id" name="product_id" required class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="">@lang('simo-marketplace::app.pos.select-product')</option>

                            @if ($selectedProduct && ! $products->contains('id', $selectedProduct->id))
                                <option value="{{ $selectedProduct->id }}" selected>{{ $selectedProduct->name }} ({{ $selectedProduct->sku }}) — {{ $selectedProduct->price }} DH</option>
                            @endif

                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected($selectedProduct && $selectedProduct->id == $product->id)>{{ $product->name }} ({{ $product->sku }}) — {{ $product->price }} DH</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="qty">@lang('simo-marketplace::app.pos.qty')</label>
                            <input id="qty" name="qty" type="number" min="1" step="1" required value="{{ old('qty', 1) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="price">@lang('simo-marketplace::app.pos.price')</label>
                            <input id="price" name="price" type="number" min="0" step="0.01" required value="{{ old('price', $selectedProduct->price ?? '') }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-semibold text-gray-800 dark:text-white" for="discount">@lang('simo-marketplace::app.pos.discount')</label>
                            <input id="discount" name="discount" type="number" min="0" step="0.01" value="{{ old('discount', 0) }}" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        @lang('simo-marketplace::app.pos.discount-limit', ['limit' => $discountLimit])
                    </p>

                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        @lang('simo-marketplace::app.pos.payment-method'): @lang('simo-marketplace::app.pos.cash')
                    </p>

                    <div>
                        <button type="submit" class="primary-button">@lang('simo-marketplace::app.pos.record-sale')</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    @if ($openRegister)
        <div class="mt-8 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <p class="border-b border-gray-200 p-4 text-base font-semibold text-gray-800 dark:border-gray-800 dark:text-white">
                @lang('simo-marketplace::app.pos.sales') — {{ $openRegister->name }}
            </p>

            @if ($sales->isEmpty())
                <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                    @lang('simo-marketplace::app.pos.no-sales')
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-start text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.product')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.sku')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.qty')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.price')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.discount')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.total')</th>
                                <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.pos.sold-at')</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($sales as $sale)
                                <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                    <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $sale->product_name }}</td>
                                    <td class="p-4 text-gray-800 dark:text-white">{{ $sale->sku }}</td>
                                    <td class="p-4 tabular-nums text-gray-800 dark:text-white">{{ $sale->qty }}</td>
                                    <td class="p-4 tabular-nums text-gray-800 dark:text-white">{{ $sale->price }} DH</td>
                                    <td class="p-4 tabular-nums text-gray-800 dark:text-white">{{ $sale->discount }} DH</td>
                                    <td class="p-4 font-semibold tabular-nums text-gray-800 dark:text-white">{{ $sale->total }} DH</td>
                                    <td class="whitespace-nowrap p-4 text-gray-800 dark:text-white">{{ $sale->sold_at }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
</x-admin::layouts>
