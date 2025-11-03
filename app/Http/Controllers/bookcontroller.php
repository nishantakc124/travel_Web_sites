<?php

namespace App\Http\Controllers;

use App\Models\book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class bookcontroller extends Controller
{

    public function edit(Request $request){
        $valid = $request->validate([
            'fullname'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'city'=>'required',
            'person'=>'required',
            'checkIn'=>'required',
            'roomType'=>'required',
            'requests'=>'nullable'
        ]);
        $book = book::create($valid);
        return redirect()->route('/')->with('success', 'Booking created successfully!');
    }

    public function update(string $id , Request $request){
        $valid = $request->validate([
            'fullname'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'city'=>'required',
            'person'=>'required',
            'checkIn'=>'required',
            'roomType'=>'required',
            'requests'=>'nullable'
        ]);

        $book = book::findOrFail($id);
        $book->update($valid);
        return redirect()->route('booking')->with('success', 'Booking updated successfully!');

    }

    public function index(){
        $book = book::all();
        return view('admin.booking',compact('book'));
    }

    public function view(){
        return view('admin.book.bookcreate');
    }

    public function edits (string $id){
        $book = book::findOrFail($id);
        return view('admin.book.bookedit',compact('book'));
    }
}
