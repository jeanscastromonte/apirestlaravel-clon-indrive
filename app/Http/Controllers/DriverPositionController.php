<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverPosition\CreateDriverPositionRequest;
use App\Services\DriverPositionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverPositionController extends Controller
{
    public function __construct(private DriverPositionService $driverPositionService)
    {
        //
    }

    public function create(CreateDriverPositionRequest $request): JsonResponse
    {
        $response = $this->driverPositionService->create($request->validated());

        return response()->json($response, 201);
    }

    public function getDriverPosition(int $id_driver): JsonResponse
    {
        $response = $this->driverPositionService->getDriverPosition($id_driver);
        return response()->json($response, 200);
    }

    public function getNearByDrivers(float $lat, float $lng): JsonResponse
    {
        $response = $this->driverPositionService->getNearByDrivers($lat, $lng);
        return response()->json($response, 200);
    }

    public function delete(int $id_driver): JsonResponse
    {
        $this->driverPositionService->delete($id_driver);
        return response()->json(true, 200);
    }
}
