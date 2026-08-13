<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('sales.title');
        $pageSubtitle = __('sales.subtitle');

        return view('sales.index', compact('pageTitle', 'pageSubtitle'));
    }
}
