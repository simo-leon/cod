<!-- SEO Meta Content -->
@push('meta')
    <meta
        name="description"
        content="{{ trim($category->meta_description) != "" ? $category->meta_description : \Illuminate\Support\Str::limit(strip_tags($category->description), 120, '') }}"
    />

    <meta
        name="keywords"
        content="{{ $category->meta_keywords }}"
    />

    @if (core()->getConfigData('catalog.rich_snippets.categories.enable'))
        <script type="application/ld+json">
            {!! app('Webkul\Product\Helpers\SEO')->getCategoryJsonLd($category) !!}
        </script>
    @endif
@endPush

@php
    /*
        Jemla: the product grid columns follow the homepage setting
        (Configuration → General → Homepage), same values as the
        homepage products grid — desktop / tablet / mobile.
    */
    $gridDesktopColumns = min(6, max(2, (int) (core()->getConfigData('general.homepage.settings.grid_columns_desktop') ?? 4)));

    $gridMobileColumns = min(3, max(1, (int) (core()->getConfigData('general.homepage.settings.grid_columns_mobile') ?? 2)));

    $gridTabletColumns = min(3, $gridDesktopColumns);
@endphp

@push('styles')
    <style>
        .jemla-listing-grid {
            display: grid;
            grid-template-columns: repeat({{ $gridDesktopColumns }}, minmax(0, 1fr));
        }

        @media (max-width: 1024px) and (min-width: 768px) {
            .jemla-listing-grid {
                grid-template-columns: repeat({{ $gridTabletColumns }}, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            .jemla-listing-grid {
                grid-template-columns: repeat({{ $gridMobileColumns }}, minmax(0, 1fr));
            }
        }
    </style>
@endPush

<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{ trim($category->meta_title) != "" ? $category->meta_title : $category->name }}
    </x-slot>

    {!! view_render_event('bagisto.shop.categories.view.banner_path.before') !!}

    <!-- Hero Image -->
    @if ($category->banner_path)
        <div class="container mt-8 px-[60px] max-lg:px-8 max-md:mt-4 max-md:px-4">
            <x-shop::media.images.lazy
                class="aspect-[4/1] max-h-full max-w-full rounded-xl"
                src="{{ $category->banner_url }}"
                alt="{{ $category->name }}"
                width="1320"
                height="300"
            />
        </div>
    @endif

    {!! view_render_event('bagisto.shop.categories.view.banner_path.after') !!}

    {!! view_render_event('bagisto.shop.categories.view.description.before') !!}

    @if (in_array($category->display_mode, [null, 'description_only', 'products_and_description']))
        @if ($category->description)
            <div class="container mt-[34px] px-[60px] max-lg:px-8 max-md:mt-4 max-md:px-4 max-md:text-sm max-sm:text-xs">
                {!! $category->description !!}
            </div>
        @endif
    @endif

    {!! view_render_event('bagisto.shop.categories.view.description.after') !!}

    @if (in_array($category->display_mode, [null, 'products_only', 'products_and_description']))
        <!-- Category Vue Component -->
        <v-category>
            <!-- Category Shimmer Effect -->
            <x-shop::shimmer.categories.view :hide-filters="true" />
        </v-category>
    @endif

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-category-template"
        >
            <div class="container px-[60px] max-lg:px-8 max-md:px-4">
                <div class="flex items-start gap-10 max-lg:gap-5 md:mt-10">
                    <!--
                        Jemla: no filter sidebar on category pages
                        (Simo, 2026-12-16) — the grid takes the full
                        width. The mobile sort drawer inside the
                        filters partial stays; search results keep
                        their filters.
                    -->
                    @include('shop::categories.filters', ['hideFilters' => true])

                    <!-- Product Listing Container -->
                    <div class="flex-1">
                        <!-- Desktop Product Listing Toolbar -->
                        <div class="max-md:hidden">
                            @include('shop::categories.toolbar')
                        </div>

                        <!-- Product List Card Container -->
                        <div
                            class="mt-8 grid grid-cols-1 gap-6"
                            v-if="(filters.toolbar.applied.mode ?? filters.toolbar.default.mode) === 'list'"
                        >
                            <!-- Product Card Shimmer Effect -->
                            <template v-if="isLoading">
                                <x-shop::shimmer.products.cards.list count="3" />
                            </template>

                            <!-- Product Card Listing -->
                            {!! view_render_event('bagisto.shop.categories.view.list.product_card.before') !!}

                            <template v-else>
                                <template v-if="products.length">
                                    <x-shop::products.card
                                        ::mode="'list'"
                                        v-for="product in products"
                                    />
                                </template>

                                <!-- Empty Products Container -->
                                <template v-else-if="! loadFailed">
                                    <div class="m-auto grid w-full place-content-center items-center justify-items-center py-32 text-center">
                                        <img
                                            class="max-md:h-[100px] max-md:w-[100px]"
                                            src="{{ bagisto_asset('images/thank-you.png') }}"
                                            alt="@lang('shop::app.categories.view.empty')"
                                            loading="lazy"
                                            decoding="async"
                                        />

                                        <p
                                            class="text-xl max-md:text-sm"
                                            role="heading"
                                        >
                                            @lang('shop::app.categories.view.empty')
                                        </p>
                                    </div>
                                </template>
                            </template>

                            {!! view_render_event('bagisto.shop.categories.view.list.product_card.after') !!}
                        </div>

                        <!-- Product Grid Card Container -->
                        <div v-else class="mt-8 max-md:mt-5">
                            <!-- Product Card Shimmer Effect -->
                            <template v-if="isLoading">
                                <div class="jemla-listing-grid grid gap-8 max-md:justify-items-center max-md:gap-x-4">
                                    <x-shop::shimmer.products.cards.grid count="3" />
                                </div>
                            </template>

                            {!! view_render_event('bagisto.shop.categories.view.grid.product_card.before') !!}

                            <!-- Product Card Listing -->
                            <template v-else>
                                <template v-if="products.length">
                                    <div class="jemla-listing-grid grid gap-8 max-md:justify-items-center max-md:gap-x-4">
                                        <x-shop::products.card
                                            ::mode="'grid'"
                                            v-for="product in products"
                                        />
                                    </div>
                                </template>

                                <!-- Empty Products Container -->
                                <template v-else-if="! loadFailed">
                                    <div class="m-auto grid w-full place-content-center items-center justify-items-center py-32 text-center">
                                        <img
                                            class="max-md:h-[100px] max-md:w-[100px]"
                                            src="{{ bagisto_asset('images/thank-you.png') }}"
                                            alt="@lang('shop::app.categories.view.empty')"
                                            loading="lazy"
                                            decoding="async"
                                        />

                                        <p
                                            class="text-xl max-md:text-sm"
                                            role="heading"
                                        >
                                            @lang('shop::app.categories.view.empty')
                                        </p>
                                    </div>
                                </template>
                            </template>

                            {!! view_render_event('bagisto.shop.categories.view.grid.product_card.after') !!}
                        </div>

                        <!--
                            Jemla: never spin forever — if the request
                            stalls (slow 4G) and the retries are
                            exhausted, offer a retry instead of an
                            endless skeleton.
                        -->
                        <div
                            v-if="! isLoading && loadFailed && ! products.length"
                            class="m-auto grid w-full place-content-center items-center justify-items-center gap-3 py-32 text-center"
                        >
                            <p class="text-xl font-semibold text-gray-700 max-md:text-sm">
                                @lang('shop::app.components.products.grid.load-failed')
                            </p>

                            <button
                                type="button"
                                @click="retryLoad"
                                class="rounded-2xl bg-emerald-700 px-8 py-3 text-sm font-bold text-white shadow-md transition hover:bg-emerald-800 active:scale-[0.98]"
                            >
                                @lang('shop::app.components.products.grid.retry')
                            </button>
                        </div>

                        {!!
                            view_render_event('bagisto.shop.categories.view.load_more_button.before')
                        !!}

                        <!--
                            Jemla: infinite auto-load on scroll — no
                            Load More button. The sentinel below is
                            watched by an IntersectionObserver (see
                            initAutoLoad) and loads the next page as
                            the customer approaches the end of the grid.
                        -->
                        <div
                            ref="scrollSentinel"
                            class="h-1 w-full"
                            aria-hidden="true"
                        ></div>

                        <div
                            v-if="loader"
                            class="mx-auto mt-14 flex w-max justify-center max-sm:mt-6"
                        >
                            <!-- Spinner -->
                            <img
                                class="h-5 w-5 animate-spin text-navyBlue"
                                src="{{ bagisto_asset('images/spinner.svg') }}"
                                alt="Loading"
                            />
                        </div>

                        {!!
                            view_render_event('bagisto.shop.categories.view.grid.load_more_button.after')
                        !!}
                    </div>
                </div>
            </div>
        </script>

        <script type="module">
            app.component('v-category', {
                template: '#v-category-template',

                data() {
                    return {
                        isMobile: window.innerWidth <= 767,

                        isLoading: true,

                        /*
                            Jemla: the product request failed after all
                            retries — show the retry button instead of
                            spinning the skeleton forever.
                        */
                        loadFailed: false,

                        isDrawerActive: {
                            toolbar: false,

                            filter: false,
                        },

                        filters: {
                            toolbar: {
                                default: {},

                                applied: {},
                            },

                            filter: {},
                        },

                        products: [],

                        links: {},

                        loader: false,

                        /*
                            Jemla: listingRequestId invalidates a load
                            superseded by a filter/sort/limit change.
                        */
                        listingRequestId: 0,

                        /* Jemla: IntersectionObserver for infinite auto-load. */
                        autoLoadObserver: null,
                    }
                },

                mounted() {
                    this.initAutoLoad();
                },

                beforeUnmount() {
                    if (this.autoLoadObserver) {
                        this.autoLoadObserver.disconnect();
                        this.autoLoadObserver = null;
                    }
                },

                computed: {
                    queryParams() {
                        let queryParams = Object.assign({}, this.filters.filter, this.filters.toolbar.applied);

                        return this.removeJsonEmptyValues(queryParams);
                    },

                    queryString() {
                        return this.jsonToQueryString(this.queryParams);
                    },
                },

                watch: {
                    queryParams() {
                        this.getProducts();
                    },

                    queryString() {
                        window.history.pushState({}, '', '?' + this.queryString);
                    },
                },

                methods: {
                    setFilters(type, filters) {
                        this.filters[type] = filters;
                    },

                    clearFilters(type, filters) {
                        this.filters[type] = {};
                    },

                    /*
                        Batch target: the toolbar limit, capped at 48 —
                        the server caps a listing batch at 48 products.
                        queryParams only carries a limit when the
                        customer picked one different from the default
                        (the toolbar emits non-default filters only), so
                        fall back to the toolbar default limit — the
                        first value of the admin's per-page list — and
                        never to a hard-coded 48, or the admin value
                        would be ignored and the batch would always
                        stream up to 48.
                    */
                    batchTarget() {
                        let limit = parseInt(this.queryParams.limit ?? this.filters.toolbar.default.limit ?? 12, 10);

                        if (isNaN(limit) || limit < 1) {
                            limit = 12;
                        }

                        return Math.min(limit, 48);
                    },

                    /*
                        Jemla: retry a stalled/failed request up to 2
                        more times (1s apart) before giving up — on a
                        weak connection a single attempt can hang
                        (axios timeout is 15s) and the section would
                        otherwise spin its skeleton forever.
                    */
                    fetchWithRetry(url, config = {}, attempts = 3) {
                        return this.$axios.get(url, config).catch(error => {
                            if (attempts > 1) {
                                return new Promise(resolve => setTimeout(resolve, 1000))
                                    .then(() => this.fetchWithRetry(url, config, attempts - 1));
                            }

                            throw error;
                        });
                    },

                    retryLoad() {
                        this.loadFailed = false;

                        this.getProducts();
                    },

                    getProducts() {
                        this.isDrawerActive = {
                            toolbar: false,

                            filter: false,
                        };

                        document.body.style.overflow ='scroll';

                        this.isLoading = true;

                        this.products = [];

                        this.links = {};

                        this.loader = false;

                        const requestId = ++this.listingRequestId;

                        /*
                            Jemla: one request per batch — the toolbar
                            limit (admin per-page, default 12) in a
                            single call. Streaming 3-product chunks
                            turned every batch into 4 sequential API
                            requests and made listings open very slowly
                            on phones (measured 2026-11-26: a cold
                            listing request takes ~3s on live).
                        */
                        this.fetchWithRetry("{{ route('shop.api.products.index', ['category_id' => $category->id]) }}", {
                            params: { ...this.queryParams, limit: this.batchTarget() }
                        })
                            .then(response => {
                                if (requestId !== this.listingRequestId) {
                                    return;
                                }

                                this.isLoading = false;

                                this.products = response.data.data;

                                this.links = response.data.links;

                                this.loader = false;

                                this.$nextTick(() => this.initAutoLoad());
                            }).catch(error => {
                                if (requestId !== this.listingRequestId) {
                                    return;
                                }

                                this.isLoading = false;

                                this.loadFailed = true;

                                console.log(error);
                            });
                    },

                    /*
                        Jemla: infinite auto-load — watch the sentinel
                        at the end of the grid and load the next page
                        when the customer scrolls near it (400px
                        ahead). No Load More button. Re-observing
                        after each page (see loadMoreProducts) keeps
                        loading while the sentinel is still in reach
                        on short pages; without IntersectionObserver
                        the next page loads as soon as it is known.
                    */
                    initAutoLoad() {
                        if (typeof IntersectionObserver === 'undefined') {
                            return;
                        }

                        if (this.autoLoadObserver) {
                            this.autoLoadObserver.disconnect();
                        }

                        if (! this.$refs.scrollSentinel) {
                            return;
                        }

                        this.autoLoadObserver = new IntersectionObserver((entries) => {
                            const entry = entries[0];

                            if (entry && entry.isIntersecting && this.links.next && ! this.loader && ! this.isLoading) {
                                this.loadMoreProducts();
                            }
                        }, {
                            rootMargin: '400px 0px',
                            threshold: 0,
                        });

                        this.autoLoadObserver.observe(this.$refs.scrollSentinel);
                    },

                    /*
                        Jemla: auto-load fetches exactly one page (the
                        next page of the same batch) per trigger.
                    */
                    loadMoreProducts() {
                        if (! this.links.next || this.loader) {
                            return;
                        }

                        this.loader = true;

                        const requestId = this.listingRequestId;

                        this.fetchWithRetry(this.links.next)
                            .then(response => {
                                if (requestId !== this.listingRequestId) {
                                    return;
                                }

                                this.products = [...this.products, ...response.data.data];

                                this.links = response.data.links;

                                this.loader = false;

                                this.$nextTick(() => this.initAutoLoad());
                            }).catch(error => {
                                this.loader = false;

                                console.log(error);
                            });
                    },

                    removeJsonEmptyValues(params) {
                        Object.keys(params).forEach(function (key) {
                            if ((! params[key] && params[key] !== undefined)) {
                                delete params[key];
                            }

                            if (Array.isArray(params[key])) {
                                params[key] = params[key].join(',');
                            }
                        });

                        return params;
                    },

                    jsonToQueryString(params) {
                        let parameters = new URLSearchParams();

                        for (const key in params) {
                            parameters.append(key, params[key]);
                        }

                        return parameters.toString();
                    }
                },
            });
        </script>
    @endPushOnce
</x-shop::layouts>
