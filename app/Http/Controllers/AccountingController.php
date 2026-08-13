<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('accounting.title');
        $pageSubtitle = __('accounting.subtitle');

        return view('accounting.index', compact('pageTitle', 'pageSubtitle'));
    }
}
