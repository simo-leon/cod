<?php

namespace Webkul\Product\Helpers;

use Illuminate\Support\Collection;

class Toolbar
{
    /**
     * Returns available sort orders.
     */
    public function getAvailableOrders(): Collection
    {
        return collect([
            [
                'title' => trans('product::app.sort-by.options.from-a-z'),
                'value' => 'name-asc',
                'sort' => 'name',
                'order' => 'asc',
                'position' => 1,
            ],
            [
                'title' => trans('product::app.sort-by.options.from-z-a'),
                'value' => 'name-desc',
                'sort' => 'name',
                'order' => 'desc',
                'position' => 2,
            ],
            [
                'title' => trans('product::app.sort-by.options.latest-first'),
                'value' => 'created_at-desc',
                'sort' => 'created_at',
                'order' => 'desc',
                'position' => 3,
            ],
            [
                'title' => trans('product::app.sort-by.options.oldest-first'),
                'value' => 'created_at-asc',
                'sort' => 'created_at',
                'order' => 'asc',
                'position' => 4,
            ],
            [
                'title' => trans('product::app.sort-by.options.cheapest-first'),
                'value' => 'price-asc',
                'sort' => 'price',
                'order' => 'asc',
                'position' => 5,
            ],
            [
                'title' => trans('product::app.sort-by.options.expensive-first'),
                'value' => 'price-desc',
                'sort' => 'price',
                'order' => 'desc',
                'position' => 6,
            ],
            [
                'title' => trans('product::app.sort-by.options.random'),
                'value' => 'random-rand',
                'sort' => 'random',
                'order' => 'rand',
                'position' => 7,
            ],
        ]);
    }

    /**
     * Get default order. This is a crucial part of our system configuration.
     * It should either be available or fail. There should be no further proceeding.
     */
    public function getDefaultOrder(): array
    {
        return $this->getAvailableOrders()
            ->where('value', core()->getConfigData('catalog.products.storefront.sort_by') ?? 'created_at-desc')
            ->firstOrFail();
    }

    /**
     * Get order.
     */
    public function getOrder(array $params = []): array
    {
        if (! isset($params['sort'])) {
            return $this->getDefaultOrder();
        }

        $order = $this->getAvailableOrders()
            ->where('value', $params['sort'])
            ->first();

        return $order ?: $this->getDefaultOrder();
    }

    /**
     * Returns available limits.
     */
    public function getAvailableLimits(): Collection
    {
        if ($productsPerPage = core()->getConfigData('catalog.products.storefront.products_per_page')) {
            $pages = explode(',', $productsPerPage);

            return collect($pages);
        }

        return collect([12, 24, 36, 48]);
    }

    /**
     * Returns default limit.
     *
     * Jemla: the default is the FIRST value of the admin's
     * per-page list (Configuration → Catalog → Products →
     * Storefront), as it was before the 48-batch change — so
     * with the default list (12, 24, 36, 48) a listing opens
     * with 12 products, and an admin list that starts with a
     * smaller value (e.g. 12) is respected as-is. A limit the
     * customer picks in the toolbar is honoured by getLimit()
     * instead.
     */
    public function getDefaultLimit(): int
    {
        $limits = $this->getAvailableLimits()
            ->map(fn ($limit) => (int) $limit)
            ->filter(fn ($limit) => $limit > 0);

        if ($limits->isEmpty()) {
            return 12;
        }

        return min(48, $limits->first());
    }

    /**
     * Get limit.
     */
    public function getLimit(array $params): int
    {
        /**
         * Set a default value for the 'limit' parameter,
         * in case it is not provided or is not a valid integer.
         */
        $limit = (int) ($params['limit'] ?? $this->getDefaultLimit());

        /*
            Jemla: the requested limit is used directly (clamped
            1..48) instead of being restricted to the toolbar's
            per-page list (12, 24, 36, 48) — otherwise a homepage
            limit of 16 would silently be replaced by 12, and a
            homepage section could never show exactly 16 products.
            Category pages are unaffected in practice: the toolbar
            only offers 12/24/36/48, and a hand-typed limit is now
            honoured (clamped) instead of falling back to 12.
        */
        return min(48, max(1, $limit));
    }

    /**
     * Returns available modes.
     */
    public function getAvailableModes(): Collection
    {
        return collect(['grid', 'list']);
    }

    /**
     * Returns default mode.
     *
     * @return int
     */
    public function getDefaultMode(): string
    {
        return core()->getConfigData('catalog.products.storefront.mode') ?? 'grid';
    }

    /**
     * Get mode.
     */
    public function getMode(array $params): string
    {
        /**
         * Set a default value for the 'mode' parameter,
         * in case it is not provided.
         */
        $mode = $params['mode'] ?? $this->getDefaultMode();

        /**
         * If the 'mode' parameter is present but value not present
         * in available modes, use the default mode instead.
         */
        return in_array($mode, $this->getAvailableModes()->toArray())
            ? $mode
            : $this->getDefaultMode();
    }
}
