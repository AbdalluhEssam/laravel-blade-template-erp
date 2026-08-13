<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $settingsGroups = [
            'organization' => [
                'title_key' => 'settings.groups.organization',
                'icon'      => 'building-2',
                'items'     => [
                    ['key' => 'company',      'route' => '#company',      'icon' => 'building-2',      'count' => null],
                    ['key' => 'branches',     'route' => '#branches',     'icon' => 'git-branch',      'count' => 3],
                ],
            ],
            'regional' => [
                'title_key' => 'settings.groups.regional',
                'icon'      => 'globe',
                'items'     => [
                    ['key' => 'localization', 'route' => '#localization', 'icon' => 'languages',       'count' => null],
                    ['key' => 'currencies',   'route' => '#currencies',   'icon' => 'coins',           'count' => 6],
                    ['key' => 'taxes',        'route' => '#taxes',        'icon' => 'receipt',         'count' => 2],
                    ['key' => 'fiscal_year',  'route' => '#fiscal_year',  'icon' => 'calendar',        'count' => null],
                ],
            ],
            'access' => [
                'title_key' => 'settings.groups.access',
                'icon'      => 'shield',
                'items'     => [
                    ['key' => 'users',        'route' => '#users',        'icon' => 'users',           'count' => 24],
                    ['key' => 'permissions',  'route' => '#permissions',  'icon' => 'shield-check',    'count' => 7],
                    ['key' => 'security',     'route' => '#security',     'icon' => 'lock',            'count' => null],
                ],
            ],
            'platform' => [
                'title_key' => 'settings.groups.platform',
                'icon'      => 'settings',
                'items'     => [
                    ['key' => 'appearance',   'route' => '#appearance',   'icon' => 'palette',         'count' => null],
                    ['key' => 'notifications','route' => '#notifications','icon' => 'bell',            'count' => null],
                    ['key' => 'ai',           'route' => '#ai',           'icon' => 'bot',             'count' => null],
                ],
            ],
            'integrations' => [
                'title_key' => 'settings.groups.integrations',
                'icon'      => 'puzzle',
                'items'     => [
                    ['key' => 'integrations', 'route' => '#integrations', 'icon' => 'plug',            'count' => 5],
                ],
            ],
            'system' => [
                'title_key' => 'settings.groups.system',
                'icon'      => 'server',
                'items'     => [
                    ['key' => 'audit_logs',   'route' => '#audit_logs',   'icon' => 'scroll-text',     'count' => null],
                    ['key' => 'advanced',     'route' => '#advanced',     'icon' => 'wrench',          'count' => null],
                ],
            ],
        ];

        $currentTab = request('tab', 'company');

        return view('settings.index', compact('settingsGroups', 'currentTab'));
    }

    public function update(Request $request)
    {
        // TODO: Persist settings to database
        return redirect()->route('settings.index')->with('success', __('settings.saved_success'));
    }
}
