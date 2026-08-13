<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HrController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('hr.title');
        $pageSubtitle = __('hr.subtitle');

        return view('hr.index', compact('pageTitle', 'pageSubtitle'));
    }
}
