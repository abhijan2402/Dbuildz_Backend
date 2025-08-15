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
use App\Models\MasonAdvance;
use App\Models\CurrentSite;

class MasonAdvanceController extends Controller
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
    $siteIds = CurrentSite::where('user_id', $user->id)
                ->pluck('site_id')
                ->filter(fn($id) => intval($id) !== 0) 
                ->toArray();
    $query = MasonAdvance::with('site')->where('is_advances',0)->latest();
    if (!empty($siteIds)) {
        $query->whereIn('site_id', $siteIds);
    }

    $advances = $query->get();

    return response()->json([
        'status' => true,
        'message' => 'All mason advances for user sites',
        'data' => $advances
    ]);
}



    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_id' => 'required',
            'date' => 'required|date',
            'mason_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $advance = MasonAdvance::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Mason advance added successfully',
            'data' => $advance
        ]);
    }

    public function show($id)
    {
        $advance = MasonAdvance::with('site')->find($id);

        if (!$advance) {
            return response()->json([
                'status' => false,
                'message' => 'Mason advance not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Mason advance details',
            'data' => $advance
        ]);
    }

    public function update(Request $request, $id)
    {
        $advance = MasonAdvance::find($id);

        if (!$advance) {
            return response()->json([
                'status' => false,
                'message' => 'Mason advance not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'site_id' => 'required',
            'date' => 'required|date',
            'mason_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $advance->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Mason advance updated',
            'data' => $advance
        ]);
    }

    public function destroy($id)
    {
        $advance = MasonAdvance::find($id);

        if (!$advance) {
            return response()->json([
                'status' => false,
                'message' => 'Mason advance not found'
            ], 404);
        }

        $advance->delete();

        return response()->json([
            'status' => true,
            'message' => 'Mason advance deleted'
        ]);
    }
public function statusChange(Request $request, $id)
{
    $advance = MasonAdvance::find($id);

    if (!$advance) {
        return response()->json([
            'status' => false,
            'message' => 'Mason Advance not found.'
        ], 404);
    }

    $advance->is_advances = 1;
    $advance->save();

    return response()->json([
        'status' => true,
        'message' => 'Status updated successfully.',
        'data' => $advance
    ]);
}


}