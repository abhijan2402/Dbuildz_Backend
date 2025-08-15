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
use App\Models\Owner;
use App\Models\CommunicationLog;
use App\Models\OwnerPayment;
use App\Models\CurrentSite;
class OwnerController extends Controller
{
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

    $currentSite = CurrentSite::where('user_id', $user->id)->first();

    $query = Owner::with(['site', 'communicationLogs'])
        ->whereNull('deleted_at');

    if ($currentSite && intval($currentSite->site_id) !== 0) {
        $query->where('site_id', $currentSite->site_id);
    }

    $owners = $query->get();

    return response()->json([
        'status' => true,
        'message' => 'Owners fetched',
        'data' => $owners
    ]);
}


    public function store(Request $request)
    { 
        $data = $request->validate([
            'site_id' => 'required',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|unique:owners,phone_number',
        ]);

        $owner = Owner::create($data);
        return response()->json(['status' => true, 'message' => 'Owner created', 'data' => $owner]);
    }

    public function show($id)
    {
        $owner = Owner::with(['site','communicationLogs'])->findOrFail($id);
        return response()->json(['status' => true, 'message' => 'Owner found', 'data' => $owner]);
    }

    public function update(Request $request, $id)
    {
        $owner = Owner::findOrFail($id);

        $data = $request->validate([
            'site_id' => 'required',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|unique:owners,phone_number,' . $owner->id,
        ]);

        $owner->update($data);
        return response()->json(['status' => true, 'message' => 'Owner updated', 'data' => $owner]);
    }

    public function destroy($id)
    {
        $owner = Owner::findOrFail($id);
        $owner->delete();
        return response()->json(['status' => true, 'message' => 'Owner deleted']);
    }

    public function listLogs($ownerId)
{
    $logs = CommunicationLog::where('owner_id', $ownerId)->latest()->get();

    return response()->json([
        'status' => true,
        'data' => $logs
    ]);
}

public function addLog(Request $request, $ownerId)
{
    $validated = $request->validate([
        'log_date' => 'required|date',
        'type' => 'required|in:Call,SMS,Email,WhatsApp',
        'notes' => 'nullable|string',
    ]);

    $log = CommunicationLog::create([
        'owner_id' => $ownerId,
        'log_date' => $validated['log_date'],
        'type' => $validated['type'],
        'notes' => $validated['notes'] ?? null,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Log added successfully.',
        'data' => $log
    ]);
}

public function updateLog(Request $request, $logId)
{
    $validated = $request->validate([
        'log_date' => 'required|date',
        'type' => 'required|in:Call,SMS,Email,WhatsApp',
        'notes' => 'nullable|string',
    ]);

    $log = CommunicationLog::findOrFail($logId);
    $log->update($validated);

    return response()->json([
        'status' => true,
        'message' => 'Log updated.',
        'data' => $log
    ]);
}

public function deleteLog($logId)
{
    $log = CommunicationLog::findOrFail($logId);
    $log->delete();

    return response()->json([
        'status' => true,
        'message' => 'Log deleted.'
    ]);
}

     public function addPayment(Request $request, $ownerId)
{
    $validated = $request->validate([
        'payment_date' => 'required|date',
        'amount' => 'required|numeric|min:0',
        'notes' => 'nullable|string'
    ]);

    $payment = OwnerPayment::create([
        'owner_id' => $ownerId,
        'payment_date' => $validated['payment_date'],
        'amount' => $validated['amount'],
        'notes' => $validated['notes'] ?? null,
    ]);

    return response()->json(['status' => true, 'message' => 'Payment added successfully', 'data' => $payment]);
}

   public function updatePayment(Request $request, $paymentId)
{
    $validated = $request->validate([
        'payment_date' => 'required|date',
        'amount' => 'required|numeric|min:0',
        'notes' => 'nullable|string'
    ]);

    $payment = OwnerPayment::findOrFail($paymentId);
    $payment->update($validated);

    return response()->json(['status' => true, 'message' => 'Payment updated', 'data' => $payment]);
}


public function deletePayment($paymentId)
{
    $payment = OwnerPayment::findOrFail($paymentId);
    $payment->delete();

    return response()->json(['status' => true, 'message' => 'Payment deleted']);
}

public function listPayments($ownerId)
{
    $payments = OwnerPayment::where('owner_id', $ownerId)->latest()->get();

    if ($payments->isEmpty()) {
        return response()->json([
            'status' => true,
            'message' => 'No payments found for this owner.',
            'data' => []
        ]);
    }

    return response()->json([
        'status' => true,
        'message' => 'Payments fetched successfully.',
        'data' => $payments
    ]);
}



}