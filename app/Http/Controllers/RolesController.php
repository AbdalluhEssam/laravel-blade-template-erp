<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class RolesController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('roles.title');
        $pageSubtitle = __('roles.subtitle');

        return view('roles.index', compact('pageTitle', 'pageSubtitle'));
    }
}
