<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Webkul\Theme\Models\ThemeCustomization;

/**
 * Homepage sections (plan 3, item 12): the theme customizations
 * that build the homepage.
 *
 * Each row links to the real theme edit page
 * (admin.settings.themes.edit) — that route exists in the Admin
 * package, so no dead link is produced.
 */
class HomepageSectionsController extends Controller
{
    public function index(): View
    {
        abort_unless(bouncer()->hasPermission('sections'), 403);

        $sections = ThemeCustomization::orderBy('sort_order')
            ->orderBy('id')
            ->paginate(25);

        return view('simo-marketplace::admin.sections.index')->with([
            'sections' => $sections,
            'homepageSettingsUrl' => route('admin.configuration.index', [
                'slug' => 'general',
                'slug2' => 'homepage',
            ]),
        ]);
    }
}
