<?php

namespace App\Http\Controllers;

use App\Models\service;
use Illuminate\Http\Request;

class servicecontroller extends Controller
{

    public function index(){
        $service = service::all();
        return view('admin.service',compact('service'));
    }

    public function sumit(Request $request){
        $valid = $request->validate([
            'name'=>'required',
            'image'=>'nullable',
            'description'=>'required',
        ]);
        
         if ($request->hasFile('image')) {
            $path = $request->file('image')->store('service', 'public');
        }

        $valid['image'] = $path;
        $service = service::create($valid);
    }

    public function update(Request $request , string $id){
        $valid = $request->validate([
            'name'=>'required',
            'image'=>'nullable',
            'description'=>'required',
        ]);
        $service = service::findOrFail($id);

         if ($request->hasFile('image')) {
            if ($service->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($service->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($service->image);
            }
            $path = $request->file('image')->store('service', 'public');
        }
        $valid['image'] = $path;
        $service->update($valid);
    }

    public function edit(string $id){
        $service = service::findOrFail($id);
        return view('admin.service.serviceedit',compact('service'));
    }

    public function view(){
        return view('admin.service.servicecreate');
    }

      public function delete(string $id)
    {
        $service = service::findOrFail($id);
        $service->delete();
        return redirect()->route('blogs')->with('sucess');
    }
}

