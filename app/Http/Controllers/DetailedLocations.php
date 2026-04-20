<?php

namespace App\Http\Controllers;

use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\DetailedLocation;
use  App\Helpers\Distance;
use Illuminate\Support\Facades\DB;

class DetailedLocations extends Controller
{
public function add_detailed_locations(Request $request,$property_id)
{
    $request->validate([
        'latitude'  => 'required|numeric',
        'longitude' => 'required|numeric',

    ]);

      $property=Property::where('id',$property_id)->firstOrFail();

DetailedLocation::updateOrCreate(
    ['property_id' => $property->id],
    [
        'latitude' => $request->latitude,
        'longitude' => $request->longitude
    ]
);

        $data=Property::with('detailed_locations')->findOrFail($property_id);
    return response()->json([
        'message' => 'Property created with location',
        'data' => $data
    ]);
}
////////////////////////


public function delet_detailed_locations(Request $request,$property_id)
{


$property=Property::where('id',$property_id)->firstOrFail();
$property->detailed_locations()->delete();

        $data=Property::with('detailed_locations')->findOrFail($property_id);
    return response()->json([
        'message' => 'done',
        'data' => $data
    ]);
}
//////////////////////////////



public function nearby_properties(Request $request)
{
    $request->validate([
        'latitude'  => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $lat = $request->latitude;
    $lng = $request->longitude;
    $maxDistance = 1000;
    $properties = Property::with('detailed_locations')->get();

    $coordinates = collect();

    foreach ($properties as $property) {
   if ( $property->detailed_locations){

        $distance = Distance::distance($lat, $lng,$property->detailed_locations->latitude, $property->detailed_locations->longitude);

            if ($distance <= $maxDistance) {

                $coordinates->push([
                    'id'       => $property->id,
                    'latitude' => $property->detailed_locations->latitude,
                    'longitude'=> $property->detailed_locations->longitude,
                    'distance' => $distance
                ]);
            }
    }}
    $coordinates = $coordinates->sortBy('distance');

    return response()->json([
        'message' => 'Nearby properties retrieved successfully',
        'data' => $coordinates
    ]);
}



}
//   return response()->json("t");
