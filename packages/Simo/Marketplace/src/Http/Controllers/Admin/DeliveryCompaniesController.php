<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryParcel;
use App\Services\Delivery\DeliveryProviderManager;
use Illuminate\View\View;

/**
 * Delivery companies (plan 3, flat sidebar item 4).
 *
 * Lists the configured delivery providers with their enabled /
 * credentials status (read-only flags — no live API call and no
 * testConnection from this page) and the parcel count per provider,
 * plus the most recent parcels. The provider names come from
 * DeliveryProviderManager::$providers; each one is resolved through
 * the manager's public provider() method.
 */
class DeliveryCompaniesController extends Controller
{
    public function index(DeliveryProviderManager $manager): View
    {
        abort_unless(bouncer()->hasPermission('cod-companies'), 403);

        $names = ['vitis_express', 'sendit', 'speedaf_express'];

        $counts = DeliveryParcel::selectRaw('provider, COUNT(*) as total')
            ->groupBy('provider')
            ->pluck('total', 'provider');

        $providers = [];

        foreach ($names as $name) {
            $provider = $manager->provider($name);

            if ($provider === null) {
                continue;
            }

            $providers[] = [
                'name' => $name,
                'label' => $provider->getLabel(),
                'enabled' => $provider->isEnabled(),
                'hasCredentials' => $provider->hasCredentials(),
                'isDefault' => $manager->defaultProviderName() === $name,
                'parcelsCount' => (int) ($counts[$name] ?? 0),
            ];
        }

        return view('simo-marketplace::admin.companies.index')->with([
            'providers' => $providers,
            'recentParcels' => DeliveryParcel::with('order')->latest()->limit(20)->get(),
        ]);
    }
}
