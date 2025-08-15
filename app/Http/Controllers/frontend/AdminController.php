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
use App\Models\SiteImage;
use App\Models\Material;
use App\Models\Owner;
use App\Models\OwnerPayment;
use App\Models\Expense;
use App\Models\LaborEntry;
use App\Models\CurrentSite;
class AdminController extends Controller
{
    public function storeBusiness(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255'
            ]);

            $business = Business::create([
                'name' => $request->name,
                'user_id' => Auth::guard('api')->user()->id ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Business added successfully.',
                'data' => $business,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add business.',
                'data' => null,
            ], 500);
        }
    }

    public function indexBusiness(Request $request)
{
    try {
        $query = Business::query();
        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $businesses = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Business list fetched successfully.',
            'data' => $businesses,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch business list.',
            'data' => null,
        ], 500);
    }
}


    public function updateBusiness(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255'
            ]);

            $business = Business::where('id', $id)->firstOrFail();
            $business->update(['name' => $request->name]);

            return response()->json([
                'success' => true,
                'message' => 'Business updated successfully.',
                'data' => $business,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update business.',
                'data' => null,
            ], 500);
        }
    }

    public function destroyBusiness($id)
    {
        try {
            $business = Business::where('id', $id)->firstOrFail();
            $business->delete();

            return response()->json([
                'success' => true,
                'message' => 'Business deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete business.',
            ], 500);
        }
    }

     public function indexConstructionSite()
    {
        $sites = ConstructionSite::with(['business','user'])->get();
        $sites->transform(function ($site) {
            $firstImage = \App\Models\SiteImage::where('site_id', $site->id)->first();
    
            $site->site_image = $firstImage ? asset($firstImage->image_path) : null;
    
            return $site;
        });
        return response()->json([
            'success' => true,
            'message' => 'Construction site list fetched successfully.',
            'data' => $sites
        ]);
    }

    public function storeConstructionSite(Request $request)
    {
        $validated = $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'site_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'currency' => 'nullable|string|max:10',
            'estimated_budget' => 'nullable|numeric',
            'location' => 'nullable|string',
            'progress' => 'nullable|integer|min:0|max:100',
            'total_spent' => 'nullable|numeric',
        ]);
    $validated['user_id'] = Auth::guard('api')->user()->id;
        $site = ConstructionSite::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Construction site created successfully.',
            'data' => $site
        ]);
    }

    public function updateConstructionSite(Request $request, $id)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'currency' => 'nullable|string|max:10',
            'estimated_budget' => 'nullable|numeric',
            'location' => 'nullable|string',
            'progress' => 'nullable|integer|min:0|max:100',
            'total_spent' => 'nullable|numeric',
        ]);

        $site = ConstructionSite::findOrFail($id);
        $site->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Construction site updated successfully.',
            'data' => $site
        ]);
    }

    public function destroyConstructionSite($id)
    {
        $site = ConstructionSite::findOrFail($id);
        $site->delete();

        return response()->json([
            'success' => true,
            'message' => 'Construction site deleted.',
        ]);
    }

     public function indexLaborWage()
    {
        $wage = LaborWage::first(); 
        return response()->json([
            'success' => true,
            'data' => $wage
        ]);
    }

    public function createOrUpdateLaborWage(Request $request)
    {
        $validated = $request->validate([
            'mason_wage' => 'required|numeric|min:0',
            'helper_wage' => 'required|numeric|min:0',
            'lady_helper_wage' => 'required|numeric|min:0',
            'currency' => 'required|string|max:20',
        ]);

        $wage = LaborWage::first();

        if ($wage) {
            $wage->update($validated);
            $message = 'Wage settings updated.';
        } else {
            $wage = LaborWage::create($validated);
            $message = 'Wage settings created.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $wage
        ]);
    }

     public function indexMaterialCategory(Request $request)
    {
        $query = MaterialCategory::query();
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }
    public function storeMaterialCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:material_categories,name',
        ]);
        $category = MaterialCategory::create(['name' => $request->name]);
        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data' => $category,
        ]);
    }
    public function updateMaterialCategory(Request $request, $id)
    {
        $category = MaterialCategory::findOrFail($id);
        $request->validate([
            'name' => 'required|unique:material_categories,name,' . $id,
        ]);
        $category->update(['name' => $request->name]);
        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
        ]);
    }
    public function destroyMaterialCategory($id)
    {
        $category = MaterialCategory::findOrFail($id);
        $category->delete();
        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully',
        ]);
    }

    public function indexMember(Request $request)
    {
        $query = User::where('is_deleted', 0);
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone_number', 'like', "%$search%");
            });
        }
        $users = $query->get();
        return response()->json(['success' => true, 'data' => $users]);
    }

    public function supervisorList(Request $request)
    {
        $query = User::where('is_deleted', 0)->where('user_role','supervisor');
        $users = $query->get();
        return response()->json(['success' => true, 'data' => $users]);
    }
    public function storeMember(Request $request)
    {
        $validated = $request->validate([
            'user_role' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'nullable|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $validated['added_by'] = Auth::guard('api')->user()->id;



        $user = User::create($validated);

        return response()->json(['success' => true, 'data' => $user]);
    }

    public function updateMember(Request $request, $id)
    {
        $user = User::where('id', $id)->where('is_deleted', 0)->firstOrFail();

        $validated = $request->validate([
            'user_role' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone_number' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json(['success' => true, 'data' => $user]);
    }

    public function destroyMember($id)
    {
        $user = User::findOrFail($id);
        $user->is_deleted = 1;
        $user->save();

        return response()->json(['success' => true, 'message' => 'User  deleted.']);
    }

    public function changePassword(Request $request)
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized user.',
            ], 401);
        }
        $request->validate([
            'old_password' => 'required|string|min:6',
            'new_password' => 'required|string|min:6|confirmed',
        ]);
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Old password is incorrect.',
            ], 400);
        }
        $user->password = Hash::make($request->new_password);
        $user->save();
        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully.',
        ]);
    }

 public function upload(Request $request)
{
    $request->validate([
        'site_id' => 'required', 
        'images' => 'required|array',
        'images.*' => 'image|max:2048', 
    ]);

    $destinationPath = base_path('../public_html/site_images');
    foreach ($request->file('images') as $image) {
        $filename = 'site_' . $request->site_id . '_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move($destinationPath, $filename);
        SiteImage::create([
            'site_id' => $request->site_id,
            'image_path' => 'site_images/' . $filename,
        ]);
    }

    return response()->json([
        'status' => true,
        'message' => 'Images uploaded successfully',
    ]);
}


    public function getBySite($siteId)
{
    $images = SiteImage::where('site_id', $siteId)->get();

    return response()->json([
        'status' => true,
        'message' => 'Images fetched successfully',
        'data' => [
            'site_id' => $siteId,
            'images' => $images->map(function ($img) {
                return asset($img->image_path); // No 'storage/' prefix
            }),
        ],
    ]);
}


 public function indexDashboard(Request $request)
{
    $user = Auth::guard('api')->user();
    $businessId = $request->input('business_id');
    if (!$businessId) {
        $currentSite = CurrentSite::where('user_id', $user->id)->first();

        if ($currentSite && intval($currentSite->site_id) !== 0) {
            $businessId = $currentSite->site_id;
        }
    }
    $data = $this->getDashboardData($businessId);
    return response()->json([
        'message' => 'Dashboard data retrieved successfully',
        'data' => $data
    ]);
}

    
    protected function getDashboardData($businessId = null)
    {
        $sitesQuery = ConstructionSite::whereNull('deleted_at');
        
        if ($businessId) {
            $sitesQuery->where('business_id', $businessId);
        }
        
        $sites = $sitesQuery->get();
        
        $totalBudget = $sites->sum('estimated_budget');
        $totalSpent = $sites->sum('total_spent');
        $activeProjects = $sites->count();
        $completedProjects = $sites->where('progress', 100)->count();
        
        $materialSummary = $this->getMaterialSummary($businessId);
        $laborSummary = $this->getLaborSummary($businessId);
        $ownerPaymentSummary = $this->getOwnerPaymentSummary($businessId);
        $monthlySpending = $this->getMonthlySpending($businessId);
        $budgetVsSpent = $this->getBudgetVsSpent($businessId);
        
        // Site progress overview
        $siteProgress = $sites->map(function($site) {
            return [
                'name' => $site->site_name,
                'progress' => $site->progress
            ];
        });
        
        return [
            'location' => 'Multiple Locations',
            'total_budget' => $totalBudget,
            'total_spent' => $totalSpent,
            'budget_utilization_percentage' => $totalBudget > 0 ? round(($totalSpent / $totalBudget) * 100, 1) : 0,
            'active_projects' => $activeProjects,
            'completed_projects' => $completedProjects,
            'material_summary' => $materialSummary,
            'labor_summary' => $laborSummary,
            'owner_payment_summary' => $ownerPaymentSummary,
            'monthly_spending' => $monthlySpending,
            'budget_vs_spent' => $budgetVsSpent,
            'site_progress' => $siteProgress
        ];
    }
    
    protected function getMaterialSummary($businessId = null)
    {
        $materialsQuery = Material::query();
        
        if ($businessId) {
            $materialsQuery->whereHas('site', function($query) use ($businessId) {
                $query->where('business_id', $businessId);
            });
        }
        
        $materials = $materialsQuery->get();
        
        return [
            'total_items' => $materials->count(),
            'total_cost' => $materials->sum('amount_spent')
        ];
    }
    
    protected function getLaborSummary($businessId = null)
    {
        $laborEntriesQuery = LaborEntry::query();
        
        if ($businessId) {
            $laborEntriesQuery->whereHas('site', function($query) use ($businessId) {
                $query->where('business_id', $businessId);
            });
        }
        
        $laborEntries = $laborEntriesQuery->get();
        
        return [
            'total_entries' => $laborEntries->count(),
            'total_wages' => $laborEntries->sum(function($entry) {
                return $entry->manual_total_wage ?? $entry->calculated_total_wage;
            })
        ];
    }
    
    protected function getOwnerPaymentSummary($businessId = null)
    {
        $ownersQuery = Owner::query();
        $paymentsQuery = OwnerPayment::query();
        
        if ($businessId) {
            $ownersQuery->whereHas('site', function($query) use ($businessId) {
                $query->where('business_id', $businessId);
            });
            
            $paymentsQuery->whereHas('owner.site', function($query) use ($businessId) {
                $query->where('business_id', $businessId);
            });
        }
        
        $owners = $ownersQuery->get();
        $payments = $paymentsQuery->get();
        
        return [
            'total_owners_involved' => $owners->count(),
            'total_amount_received' => $payments->sum('amount')
        ];
    }
    
    protected function getMonthlySpending($businessId = null)
    {
        $sixMonthsAgo = now()->subMonths(6)->startOfMonth();
        
        $expensesQuery = Expense::where('date', '>=', $sixMonthsAgo);
        $laborQuery = LaborEntry::where('date', '>=', $sixMonthsAgo);
        
        if ($businessId) {
            $expensesQuery->whereHas('site', function($query) use ($businessId) {
                $query->where('business_id', $businessId);
            });
            
            $laborQuery->whereHas('site', function($query) use ($businessId) {
                $query->where('business_id', $businessId);
            });
        }
        
        $expenses = $expensesQuery->get()
            ->groupBy(function($expense) {
                return $expense->date->format('Y-m');
            })
            ->map(function($monthExpenses) {
                return $monthExpenses->sum('amount');
            });
        
        $laborCosts = $laborQuery->get()
            ->groupBy(function($entry) {
                return $entry->date->format('Y-m');
            })
            ->map(function($monthEntries) {
                return $monthEntries->sum(function($entry) {
                    return $entry->manual_total_wage ?? $entry->calculated_total_wage;
                });
            });
        
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $months[$month] = [
                'expenses' => $expenses[$month] ?? 0,
                'labor' => $laborCosts[$month] ?? 0,
                'total' => ($expenses[$month] ?? 0) + ($laborCosts[$month] ?? 0)
            ];
        }
        
        return $months;
    }
    
    protected function getBudgetVsSpent($businessId = null)
    {
        $sitesQuery = ConstructionSite::whereNull('deleted_at');
        
        if ($businessId) {
            $sitesQuery->where('business_id', $businessId);
        }
        
        return $sitesQuery->get()
            ->map(function($site) {
                return [
                    'site_name' => $site->site_name,
                    'budget' => $site->estimated_budget,
                    'spent' => $site->total_spent,
                    'percentage' => $site->estimated_budget > 0 
                        ? round(($site->total_spent / $site->estimated_budget) * 100, 1)
                        : 0
                ];
            });
    }
}
