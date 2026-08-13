<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchasingController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('purchasing.title');
        $pageSubtitle = __('purchasing.subtitle');

        return view('purchasing.index', compact('pageTitle', 'pageSubtitle'));
    }
}
