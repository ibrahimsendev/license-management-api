<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\LicenseResource;
use App\Models\License;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $license = License::where('product_id', $validated['product_id'])
            ->whereNull('user_id', $validated['user_id'])
            ->first();

        if (!$license) {
            return response()->json([
                'message' => 'Ürün stokta tükenmiştir.'
            ]);
        }

        $license->user_id = $validated['user_id'];
        $license->save();

        return (new LicenseResource($license))
            ->response();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
