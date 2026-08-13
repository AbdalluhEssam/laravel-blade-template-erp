<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectsController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('projects.title');
        $pageSubtitle = __('projects.subtitle');

        return view('projects.index', compact('pageTitle', 'pageSubtitle'));
    }
}
