<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class IntegrationsController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('integrations.title');
        $pageSubtitle = __('integrations.subtitle');

        return view('integrations.index', compact('pageTitle', 'pageSubtitle'));
    }
}
