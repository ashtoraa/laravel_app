<?php

namespace App\Http\Controllers;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
// use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use App\Models\Search;

use App\Notifications\PropertyMatched;

class PropertyController extends Controller
{
     public function all_property(){

    $properties=Property::all();
    return response()->json([
            'success' => true,
            'data' => $properties
        ]);
     }

/////////////////////////
public function add_property(Request $request){

 $request->validate([
 'type' => [
        'required',
        'string',
        Rule::in(['بيت', 'محل', 'أرض', 'شقة', 'فيلا']),
    ],
    'location' => 'required|string',
    'price' => 'required|numeric|min:0',
    'badroom' => 'nullable|integer|min:0',
    'bathroom' => 'nullable|integer|min:0',
    'area' => 'required|numeric|min:0',
    'status' => [
        'required',
        'string',
        Rule::in(['متاح', 'مؤجر', 'مباع']),
    ],
    ]);

$user_id=Auth()->id();

 $property=Property::create([
    'type' => $request->type,
    'location' => $request->location,
    'price' => $request->price ,
    'badroom' => $request->badroom,
    'bathroom' => $request->bathroom,
    'area' => $request->area,
    'status' => $request->status,
  'user_id'=>$user_id,
 ]);


$searches = Search::where('type', 'LIKE', '%' . $property->type . '%')
     ->where(function ($q) use ($property) {
        $q->whereRaw('LOCATE(location, ?) ', [$property->location]);
    })
    ->where('price_min', '<=', $property->price)
    ->where('price_max', '>=', $property->price)
    ->where('area_min', '<=', $property->area)
    ->where('area_max', '>=', $property->area)
->get();
$notifiedUsers = [];
 foreach ($searches as $item) {
    if ($item->user_id != $user_id) {
    if (!in_array($item->user_id, $notifiedUsers)) {
    $notifiedUsers[] = $item->user_id;
    $user = User::find($item->user_id);
       if ($user) {
        $user->notify(new PropertyMatched($property));
    }
}}}

    return response()->json([
           'success' => true,
            'data' =>  $property

        ]);
     }
//////////////////////////////
 public function show_Property(string $id)
    {
       $property = Property::with(['images','detailed_locations'])->findOrFail($id);



  return response()->json([
            'success' => true,
            'data' => $property
        ]);

}

///////////////////

public function edit_property(Request $request,string $id){

 $request->validate([
 'type' => [
        'required',
        'string',
        Rule::in(['بيت', 'محل', 'أرض', 'شقة', 'فيلا']),
    ],
    'location' => 'required|string',
    'price' => 'required|numeric|min:0',
    'badroom' => 'nullable|integer|min:0',
    'bathroom' => 'nullable|integer|min:0',
    'area' => 'required|numeric|min:0',
    'status' => [
        'required',
        'string',
        Rule::in(['متاح', 'مؤجر', 'مباع']),
    ],
    ]);

$user_id=Auth()->id();
$property = Property::findOrFail($id);
$property->update([  'type' => $request->type,
    'location' => $request->location,
    'price' => $request->price ,
    'badroom' => $request->badroom,
    'bathroom' => $request->bathroom,
    'area' => $request->area,
    'status' => $request->status,
  'user_id'=>$user_id,
]);

    return response()->json([
            'success' => true,
             'data' => $property,
        ]);
     }
//////////////////////////
 public function delete_Property(string $id)
    {
       $property = Property::findOrFail($id);
       foreach ($property->images as $image) {
    Storage::disk('public')->delete($image->image_path);}
   $property->delete();


return response()->json([
            'success' => true,
            'message' => 'تم حذف العقار بنجاح!'
        ]);

    }
//////////////////////////
public function edit_property_status(Request $request,string $id){

 $request->validate([
    'status' => [
        'required',
        'string',
        Rule::in(['متاح', 'مؤجر', 'مباع']),
    ],
]);
$property = Property::findOrFail($id);
$property->update(['status' => $request->status]);


return response()->json([
    'success' => true,
    'message' => 'تم تحديث حالة العقار بنجاح!',
    'data' => $property
]);

    }
    ///////////////////////////
public function add_property_images(Request $request, $id)
{

    $property = Property::findOrFail($id);

  $request->validate([
        'images.*' => 'required|image|mimes:jpg,jpeg,png|max:4096'
    ]);

    foreach ($request->file('images') as $image) {
        $path = $image->store('properties', 'public');
        $property->images()->create([
            'image_path' => $path,
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'تم رفع الصور بنجاح',
    ]);
}

///////////////////////
public function delete_property_image( $id)
    {
$image = Image::findOrFail($id);
Storage::disk('public')->delete($image->image_path);


        $image->delete();

             return response()->json([
            'success' => true,
            'message' => 'تم حذف الصورة بنجاح!'
        ]);

    }


 public function show_My_Property( $id)
    {

  $properties = Property::where('user_id', $id)->get();
  return response()->json([
            'success' => true,
            'data' => $properties
        ]);

}
// return response()->json("t");

}

    // $matches = Search::query();

    // // مطابقة حسب النوع إذا موجود
    // if ($property->type) {
    //     $matches->where('type', 'LIKE', '%' . $property->type . '%');
    // }

    // // مطابقة حسب الموقع
    // if ($property->location) {
    //     $matches->orWhere('location', 'LIKE', '%' . $property->location . '%');
    // }

    // // مطابقة حسب السعر
    // $matches->orWhere(function ($q) use ($property) {
    //     $price = $property->price;
    //     $min = $price * 0.75;
    //     $q->whereBetween('price', [$min, $price]);
    // });

    // // مطابقة حسب المساحة
    // $matches->orWhere(function ($q) use ($property) {
    //     $area = $property->area;
    //     $min = $area * 0.8;
    //     $q->whereBetween('area', [$min, $area]);
    // });

    // $searches = $matches->get();
    ////////////
// $propertyMainLocation = explode(' ', $property->location)[0];

// $searches = Search::where('location', 'LIKE', '%' . $propertyMainLocation . '%')
//     ->where('price_min', '<=', $property->price)
//     ->where('price_max', '>=', $property->price)
//     ->where('area_min', '<=', $property->area)
//     ->where('area_max', '>=', $property->area)
//     ->where('user_id', '!=', $user_id)
//     ->get();
