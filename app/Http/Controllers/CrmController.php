<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CrmController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('crm.title');
        $pageSubtitle = __('crm.subtitle');

        return view('crm.index', compact('pageTitle', 'pageSubtitle'));
    }
}
