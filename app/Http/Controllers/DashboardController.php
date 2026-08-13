<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $locale = app()->getLocale();
        $isAr   = $locale === 'ar';

        // KPI Stats — replace with real queries from models
        $stats = [
            'total_revenue'     => ['value' => 1716000, 'change' => 12.5, 'currency' => true],
            'net_profit'        => ['value' => 687000,  'change' => 8.2,  'currency' => true],
            'active_customers'  => ['value' => 1284,    'change' => 5.1,  'currency' => false],
            'total_orders'      => ['value' => 47,      'change' => -3.2, 'currency' => false],
        ];

        // Revenue chart series — replace with Eloquent aggregates
        $revenueLabels = $isAr
            ? ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو']
            : ['Jan','Feb','Mar','Apr','May','Jun','Jul'];

        $revenueSeries = [
            'revenue' => [186000,215000,198000,242000,268000,295000,312000],
            'profit'  => [66000, 80000, 70000, 97000, 110000,127000,137000],
        ];

        // Company Performance Donut
        $companyPerformance = [
            ['name' => 'SGG',    'value' => 35, 'color' => '#2563EB'],
            ['name' => 'Corbits','value' => 25, 'color' => '#7C3AED'],
            ['name' => 'Glu',    'value' => 20, 'color' => '#059669'],
            ['name' => 'M&A',    'value' => 12, 'color' => '#EA580C'],
            ['name' => 'Glus',   'value' => 8,  'color' => '#DC2626'],
        ];

        // Recent Activity — replace with ActivityLog model
        $recentActivity = [
            ['user' => 'Ahmed Al-Rashid', 'action_key' => 'dashboard.action_created_invoice',    'target' => 'INV-2024-0892', 'time_key' => 'dashboard.minutes_ago', 'time_count' => 2,  'initials' => 'AR'],
            ['user' => 'Sara Mohammed',   'action_key' => 'dashboard.action_approved_po',         'target' => 'PO-2024-0234',  'time_key' => 'dashboard.minutes_ago', 'time_count' => 15, 'initials' => 'SM'],
            ['user' => 'Khalid Hassan',   'action_key' => 'dashboard.action_updated_customer',    'target' => 'Al-Jazeera Corp','time_key' => 'dashboard.hours_ago',   'time_count' => 1,  'initials' => 'KH'],
            ['user' => 'Fatima Ali',      'action_key' => 'dashboard.action_completed_milestone', 'target' => 'Phase 2 Deploy','time_key' => 'dashboard.hours_ago',   'time_count' => 2,  'initials' => 'FA'],
            ['user' => 'Omar Saeed',      'action_key' => 'dashboard.action_processed_payment',   'target' => 'PAY-2024-0156', 'time_key' => 'dashboard.hours_ago',   'time_count' => 3,  'initials' => 'OS'],
        ];

        // Pending Approvals — replace with Approval model query
        $pendingApprovals = [
            ['type_key' => 'dashboard.approval_type_po',      'title' => 'PO-2024-0234',  'amount' => 45000,  'submitted_by' => 'Sara Mohammed', 'time_key' => 'dashboard.minutes_ago', 'time_count' => 15],
            ['type_key' => 'dashboard.approval_type_expense', 'title' => 'EXP-2024-0089', 'amount' => 3200,   'submitted_by' => 'Khalid Hassan',  'time_key' => 'dashboard.hours_ago',   'time_count' => 1],
            ['type_key' => 'dashboard.approval_type_budget',  'title' => 'BUD-2024-0012', 'amount' => 120000, 'submitted_by' => 'Fatima Ali',     'time_key' => 'dashboard.hours_ago',   'time_count' => 3],
        ];

        // Tasks — replace with Task model query
        $tasks = [
            ['title_key' => 'dashboard.task_review_q3',        'due_key' => 'common.today',    'priority' => 'high',   'status' => 'pending'],
            ['title_key' => 'dashboard.task_approve_vendor',   'due_key' => 'common.tomorrow', 'priority' => 'medium', 'status' => 'in-progress'],
            ['title_key' => 'dashboard.task_update_handbook',  'due_key' => null,              'due_date' => 'Jul 15', 'priority' => 'low',    'status' => 'pending'],
            ['title_key' => 'dashboard.task_client_meeting',   'due_key' => null,              'due_date' => 'Jul 18', 'priority' => 'high',   'status' => 'pending'],
        ];

        $currency = config('sg-platform.default_currency', 'EGP');

        return view('dashboard.index', compact(
            'stats',
            'revenueLabels',
            'revenueSeries',
            'companyPerformance',
            'recentActivity',
            'pendingApprovals',
            'tasks',
            'currency'
        ));
    }
}
