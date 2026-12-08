<?php

namespace App\Http\Controllers;

use App\Services\MidtransWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransWebhookService $webhook): JsonResponse
    {
        $result = $webhook->handle($request->all());

        return response()->json(['message' => $result['message']], $result['status']);
    }
}
