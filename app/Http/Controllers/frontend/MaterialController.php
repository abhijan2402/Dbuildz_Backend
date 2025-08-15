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
use App\Models\Material;
use App\Models\CurrentSite;

class MaterialController extends Controller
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
    $query = Material::with('site')->latest();
    if ($currentSite && intval($currentSite->site_id) !== 0) {
        $query->where('site_id', $currentSite->site_id);
    }
    $materials = $query->get();
    return response()->json([
        'status' => true,
        'message' => 'Materials fetched successfully',
        'data' => $materials
    ]);
}


    public function store(Request $request)
    {
        $request->validate([
            'site_id' => 'required|integer',
            'material_name' => 'required|string',
            'category_id' => 'required',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string',
            'amount_spent' => 'required|numeric|min:0',
            'date_added' => 'required|date',
        ]);

        $material = Material::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Material added successfully',
            'data' => $material
        ]);
    }

    public function show($id)
    {
        $material = Material::with(['site'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Material fetched successfully',
            'data' => $material
        ]);
    }

    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        $request->validate([
            'site_id' => 'required|integer',
            'material_name' => 'required|string',
            'category_id' => 'required',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string',
            'amount_spent' => 'required|numeric|min:0',
            'date_added' => 'required|date',
        ]);

        $material->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Material updated successfully',
            'data' => $material
        ]);
    }

    public function destroy($id)
    {
        Material::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Material deleted successfully'
        ]);
    }
}