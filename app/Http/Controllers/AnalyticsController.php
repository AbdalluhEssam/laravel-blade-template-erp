<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('analytics.title');
        $pageSubtitle = __('analytics.subtitle');

        return view('analytics.index', compact('pageTitle', 'pageSubtitle'));
    }
}
