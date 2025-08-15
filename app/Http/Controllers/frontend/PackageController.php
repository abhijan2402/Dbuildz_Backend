<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('user')->latest()->get();
        return response()->json([
            'status' => true,
            'message' => 'Packages fetched successfully',
            'data' => $packages
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'monthly_price'  => 'required|numeric',
            'yearly_price'   => 'required|numeric',
            'users_limit'    => 'required|integer',
            'sites_limit'    => 'required|integer',
            'description'    => 'nullable|string',
        ], [
            'name.required'           => 'Package name is required.',
            'monthly_price.required'  => 'Monthly price is required.',
            'monthly_price.numeric'   => 'Monthly price must be a number.',
            'yearly_price.required'   => 'Yearly price is required.',
            'yearly_price.numeric'    => 'Yearly price must be a number.',
            'users_limit.required'    => 'Users limit is required.',
            'users_limit.integer'     => 'Users limit must be an integer.',
            'sites_limit.required'    => 'Sites limit is required.',
            'sites_limit.integer'     => 'Sites limit must be an integer.',
            'description.string'      => 'Description must be a string.',
        ]);

        $package = Package::create([
            'user_id'        => Auth::guard('api')->user()->id, 
            'name'           => $request->name,
            'monthly_price'  => $request->monthly_price,
            'yearly_price'   => $request->yearly_price,
            'users_limit'    => $request->users_limit,
            'sites_limit'    => $request->sites_limit,
            'description'    => $request->description,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Package created successfully',
            'data' => $package
        ]);
    }

    public function show($id)
    {
        $package = Package::find($id);
        if (!$package) {
            return response()->json([
                'status' => false,
                'message' => 'Package not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Package retrieved successfully',
            'data' => $package
        ]);
    }

    public function update(Request $request, $id)
    {
        $package = Package::find($id);
        if (!$package) {
            return response()->json([
                'status' => false,
                'message' => 'Package not found'
            ], 404);
        }

        $request->validate([
            'name'           => 'sometimes|required|string|max:100',
            'monthly_price'  => 'sometimes|required|numeric',
            'yearly_price'   => 'sometimes|required|numeric',
            'users_limit'    => 'sometimes|required|integer',
            'sites_limit'    => 'sometimes|required|integer',
            'description'    => 'nullable|string',
        ], [
            'name.required'           => 'Package name is required.',
            'monthly_price.required'  => 'Monthly price is required.',
            'monthly_price.numeric'   => 'Monthly price must be a number.',
            'yearly_price.required'   => 'Yearly price is required.',
            'yearly_price.numeric'    => 'Yearly price must be a number.',
            'users_limit.required'    => 'Users limit is required.',
            'users_limit.integer'     => 'Users limit must be an integer.',
            'sites_limit.required'    => 'Sites limit is required.',
            'sites_limit.integer'     => 'Sites limit must be an integer.',
            'description.string'      => 'Description must be a string.',
        ]);

        $package->update($request->only([
            'name',
            'monthly_price',
            'yearly_price',
            'users_limit',
            'sites_limit',
            'description',
        ]));

        return response()->json([
            'status' => true,
            'message' => 'Package updated successfully',
            'data' => $package
        ]);
    }

    public function destroy($id)
    {
        $package = Package::find($id);
        if (!$package) {
            return response()->json([
                'status' => false,
                'message' => 'Package not found'
            ], 404);
        }

        $package->delete();

        return response()->json([
            'status' => true,
            'message' => 'Package deleted successfully'
        ]);
    }
}
