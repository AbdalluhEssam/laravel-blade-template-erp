<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('reports.title');
        $pageSubtitle = __('reports.subtitle');

        return view('reports.index', compact('pageTitle', 'pageSubtitle'));
    }
}
