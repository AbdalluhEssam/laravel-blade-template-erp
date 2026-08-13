<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('operations.title');
        $pageSubtitle = __('operations.subtitle');

        return view('operations.index', compact('pageTitle', 'pageSubtitle'));
    }
}
