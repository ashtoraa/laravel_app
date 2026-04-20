<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DetailedLocations;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
Route::post('/add-property', [PropertyController::class, 'add_property']);
Route::get('/all_property', [PropertyController::class, 'all_property']);
Route::get('/show_Property/{id}', [PropertyController::class, 'show_Property']);
Route::get('/show_My_Property/{id}', [PropertyController::class, 'show_My_Property']);
Route::post('show_My_Property/show_Property/edit_property/{id}', [PropertyController::class, 'edit_property']);
Route::delete('/show_My_Property/show_Property/delete_Property/{id}', [PropertyController::class, 'delete_Property']);
Route::post('/show_My_Property/show_Property/edit_property_status/{id}', [PropertyController::class, 'edit_property_status']);
Route::post('/show_My_Property/show_Property/{id}/add_property_images', [PropertyController::class, 'add_property_images']);
Route::delete('/show_My_Property/show_Property/delete_property_image/{id}', [PropertyController::class, 'delete_property_image']);

});



Route::middleware('auth:sanctum')->group(function () {
 Route::post('/send_message/{property_id}', [MessageController::class, 'send_message']);
 Route::get('/show_chats', [MessageController::class, 'show_chats']);
  Route::get('/show_one_chat/{id}', [MessageController::class, 'show_one_chat']);
});



Route::middleware('auth:sanctum')->group(function () {
Route::get('/search', [SearchController::class, 'search']);
Route::get('/all_notifications', [NotificationController::class, 'all_notifications']);
Route::post('/show_My_Property/show_Property/{property_id}/add_detailed_locations', [DetailedLocations::class, 'add_detailed_locations']);
Route::delete('/show_My_Property/show_Property/{property_id}/delet_detailed_locations', [DetailedLocations::class, 'delet_detailed_locations']);

Route::post('/nearby-properties', [DetailedLocations::class, 'nearby_properties']);

});


