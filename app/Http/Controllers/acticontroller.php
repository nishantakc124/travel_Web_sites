<?php

namespace App\Http\Controllers;

use App\Models\act;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class acticontroller extends Controller
{
     public function index(){
        $act = act::all();
        return view('admin.act',compact('act'));
    }

    public function sumit(Request $request){
        $valid = $request->validate([
            'name'=>'required',
            'image'=>'nullable',
            'description'=>'required',
        ]);
        
         if ($request->hasFile('image')) {
            $path = $request->file('image')->store('act', 'public');
        }

        $valid['image'] = $path;
        $act = act::create($valid);
        return Redirect()->back();
    }

    public function update(Request $request , string $id){
        $valid = $request->validate([
            'name'=>'required',
            'image'=>'nullable',
            'description'=>'required',
        ]);
        $act = act::findOrFail($id);

         if ($request->hasFile('image')) {
            if ($act->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($act->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($act->image);
            }
            $path = $request->file('image')->store('service', 'public');
        }
        $valid['image'] = $path;
        $act->update($valid);
    }

    public function edit(string $id){
        $act = act::findOrFail($id);
        return view('admin.activities.actedit',compact('act'));
    }

    public function view(){
        return view('admin.activities.actcreate');
    }

      public function delete(string $id)
    {
        $act = act::findOrFail($id);
        $act->delete();
        return redirect()->route('dashboard')->with('sucess');
    }
}
