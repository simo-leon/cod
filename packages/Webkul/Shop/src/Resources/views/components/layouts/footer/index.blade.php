{!! view_render_event('bagisto.shop.layout.footer.before') !!}

<!--
    The category repository is injected directly here because there is no way
    to retrieve it from the view composer, as this is an anonymous component.
-->
@inject('themeCustomizationRepository', 'Webkul\Theme\Repositories\ThemeCustomizationRepository')

<!--
    This code needs to be refactored to reduce the amount of PHP in the Blade
    template as much as possible.
-->
@php
    $channel = core()->getCurrentChannel();

    $customization = $themeCustomizationRepository->findOneWhere([
        'type'       => 'footer_links',
        'status'     => 1,
        'theme_code' => $channel->theme,
        'channel_id' => $channel->id,
    ]);
@endphp

<footer class="mt-9 bg-lightOrange max-sm:mt-10">
    <!-- Jemla: three even columns (two link sections + contact) so the
         footer stays balanced with the newsletter block switched off;
         the old flex justify-between pushed the contact block to the far
         edge and left a large empty gap in the middle. -->
    <div class="grid grid-cols-3 gap-x-6 gap-y-8 p-[60px] max-1060:grid-cols-[1fr] max-md:gap-5 max-md:p-8 max-sm:px-4 max-sm:py-5">
        <!-- For Desktop View -->
        @if ($customization?->options)
            @foreach ($customization->options as $footerLinkSection)
                <ul
                    class="grid content-start gap-5 text-sm max-1060:hidden"
                    v-pre
                >
                    @php
                        usort($footerLinkSection, function ($a, $b) {
                            return $a['sort_order'] - $b['sort_order'];
                        });
                    @endphp

                    @foreach ($footerLinkSection as $link)
                        <li>
                            <a href="{{ $link['url'] }}">
                                {{ $link['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        @endif

        <!-- Contact info: WhatsApp, address, email and ICE all come from the
             admin settings (Configuration > General > WhatsApp / Contact
             Information); the placeholder shows when a value is empty. -->
        @php
            $footerWaEnabled = core()->getConfigData('general.general.whatsapp.status');
            $footerWaPhone = preg_replace('/[^0-9]/', '', (string) core()->getConfigData('general.general.whatsapp.phone_number'));
            $footerAddress = trim((string) core()->getConfigData('general.general.contact-info.address'));
            $footerEmail = trim((string) core()->getConfigData('general.general.contact-info.email'));
            $footerIce = trim((string) core()->getConfigData('general.general.contact-info.ice'));
            $footerShowIce = core()->getConfigData('general.general.contact-info.show_ice');
            $footerFacebookUrl = trim((string) core()->getConfigData('general.general.contact-info.facebook_url'));
            $footerInstagramUrl = trim((string) core()->getConfigData('general.general.contact-info.instagram_url'));
        @endphp

        <div class="grid content-start gap-2.5">
            <p class="text-lg font-semibold">
                @lang('shop::app.components.layouts.footer.contact-title')
            </p>

            @if ($footerWaEnabled && $footerWaPhone)
                <a
                    href="https://api.whatsapp.com/send?phone={{ $footerWaPhone }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-sm hover:underline"
                >
                    WhatsApp: +{{ $footerWaPhone }}
                </a>
            @endif

            <p class="text-sm">
                @lang('shop::app.components.layouts.footer.address'): {{ $footerAddress ?: trans('shop::app.components.layouts.footer.to-be-completed') }}
            </p>

            <p class="text-sm">
                @lang('shop::app.components.layouts.footer.email'): {{ $footerEmail ?: trans('shop::app.components.layouts.footer.to-be-completed') }}
            </p>

            @if ($footerShowIce)
                <p class="text-sm">
                    @lang('shop::app.components.layouts.footer.ice'): {{ $footerIce ?: trans('shop::app.components.layouts.footer.to-be-completed') }}
                </p>
            @endif

            <!-- Social links: URLs come from the admin settings
                 (Configuration > General > Contact Information); a link
                 only shows when its URL is set. -->
            @if ($footerFacebookUrl || $footerInstagramUrl)
                <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                    @if ($footerFacebookUrl)
                        <a
                            href="{{ $footerFacebookUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Facebook"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#e9decc] bg-[#F1EADF] px-3 py-1.5 text-sm font-medium hover:underline"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                                class="h-4 w-4 shrink-0"
                                aria-hidden="true"
                            >
                                <path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2.1-.1-2.1 0-3.6 1.3-3.6 3.7V11H8.3v3h2.4v7h2.8Z" />
                            </svg>
                            Facebook
                        </a>
                    @endif

                    @if ($footerInstagramUrl)
                        <a
                            href="{{ $footerInstagramUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#e9decc] bg-[#F1EADF] px-3 py-1.5 text-sm font-medium hover:underline"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="h-4 w-4 shrink-0"
                                aria-hidden="true"
                            >
                                <rect
                                    x="3"
                                    y="3"
                                    width="18"
                                    height="18"
                                    rx="5"
                                />
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="4"
                                />
                                <circle
                                    cx="17.2"
                                    cy="6.8"
                                    r="0.6"
                                    fill="currentColor"
                                    stroke="none"
                                />
                            </svg>
                            Instagram
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- For Mobile view: quick links sit below the contact info
             (under the Facebook/Instagram buttons), full width. -->
        <x-shop::accordion
            :is-active="false"
            class="hidden !w-full rounded-xl !border-2 !border-[#e9decc] max-1060:block max-sm:rounded-lg"
        >
            <x-slot:header class="rounded-t-lg bg-[#F1EADF] font-medium max-md:p-2.5 max-sm:px-3 max-sm:py-2 max-sm:text-sm">
                @lang('shop::app.components.layouts.footer.footer-content')
            </x-slot>

            <x-slot:content class="flex justify-between !bg-transparent !p-4">
                @if ($customization?->options)
                    @foreach ($customization->options as $footerLinkSection)
                        <ul
                            class="grid gap-5 text-sm"
                            v-pre
                        >
                            @php
                                usort($footerLinkSection, function ($a, $b) {
                                    return $a['sort_order'] - $b['sort_order'];
                                });
                            @endphp

                            @foreach ($footerLinkSection as $link)
                                <li>
                                    <a
                                        href="{{ $link['url'] }}"
                                        class="text-sm font-medium max-sm:text-xs"
                                    >
                                        {{ $link['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                @endif
            </x-slot>
        </x-shop::accordion>

        {!! view_render_event('bagisto.shop.layout.footer.newsletter_subscription.before') !!}

        <!-- News Letter subscription -->
        @if (core()->getConfigData('customer.settings.newsletter.subscription'))
            <div
                class="grid gap-2.5"
                style="grid-column: 1 / -1"
            >
                <p
                    class="max-w-[288px] text-3xl italic leading-[45px] text-navyBlue max-md:text-2xl max-sm:text-lg"
                    role="heading"
                    aria-level="2"
                >
                    @lang('shop::app.components.layouts.footer.newsletter-text')
                </p>

                <p class="text-xs">
                    @lang('shop::app.components.layouts.footer.subscribe-stay-touch')
                </p>

                <div>
                    <x-shop::form
                        :action="route('shop.subscription.store')"
                        class="mt-2.5 rounded max-sm:mt-0"
                    >
                        <div class="relative w-full">
                            <x-shop::form.control-group.control
                                type="email"
                                class="block w-[420px] max-w-full rounded-xl border-2 border-[#e9decc] bg-[#F1EADF] px-5 py-4 text-base max-1060:w-full max-md:p-3.5 max-sm:mb-0 max-sm:rounded-lg max-sm:border-2 max-sm:p-2 max-sm:text-sm"
                                name="email"
                                rules="required|email"
                                label="Email"
                                :aria-label="trans('shop::app.components.layouts.footer.email')"
                                placeholder="email@example.com"
                            />
    
                            <x-shop::form.control-group.error control-name="email" />
    
                            <button
                                type="submit"
                                class="absolute top-1.5 flex w-max items-center rounded-xl bg-white px-7 py-2.5 font-medium hover:bg-zinc-100 ltr:right-2 rtl:left-2 max-md:top-1 max-md:px-5 max-md:text-xs max-sm:mt-0 max-sm:rounded-lg max-sm:px-4 max-sm:py-2"
                            >
                                @lang('shop::app.components.layouts.footer.subscribe')
                            </button>
                        </div>
                    </x-shop::form>
                </div>
            </div>
        @endif

        {!! view_render_event('bagisto.shop.layout.footer.newsletter_subscription.after') !!}
    </div>

    <div class="flex justify-between bg-[#F1EADF] px-[60px] py-3.5 max-md:justify-center max-sm:px-5">
        {!! view_render_event('bagisto.shop.layout.footer.footer_text.before') !!}

        <p class="text-sm text-zinc-600 max-md:text-center">
            @if (core()->getConfigData('general.content.footer.copyright_content'))
                {!! core()->getConfigData('general.content.footer.copyright_content') !!}
            @else
                @lang('shop::app.components.layouts.footer.footer-text', ['current_year'=> date('Y') ])
            @endif
        </p>

        {!! view_render_event('bagisto.shop.layout.footer.footer_text.after') !!}
    </div>
</footer>

{!! view_render_event('bagisto.shop.layout.footer.after') !!}
