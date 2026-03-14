<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller {
    public function unread(){
        $contacts = Contact::where('status', 'unread')->paginate(10);

        return response()->json([
            "status"        => true,
            'unreadMessage' => $contacts
        ], 200);
    }

    public function read(){
        $contacts = Contact::where('status', 'read')->paginate(10);

        return response()->json([
            "status"      => true,
            'readMessage' => $contacts
        ], 200);
    }

    public function show($id){
        $message = Contact::findOrFail($id);

        return response()->json([
            "status"  => true,
            'message' => $message
        ], 200);
    }
}
