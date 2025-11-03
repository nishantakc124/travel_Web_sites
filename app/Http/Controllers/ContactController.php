<?php

namespace App\Http\Controllers;

use App\Models\contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function index(){
        $contact = contact::all();
        return view('admin.contact',compact('contact'));
    }

    public function cre(){
        return view('admin.contact.contactcreate');
    }

    public function sumit(Request $request){
        $valid = $request->validate([
        'name'=>'required',
        'email'=>'required',
        'phone'=>'required',
        'message'=>'required',
        ]);

        contact::create($valid);
        return back();
    }

    public function update(Request $request, string $id){
         $valid = $request->validate([
        'name'=>'required',
        'email'=>'required',
        'phone'=>'required',
        'message'=>'required',
        ]);

        $contact = contact::findOrFail($id);
        $contact->update($valid);
        return redirect()->route('contact');
    }

    public function delete(string $id){
        $contact = contact::findOrFail($id);
        $contact->delete();
    }

    public function edits(string $id){
        $contact = contact::findOrFail($id);
        return view('admin.contact.contactedit',compact('contact'));
    }
}

