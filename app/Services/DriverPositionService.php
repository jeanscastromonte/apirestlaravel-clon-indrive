<?php

namespace App\Services;

use App\Models\DriverPosition;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DriverPositionService
{
    public function create(array $data)
    {
        return DB::transaction(function() use($data) {

            $point = sprintf("POINT(%s %s)", $data['lng'], $data['lat']);

            DB::statement("
                REPLACE INTO drivers_position(id_driver, position, updated_at)
                VALUES(?, ST_GeomFromText(?, 4326), now())
            ", [
                $data['id_driver'],
                $point
            ]);

            return true;
        });
    }

    public function getDriverPosition(int $id_driver)
    {
        $result = DB::select("
        SELECT
            id_driver,
        ST_AsText(position) AS position
        FROM
            drivers_position
        WHERE
            id_driver = ?
        ", [$id_driver]);

        if(empty($result))
        {
            throw new RuntimeException("El conductor no existe");
        }
        $row = (array) $result[0];

        $position = $this->getLatLngToPosition( $row['position']);

        return [
            'id_driver' => (int) $row['id_driver'],
            'lat'       => $position['lat'],
            'lng'       => $position['lng']
        ];
    }

    public function getNearByDrivers(float $lat, float $lng)
    {
        $results = DB::select("
        SELECT
            id_driver,
            ST_AsText(position) AS position,
            ST_Distance_Sphere(position, ST_GeomFromText(CONCAT('POINT(', ?, ' ', ?, ')'), 4326)) AS distance
        FROM
            drivers_position
        HAVING
            distance <= 5000
        ", [$lng, $lat]);

        $response = [];

        foreach($results as $row)
        {
            $row = (array) $row;

            $position = $this->getLatLngToPosition( $row['position']);

            $distance = (float) $row['distance'];

            $response[] = [
                'id_driver' => (int) $row['id_driver'],
                'position' => $position,
                'distance' => $distance
            ];
        }

        return $response;
    }

    public function delete(int $id_driver)
    {
        $driver_position = DriverPosition::findOrFail($id_driver);
        if(!$driver_position)
        {
            throw new RuntimeException("El conductor no existe");
        }

        $driver_position->delete();
    }

    private function getLatLngToPosition($position)
    {
        if(preg_match('/POINT\(([-\d.]+) ([-\d.]+)\)/', $position, $matches))
        {
            $lng = (float) $matches[1];
            $lat = (float) $matches[2];

            return [
                'lat' => $lat,
                'lng' => $lng
            ];
        }
        throw new RuntimeException("Error al obtener la posición del conductor");
    }
}
