<?php

namespace App\Http\Controllers\frontend;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\ConstructionSite;
use App\Models\LaborWage;
use App\Models\MaterialCategory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\LaborEntry;
use App\Models\MasonAdvance;
use App\Models\Material;
use App\Models\Expense;
use App\Models\CashLog;
use Carbon\Carbon;
use PDF;
use Excel;
use App\Exports\WeeklyPayoutsExport;
use App\Exports\MaterialCostsExport;
use App\Exports\SupervisorFlowExport;
use App\Exports\DetailedLogsExport;
class ReportController extends Controller
{
    protected function getFilters(Request $request)
    {
        $user = Auth::guard('api')->user()->id;
        return [
            'business_id' => $request->input('business_id'),
            'site_id' => $request->input('site_id'),
            'start_date' => $request->input('start_date', Carbon::now()->startOfWeek()->format('Y-m-d')),
            'end_date' => $request->input('end_date', Carbon::now()->endOfWeek()->format('Y-m-d')),
            'supervisor_id' => $request->input('supervisor_id')
        ];
    }
        public function weeklyPayouts(Request $request)
    {
        $filters = $this->getFilters($request);
                $laborQuery = LaborEntry::query()
            ->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        if ($filters['business_id']) {
            $laborQuery->whereHas('site', function($q) use ($filters) {
                $q->where('business_id', $filters['business_id']);
            });
        }
        if ($filters['site_id']) {
            $laborQuery->where('site_id', $filters['site_id']);
        }
        $laborWages = $laborQuery->get()
            ->sum(function($entry) {
                return $entry->manual_total_wage ?? $entry->calculated_total_wage;
            });
            $advancesQuery = MasonAdvance::query()
            ->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        if ($filters['business_id']) {
            $advancesQuery->whereHas('site', function($q) use ($filters) {
                $q->where('business_id', $filters['business_id']);
            });
        }
        if ($filters['site_id']) {
            $advancesQuery->where('site_id', $filters['site_id']);
        }
        $advancesPaid = $advancesQuery->sum('amount');
        $businesses = Business::when(Auth::guard('api')->user()->user_role !== 'admin', function($query) {
                $query->where('user_id', Auth::guard('api')->user()->id);
            })
            ->get();
            $sites = ConstructionSite::when($filters['business_id'], function($query) use ($filters) {
                $query->where('business_id', $filters['business_id']);
            })
            ->get();
        return response()->json([
            'message' => 'Weekly payouts report retrieved successfully',
            'data' => [
                'filters' => $filters,
                'businesses' => $businesses,
                'sites' => $sites,
                'summary' => [
                    'total_labor_wages' => $laborWages,
                    'total_advances_paid' => $advancesPaid,
                    'net_payout' => $laborWages - $advancesPaid
                ],
                'weekly_breakdown' => $this->getWeeklyBreakdown($filters)
            ]
        ]);
    }
    
