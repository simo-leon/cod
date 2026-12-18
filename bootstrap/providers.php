<?php

use App\Providers\AppServiceProvider;
use App\Providers\CodServiceProvider;
use Simo\JemlaChat\Providers\JemlaChatServiceProvider;
use Simo\JemlaMerchantFeed\Providers\JemlaMerchantFeedServiceProvider;
use Simo\JemlaNeon\Providers\JemlaNeonServiceProvider;
use Simo\JemlaSeo\Providers\JemlaSeoServiceProvider;
use Simo\JemlaSitemap\Providers\JemlaSitemapServiceProvider;
use Simo\Marketplace\Providers\MarketplaceServiceProvider;
use Webkul\Admin\Providers\AdminServiceProvider;
use Webkul\Attribute\Providers\AttributeServiceProvider;
use Webkul\BookingProduct\Providers\BookingProductServiceProvider;
use Webkul\CartRule\Providers\CartRuleServiceProvider;
use Webkul\CatalogRule\Providers\CatalogRuleServiceProvider;
use Webkul\Category\Providers\CategoryServiceProvider;
use Webkul\Checkout\Providers\CheckoutServiceProvider;
use Webkul\CMS\Providers\CMSServiceProvider;
use Webkul\Core\Providers\CoreServiceProvider;
use Webkul\Core\Providers\EnvValidatorServiceProvider;
use Webkul\Customer\Providers\CustomerServiceProvider;
use Webkul\DataGrid\Providers\DataGridServiceProvider;
use Webkul\DataTransfer\Providers\DataTransferServiceProvider;
use Webkul\DebugBar\Providers\DebugBarServiceProvider;
use Webkul\EUWithdrawal\Providers\EUWithdrawalServiceProvider;
use Webkul\FPC\Providers\FPCServiceProvider;
use Webkul\GDPR\Providers\GDPRServiceProvider;
use Webkul\ImageCache\Providers\ImageCacheServiceProvider;
use Webkul\Installer\Providers\InstallerServiceProvider;
use Webkul\Inventory\Providers\InventoryServiceProvider;
use Webkul\MagicAI\Providers\MagicAIServiceProvider;
use Webkul\Marketing\Providers\MarketingServiceProvider;
use Webkul\Notification\Providers\NotificationServiceProvider;
use Webkul\Payment\Providers\PaymentServiceProvider;
use Webkul\Paypal\Providers\PaypalServiceProvider;
use Webkul\PayU\Providers\PayUServiceProvider;
use Webkul\PhonePe\Providers\PhonePeServiceProvider;
use Webkul\Product\Providers\ProductServiceProvider;
use Webkul\Razorpay\Providers\RazorpayServiceProvider;
use Webkul\RMA\Providers\RMAServiceProvider;
use Webkul\Rule\Providers\RuleServiceProvider;
use Webkul\Sales\Providers\SalesServiceProvider;
use Webkul\Shipping\Providers\ShippingServiceProvider;
use Webkul\Shop\Providers\ShopServiceProvider;
use Webkul\Sitemap\Providers\SitemapServiceProvider;
use Webkul\SocialLogin\Providers\SocialLoginServiceProvider;
use Webkul\SocialShare\Providers\SocialShareServiceProvider;
use Webkul\Stripe\Providers\StripeServiceProvider;
use Webkul\Tax\Providers\TaxServiceProvider;
use Webkul\Theme\Providers\ThemeServiceProvider;
use Webkul\User\Providers\UserServiceProvider;

return [
    /**
     * Application service providers.
     */
    AppServiceProvider::class,

    /**
     * COD System service provider.
     */
    CodServiceProvider::class,

    /**
     * Simo Marketplace service provider (plan 3 — flat admin sidebar).
     */
    MarketplaceServiceProvider::class,

    /**
     * Simo JemlaChat service provider (customer chatbot widget).
     */
    JemlaChatServiceProvider::class,

    /**
     * Webkul's service providers.
     */
    AdminServiceProvider::class,
    AttributeServiceProvider::class,
    BookingProductServiceProvider::class,
    CMSServiceProvider::class,
    CartRuleServiceProvider::class,
    CatalogRuleServiceProvider::class,
    CategoryServiceProvider::class,
    CheckoutServiceProvider::class,
    CoreServiceProvider::class,
    EnvValidatorServiceProvider::class,
    CustomerServiceProvider::class,
    DataGridServiceProvider::class,
    DataTransferServiceProvider::class,
    DebugBarServiceProvider::class,
    EUWithdrawalServiceProvider::class,
    FPCServiceProvider::class,
    GDPRServiceProvider::class,
    ImageCacheServiceProvider::class,
    InstallerServiceProvider::class,
    InventoryServiceProvider::class,
    MagicAIServiceProvider::class,
    MarketingServiceProvider::class,
    NotificationServiceProvider::class,
    PayUServiceProvider::class,
    PaymentServiceProvider::class,
    PaypalServiceProvider::class,
    PhonePeServiceProvider::class,
    ProductServiceProvider::class,
    RMAServiceProvider::class,
    RazorpayServiceProvider::class,
    RuleServiceProvider::class,
    SalesServiceProvider::class,
    ShippingServiceProvider::class,
    ShopServiceProvider::class,
    SitemapServiceProvider::class,
    SocialLoginServiceProvider::class,
    SocialShareServiceProvider::class,
    StripeServiceProvider::class,
    TaxServiceProvider::class,
    ThemeServiceProvider::class,
    UserServiceProvider::class,

    /**
     * Simo JemlaSitemap service provider (dynamic XML sitemap).
     * Must stay AFTER the Webkul Shop provider: Laravel overwrites a
     * route registered for the same method+URI, so booting last makes
     * /sitemap.xml here replace the core route that 404s on the missing
     * generated file (verified locally — booting first loses).
     */
    JemlaSitemapServiceProvider::class,

    /**
     * Simo JemlaMerchantFeed service provider (Google Merchant
     * Center product feed for free listings).
     */
    JemlaMerchantFeedServiceProvider::class,

    /**
     * Simo JemlaSeo service provider (jemla/جملة keyword SEO:
     * Organization/WebSite/FAQ schema + footer internal links).
     */
    JemlaSeoServiceProvider::class,

    /**
     * Simo JemlaNeon service provider (black + volt neon theme,
     * hologram hero; CSS/JS injection only, no core files).
     */
    JemlaNeonServiceProvider::class,
];
