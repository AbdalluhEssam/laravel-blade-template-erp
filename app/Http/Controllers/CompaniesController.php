<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CompaniesController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('companies.title');
        $pageSubtitle = __('companies.subtitle');

        return view('companies.index', compact('pageTitle', 'pageSubtitle'));
    }
}
