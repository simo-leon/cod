<x-admin::layouts>
    <x-slot:title>
        @lang('simo-marketplace::app.sections.title')
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="grid gap-1.5">
            <p class="text-xl font-bold !leading-normal text-gray-800 dark:text-white">
                @lang('simo-marketplace::app.sections.title')
            </p>

            <p class="!leading-normal text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.sections.subtitle')
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <v-create-theme-form>
                <button
                    type="button"
                    class="primary-button whitespace-nowrap"
                >
                    @lang('admin::app.settings.themes.index.create-btn')
                </button>
            </v-create-theme-form>

            <a href="{{ $homepageSettingsUrl }}" class="primary-button whitespace-nowrap">
                @lang('simo-marketplace::app.sections.homepage-settings')
            </a>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        @if ($sections->isEmpty())
            <p class="p-4 text-sm text-gray-600 dark:text-gray-300">
                @lang('simo-marketplace::app.sections.no-sections')
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-start text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sections.type')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sections.name')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sections.status')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold">@lang('simo-marketplace::app.sections.sort-order')</th>
                            <th class="whitespace-nowrap p-4 text-start font-semibold"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($sections as $section)
                            <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
                                <td class="p-4 text-gray-800 dark:text-white">{{ $section->type }}</td>
                                <td class="p-4 font-semibold text-gray-800 dark:text-white">{{ $section->name }}</td>
                                <td class="p-4">
                                    @if ($section->status)
                                        <span class="whitespace-nowrap rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800 dark:bg-green-900 dark:text-green-200">@lang('simo-marketplace::app.sections.enabled')</span>
                                    @else
                                        <span class="whitespace-nowrap rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-800 dark:bg-gray-800 dark:text-gray-200">@lang('simo-marketplace::app.sections.disabled')</span>
                                    @endif
                                </td>
                                <td class="p-4 tabular-nums text-gray-800 dark:text-white">{{ $section->sort_order }}</td>
                                <td class="whitespace-nowrap p-4 text-end">
                                    <a href="{{ route('admin.settings.themes.edit', $section->id) }}" class="font-semibold text-blue-600 hover:underline dark:text-blue-400">
                                        @lang('simo-marketplace::app.sections.edit')
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $sections->links() }}
            </div>
        @endif
    </div>

    @include('admin::settings.themes.create-form')
</x-admin::layouts>
