<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;
use App\Models\User;
use App\Models\Messages;
 use App\Events\messageSent;
 use App\Notifications\ReceiveMessage;

//  use App\Events\MessageNotification;

class MessageController extends Controller
{
     public function send_message(Request $request,$property_id){

$request->validate([
    'content' => 'required|string',
]);

$receiver_id = Property::where('id', $property_id)->value('user_id');

$sender_id=Auth()->id();

 $message=Messages::create([
     'sender_id' => $sender_id,
       'receiver_id' =>$receiver_id,
        'property_id' => $property_id,
        'content' => $request->content,
 ]);

event(new messagesent($receiver_id, $request->content));

    $receiver = User::find($receiver_id);

        $receiver->notify(new ReceiveMessage($message));


  return response()->json([
           'success' => true,
            'data' =>  $message
        ]);
     }
/////////////////////////////
// //  return response()->json("t");
   public function show_chats(){
$sender_id=Auth()->id();
$receiver_ids = Messages::where('sender_id', $sender_id)
    ->distinct()
    ->pluck('receiver_id');
$receivers = User::whereIn('id', $receiver_ids)
    ->select('id', 'name')
    ->get();
  return response()->json([
           'success' => true,
            'data' => $receivers
        ]);
     }
     ////////////////////////
public function show_one_chat($receiver){
    $sender_id = Auth()->id();
    $receiver = intval(str_replace(['{', '}'], '', $receiver));
    $my_messages = Messages::where('sender_id', $sender_id)
              ->where('receiver_id', $receiver)
 ->select('content', 'created_at','is_read')
    ->orderBy('created_at', 'asc')
    ->get();
   $messages_to_me= Messages:: where('sender_id', $receiver)
              ->where('receiver_id', $sender_id)
    ->select('content', 'created_at','is_read')
    ->orderBy('created_at', 'asc')
    ->get();
     Messages:: where('sender_id', $receiver)
              ->where('receiver_id', $sender_id)->where('is_read', 0)
        ->update(['is_read' => 1]);
    return response()->json([
        'success' => true,
        'my_messages' => $my_messages,
        'messages_to_me'=>$messages_to_me,
    ]);
}
}


