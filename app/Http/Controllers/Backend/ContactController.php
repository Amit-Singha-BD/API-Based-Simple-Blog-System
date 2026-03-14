<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ContactController extends Controller {
    public function unread(){
        $contacts = Contact::where('status', 'unread')->paginate(10);
        $title = 'Unread Messages | ' . setting()->site_name;
        return view('Backend.Pages.Contacts-View', compact('contacts', 'title'));
    }

    public function read(){
        $contacts = Contact::where('status', 'read')->paginate(10);
        $title = 'Read Messages | ' . setting()->site_name;
        return view('Backend.Pages.Contacts-View', compact('contacts', 'title'));
    }

    public function show($id){
        $message = Contact::findOrFail($id);
        $title = 'Message View | ' . setting()->site_name;
        return view('Backend.Pages.Single-Message-View', compact('message', 'title'));
    }

    public function messageRead($id){
        try{
            $contact = Contact::findOrFail($id);
            $contact->update(['status' => 'read']);

            return redirect()->back()->with('success', 'Message marked as read successfully.');
        }
        catch(\Exception $e){
            Log::error('Message read update failed: '. $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
