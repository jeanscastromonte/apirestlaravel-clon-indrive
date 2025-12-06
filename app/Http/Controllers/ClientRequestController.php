<?php

namespace App\Http\Controllers;

use App\Services\ClientRequestService;
use Illuminate\Http\Request;

class ClientRequestController extends Controller
{
    public function __construct(private ClientRequestService $clientRequestService)
    {
    }

    public function getTimeAndDistance(float $originLat, float $originLng,
        float $destinationLat, float $destinationLng)
    {
        $response = $this->clientRequestService->getTimeAndDistance($originLat, $originLng,
        $destinationLat, $destinationLng);
        return response()->json($response, 200);
    }
}
