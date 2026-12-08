<?php

namespace App\Http\Controllers;

use App\Services\AddressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutAddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'max:255', 'min:2'],
        ]);

        return response()->json([
            'data' => app(AddressService::class)->search($data['q'], 6),
        ]);
    }
}
