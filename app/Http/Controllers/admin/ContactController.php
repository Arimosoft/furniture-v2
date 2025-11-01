<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(){
        $data = Contact::first();
        return view('admin.contacts.index', [
            'data' => $data
        ]);
    }

    public function showContact($id){
        $dataShowContact = Contact::find($id);
        return view('admin.contacts.edit', [
            'dataShowContact' => $dataShowContact
        ]);
    }

    public function updateContact(ContactRequest $request, $id){
        $data = Contact::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->titleLocation = $request->titleLocation;
        $data->location = $request->location;
        $data->save();
        return redirect()->route('contacts.index')->with('success', 'تم تعديل البيانات بنجاح');
    }
}
