<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $buildings = Building::where('user_id', $request->user()->id)->get();

        return response()->json([
            'buildings' => $buildings,
        ]);
    }
}
