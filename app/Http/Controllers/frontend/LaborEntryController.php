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
use App\Models\LaborEntry;
use App\Models\CurrentSite;
class LaborEntryController extends Controller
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
    $query = LaborEntry::with('site')->latest();
    if ($currentSite && intval($currentSite->site_id) !== 0) {
        $query->where('site_id', $currentSite->site_id);
    }

    $entries = $query->get();

    return response()->json([
        'status' => true,
        'message' => 'Labor entries fetched',
        'data' => $entries
    ]);
}


    public function store(Request $request)
    {
        $request->validate([
            'site_id' => 'required',
            'date' => 'required|date',
            'masons' => 'nullable|integer|min:0',
            'helpers' => 'nullable|integer|min:0',
            'lady_helpers' => 'nullable|integer|min:0',
            'manual_total_wage' => 'nullable|numeric|min:0',
            'override_comment' => 'nullable|string',
        ]);

        $entry = LaborEntry::create($request->all());

        return response()->json(['status' => true, 'message' => 'Labor entry added successfully', 'data' => $entry]);
    }

    public function update(Request $request, $id)
    {
        $entry = LaborEntry::findOrFail($id);

        $request->validate([
            'site_id' => 'required',
            'date' => 'required|date',
            'masons' => 'nullable|integer|min:0',
            'helpers' => 'nullable|integer|min:0',
            'lady_helpers' => 'nullable|integer|min:0',
            'manual_total_wage' => 'nullable|numeric|min:0',
            'override_comment' => 'nullable|string',
        ]);

        $entry->update($request->all());

        return response()->json(['status' => true, 'message' => 'Labor entry updated successfully', 'data' => $entry]);
    }

    public function destroy($id)
    {
        LaborEntry::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Labor entry deleted successfully']);
    }

    public function show($id)
    {
        $entry = LaborEntry::with('site')->findOrFail($id);

        return response()->json(['status' => true, 'message' => 'Labor entry details fetched', 'data' => $entry]);
    }
}