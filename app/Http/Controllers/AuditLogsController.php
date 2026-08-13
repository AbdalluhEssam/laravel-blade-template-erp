<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogsController extends Controller
{
    public function index(Request $request): View
    {
        // TODO: Replace mock data with Eloquent model queries
        $pageTitle    = __('audit-logs.title');
        $pageSubtitle = __('audit-logs.subtitle');

        return view('audit.logs.index', compact('pageTitle', 'pageSubtitle'));
    }
}