    protected function getWeeklyBreakdown($filters)
    {
        $startDate = Carbon::parse($filters['start_date']);
        $endDate = Carbon::parse($filters['end_date']);
        $weeks = [];
        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $weekStart = $currentDate->copy()->startOfWeek();
            $weekEnd = $currentDate->copy()->endOfWeek();
            if ($weekStart < $startDate) $weekStart = $startDate->copy();
            if ($weekEnd > $endDate) $weekEnd = $endDate->copy();
            $laborQuery = LaborEntry::query()
                ->whereBetween('date', [$weekStart, $weekEnd]);
            $advanceQuery = MasonAdvance::query()
                ->whereBetween('date', [$weekStart, $weekEnd]);
            if ($filters['business_id']) {
                $laborQuery->whereHas('site', function($q) use ($filters) {
                    $q->where('business_id', $filters['business_id']);
                });
                $advanceQuery->whereHas('site', function($q) use ($filters) {
                    $q->where('business_id', $filters['business_id']);
                });
            }
            if ($filters['site_id']) {
                $laborQuery->where('site_id', $filters['site_id']);
                $advanceQuery->where('site_id', $filters['site_id']);
            }
            $laborWages = $laborQuery->get()
                ->sum(function($entry) {
                    return $entry->manual_total_wage ?? $entry->calculated_total_wage;
                });
            $advancesPaid = $advanceQuery->sum('amount');
            $weeks[] = [
                'week_start' => $weekStart->format('Y-m-d'),
                'week_end' => $weekEnd->format('Y-m-d'),
                'total_wages' => $laborWages,
                'total_advances' => $advancesPaid,
                'net_payout' => $laborWages - $advancesPaid
            ];
            $currentDate->addWeek();
        }
        return $weeks;
    }
    public function materialCosts(Request $request)
    {
        $filters = $this->getFilters($request);
        $materialsQuery = Material::with('category')
            ->whereBetween('date_added', [$filters['start_date'], $filters['end_date']]);
        if ($filters['business_id']) {
            $materialsQuery->whereHas('site', function($q) use ($filters) {
                $q->where('business_id', $filters['business_id']);
            });
        }
        if ($filters['site_id']) {
            $materialsQuery->where('site_id', $filters['site_id']);
        }
        $materials = $materialsQuery->get();
        $categories = $materials->groupBy('category_id')->map(function($items, $categoryId) {
            return [
                'category_name' => $items->first()->category->name,
                'total_spent' => $items->sum('amount_spent'),
                'items' => $items
            ];
        })->values();
            $businesses = Business::when(Auth::guard('api')->user()->user_role !== 'admin', function($query) {
                $query->where('user_id', Auth::guard('api')->user()->id);
            })
            ->get();
        $sites = ConstructionSite::when($filters['business_id'], function($query) use ($filters) {
                $query->where('business_id', $filters['business_id']);
            })
            ->get();
        return response()->json([
            'message' => 'Material costs report retrieved successfully',
            'data' => [
                'filters' => $filters,
                'businesses' => $businesses,
                'sites' => $sites,
                'categories' => $categories,
                'total_spent' => $materials->sum('amount_spent')
            ]
        ]);
    }
    public function supervisorFlow(Request $request)
    {
        $filters = $this->getFilters($request);
        $cashLogsQuery = CashLog::query()
            ->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        if ($filters['business_id']) {
            $cashLogsQuery->whereHas('site', function($q) use ($filters) {
                $q->where('business_id', $filters['business_id']);
            });
        }
        if ($filters['site_id']) {
            $cashLogsQuery->where('site_id', $filters['site_id']);
        }
        if ($filters['supervisor_id']) {
            $cashLogsQuery->where('user_id', $filters['supervisor_id']);
        }
        $cashLogs = $cashLogsQuery->get();
            $supervisors = $cashLogs->groupBy('user_id')->map(function($items, $userId) {
            $user = User::find($userId);
            return [
                'supervisor_name' => $user ? $user->name : 'Unknown',
                'supervisor_email' => $user ? $user->email : '',
                'total_cash_in' => $items->where('amount', '>', 0)->sum('amount'),
                'total_expenses' => abs($items->where('amount', '<', 0)->sum('amount')),
                'net_balance' => $items->sum('amount'),
                'transactions' => $items->map(function($item) {
                    return [
                        'date' => $item->date,
                        'site' => $item->site ? $item->site->site_name : 'General',
                        'amount' => $item->amount,
                        'description' => $item->amount > 0 ? 'Cash Received' : 'Cash Spent'
                    ];
                })
            ];
        })->values();
            $businesses = Business::when(Auth::guard('api')->user()->user_role !== 'admin', function($query) {
                $query->where('user_id', Auth::guard('api')->user()->id);
            })
            ->get();
        $sites = ConstructionSite::when($filters['business_id'], function($query) use ($filters) {
                $query->where('business_id', $filters['business_id']);
            })
            ->get();
        $supervisorsList = User::whereHas('cashLogs', function($q) use ($filters) {
                $q->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
            })
            ->get();
        return response()->json([
            'message' => 'Supervisor flow report retrieved successfully',
            'data' => [
                'filters' => $filters,
                'businesses' => $businesses,
                'sites' => $sites,
                'supervisors' => $supervisorsList,
                'summary' => [
                    'total_cash_in' => $cashLogs->where('amount', '>', 0)->sum('amount'),
                    'total_expenses' => abs($cashLogs->where('amount', '<', 0)->sum('amount')),
                    'net_balance' => $cashLogs->sum('amount')
                ],
                'supervisor_details' => $supervisors
            ]
        ]);
    }
    public function detailedLogs(Request $request)
    {
        $filters = $this->getFilters($request);
        $businesses = Business::when(Auth::guard('api')->user()->user_role !== 'admin', function($query) {
                $query->where('user_id', Auth::guard('api')->user()->id);
            })
            ->get();
        $sites = ConstructionSite::when($filters['business_id'], function($query) use ($filters) {
                $query->where('business_id', $filters['business_id']);
            })
            ->get();
        $laborQuery = LaborEntry::with('site')
            ->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        if ($filters['business_id']) {
            $laborQuery->whereHas('site', function($q) use ($filters) {
                $q->where('business_id', $filters['business_id']);
            });
        }
        if ($filters['site_id']) {
            $laborQuery->where('site_id', $filters['site_id']);
        }
        $laborLogs = $laborQuery->get()->map(function($entry) {
            return [
                'type' => 'labor',
                'date' => $entry->date,
                'site' => $entry->site ? $entry->site->site_name : 'Unknown',
                'masons' => $entry->masons,
                'helpers' => $entry->helpers,
                'lady_helpers' => $entry->lady_helpers,
                'wage' => $entry->manual_total_wage ?? $entry->calculated_total_wage
            ];
        });
                $materialQuery = Material::with(['site', 'category'])
            ->whereBetween('date_added', [$filters['start_date'], $filters['end_date']]);
            
        if ($filters['business_id']) {
            $materialQuery->whereHas('site', function($q) use ($filters) {
                $q->where('business_id', $filters['business_id']);
            });
        }
        
        if ($filters['site_id']) {
            $materialQuery->where('site_id', $filters['site_id']);
        }
        
        $materialLogs = $materialQuery->get()->map(function($material) {
            return [
                'type' => 'material',
                'date' => $material->date_added,
                'site' => $material->site ? $material->site->site_name : 'Unknown',
                'name' => $material->material_name,
                'category' => $material->category ? $material->category->name : 'Uncategorized',
                'quantity' => $material->quantity,
                'unit' => $material->unit,
                'amount_spent' => $material->amount_spent
            ];
        });
        
        // Advance logs
        $advanceQuery = MasonAdvance::with('site')
            ->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
            
        if ($filters['business_id']) {
            $advanceQuery->whereHas('site', function($q) use ($filters) {
                $q->where('business_id', $filters['business_id']);
            });
        }
        
        if ($filters['site_id']) {
            $advanceQuery->where('site_id', $filters['site_id']);
        }
        
        $advanceLogs = $advanceQuery->get()->map(function($advance) {
            return [
                'type' => 'advance',
                'date' => $advance->date,
                'site' => $advance->site ? $advance->site->site_name : 'Unknown',
                'mason_name' => $advance->mason_name,
                'amount' => $advance->amount
            ];
        });
        
        // Combine all logs
        $allLogs = collect()
            ->merge($laborLogs)
            ->merge($materialLogs)
            ->merge($advanceLogs)
            ->sortBy('date');
        
        return response()->json([
            'message' => 'Detailed logs report retrieved successfully',
            'data' => [
                'filters' => $filters,
                'businesses' => $businesses,
                'sites' => $sites,
                'logs' => $allLogs,
                'summary' => [
                    'labor_entries' => $laborLogs->count(),
                    'material_entries' => $materialLogs->count(),
                    'advance_entries' => $advanceLogs->count(),
                    'total_labor' => $laborLogs->sum('wage'),
                    'total_materials' => $materialLogs->sum('amount_spent'),
                    'total_advances' => $advanceLogs->sum('amount')
                ]
            ]
        ]);
    }
    
    // Export Functions
    
    public function exportWeeklyPayouts(Request $request)
    {
        $data = $this->weeklyPayouts($request)->getData()->data;
        return Excel::download(new WeeklyPayoutsExport($data), 'weekly_payouts_'.now()->format('Ymd').'.xlsx');
    }
    
    public function exportMaterialCosts(Request $request)
    {
        $data = $this->materialCosts($request)->getData()->data;
        return Excel::download(new MaterialCostsExport($data), 'material_costs_'.now()->format('Ymd').'.xlsx');
    }
    
    public function exportSupervisorFlow(Request $request)
    {
        $data = $this->supervisorFlow($request)->getData()->data;
        return Excel::download(new SupervisorFlowExport($data), 'supervisor_flow_'.now()->format('Ymd').'.xlsx');
    }
    
    public function exportDetailedLogs(Request $request)
    {
        $data = $this->detailedLogs($request)->getData()->data;
        return Excel::download(new DetailedLogsExport($data), 'detailed_logs_'.now()->format('Ymd').'.xlsx');
    }
}