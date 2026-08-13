<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class UsersController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('users.title');
        $pageSubtitle = __('users.subtitle');

        return view('users.index', compact('pageTitle', 'pageSubtitle'));
    }
}
