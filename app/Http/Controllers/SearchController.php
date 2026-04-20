<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;
use App\Models\User;
use App\Models\Search;

class SearchController extends Controller
{
public function search(Request $request)
{
   $query = Property::query();

    if ($request->filled('type')) {
        $query->where('type', 'like', '%' . $request->type . '%');
    }

    if ($request->filled('location')) {
        $query->where('location', 'like', '%' . $request->location . '%');
    }

   if ($request->filled('price_min') && $request->filled('price_max')) {
        $query->whereBetween('price', [
            $request->price_min,
            $request->price_max
        ]);
    }

    if ($request->filled('area_min') && $request->filled('area_max')) {
        $query->whereBetween('area', [
            $request->area_min,
            $request->area_max
        ]);
    }

    $results = $query->orderBy('price', 'desc')->get();



$user_id=Auth()->id();

 $Search=Search::create([
    'user_id'=>$user_id,
    'type' =>  $request->input('type'),
    'location' => $request->input('location'),
    'price_max' => $request->input('price_max'),
    'price_min' => $request->input('price_min'),
    'area_max'  => $request->input('area_max'),
    'area_min'  => $request->input('area_min'),

 ]);

    return response()->json(['results' => $results]);
}


}

