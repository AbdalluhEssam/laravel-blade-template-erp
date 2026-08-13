<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('inventory.title');
        $pageSubtitle = __('inventory.subtitle');

        return view('inventory.index', compact('pageTitle', 'pageSubtitle'));
    }
}
