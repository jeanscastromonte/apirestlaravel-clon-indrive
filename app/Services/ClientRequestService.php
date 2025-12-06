<?php

namespace App\Services;

use App\Models\TimeAndDistanceValues;
use Illuminate\Support\Facades\Http;

class ClientRequestService
{
    public function getTimeAndDistance(
        float $originLat, float $originLng,
        float $destinationLat, float $destinationLng
    )
    {
        $apiKey = config('services.google.maps_api_key');
        $url = "https://maps.googleapis.com/maps/api/distancematrix/json";
        $response = Http::get($url, [
            'origins'      => "{$originLat}, {$originLng}",
            'destinations' => "{$destinationLat}, {$destinationLng}",
            'units'        => 'metric',
            'key'          => $apiKey
        ]);

        if(!$response->successful())
        {
            throw new \RuntimeException("Error al conectarse al API de Google: " . $response->status());
        }

        $body = $response->json();

        if($body['status'] !== 'OK')
        {
            throw new \RuntimeException("Respuesta Invalida del API de Google: " . $response->status());
        }

        $element = $body['rows'][0]['elements'][0];

        $distanceValue = $element['distance']['value']; // metros
        $durationValue = $element['duration']['value']; // horas

        $km = $distanceValue / 1000;
        $min = $durationValue / 60;
        $priceValues = TimeAndDistanceValues::findOrFail(1);
        $kmPrice = $priceValues->km_value;
        $minPrice = $priceValues->min_value;

        $recommendedValue = ( $kmPrice * $km ) + ($minPrice * $min);

        return [
            'distance' => [
                'text' => $element['distance']['text'],
                'value' => $distanceValue
            ],
            'duration' => [
                'text' => $element['duration']['text'],
                'value' => $durationValue
            ],
            'destination_addresses' => $body['destination_addresses'][0],
            'origin_addresses' => $body['origin_addresses'][0],
            'recommended_value' => $recommendedValue
        ];
    }
}
