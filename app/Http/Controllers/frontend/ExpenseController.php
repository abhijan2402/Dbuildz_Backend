<?php
namespace App\Http\Controllers\frontend;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB, Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use DateTime,DateTimeZone,Config;
use Illuminate\Validation\Rules\Password;
use App\Models\UserDeviceToken;
use App\Classes\AgoraDynamicKey\RtcTokenBuilder;
use App\Models\Color;
use App\Rules\MaxVideoDuration;
use App\Traits\ImageUpload;
use App\Models\Expense;
use App\Models\CashLog;
use App\Models\CurrentSite;

class ExpenseController extends Controller
{
    use ImageUpload;


public function index()
{
    $user = Auth::guard('api')->user();

    if (! $user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated.',
            'data' => []
        ], 401);
    }

    // get current site for the user (may be null)
    $currentSite = CurrentSite::where('user_id', $user->id)->first();

    // base query
    $query = Expense::with(['site', 'category', 'creator'])
        ->where('created_by', $user->id)
        ->where('is_deleted', 0);

    // if current site exists and site_id is not 0 -> filter by site
    if ($currentSite && intval($currentSite->site_id) !== 0) {
        $query->where('site_id', $currentSite->site_id);
    }

    $expenses = $query->get();

    return response()->json([
        'status' => true,
        'message' => 'Expense list fetched successfully.',
        'data' => $expenses
    ]);
}


public function store(Request $request)
{
    $data = $request->validate([
        'site_id' => 'required',
        'category_id' => 'required',
        'date' => 'required|date',
        'description' => 'nullable|string',
        'recipient' => 'nullable|string',
        'amount' => 'required|numeric',
    ]);

    $data['created_by'] = Auth::guard('api')->user()->id; 

    $expense = Expense::create($data);

    return response()->json([
        'status' => true,
        'message' => 'Expense created successfully.',
        'data' => $expense
    ]);
}

public function show($id)
{
    $expense = Expense::with(['site', 'category'])->findOrFail($id);

    return response()->json([
        'status' => true,
        'message' => 'Expense details fetched successfully.',
        'data' => $expense
    ]);
}

public function update(Request $request, $id)
{
    $data = $request->validate([
        'site_id' => 'required',
        'category_id' => 'required',
        'date' => 'required|date',
        'description' => 'nullable|string',
        'recipient' => 'nullable|string',
        'amount' => 'required|numeric',
    ]);

    $expense = Expense::findOrFail($id);
    $expense->update($data);

    return response()->json([
        'status' => true,
        'message' => 'Expense updated successfully.',
        'data' => $expense
    ]);
}

public function destroy($id)
{
    $expense = Expense::findOrFail($id);
    $expense->update(['is_deleted' => 1]);

    return response()->json([
        'status' => true,
        'message' => 'Expense deleted successfully.'
    ]);
}

   public function indexCashLog()
    {
        $logs = CashLog::with(['user', 'site'])->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'Cash logs fetched successfully.',
            'data' => $logs
        ]);
    }

    public function storeCashLog(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required',
            'site_id' => 'nullable',
            'date' => 'required|date',
            'amount' => 'required|numeric',
        ]);

        $log = CashLog::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Cash logged successfully.',
            'data' => $log
        ]);
    }

}