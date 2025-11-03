<?php

namespace App\Http\Controllers;

use App\Models\destination;
use Illuminate\Http\Request;

class distinationcontroller extends Controller
{
    public function index(){
        $desti = destination::all();
        return view('admin.destination',compact('desti'));
    }

    public function view(){
        return view('admin.destination.destinationcreate');
    }

    public function sumit(Request $request){
        $valid = $request->validate([
            "name"=>"required",
            "slug"=>"required",
            "description"=>"required",
            "country"=>"required",
            "region"=>"required",
            "price"=>"required",
            "time"=>"required",
            "image"=>"required",
        ]);
         if ($request->hasFile('image')) {
            $path1 = $request->file('image')->store('destination', 'public');
        }
        $valid['image'] = $path1;
        destination::create($valid);
        return redirect()->back();
    }

    public function update(string $id , Request $request){
         $valid = $request->validate([
            "name"=>"required",
            "slug"=>"required",
            "description"=>"required",
            "country"=>"required",
            "region"=>"required",
            "image"=>"required",
        ]);

        $desti = destination::findOrFail($id);
        if ($request->hasFile('image')) {
            if($desti->image&& \Illuminate\Support\Facades\Storage::disk('public')->exists($desti->image)){
                \Illuminate\Support\Facades\Storage::disk('public')->delete($desti->image);
            }
            $path1 = $request->file('image')->store('destination', 'public');
        }
        $valid['image'] = $path1;
        $desti->update($valid);
    }

    public function del(string $id){
        $desti = destination::findOrFail($id);
        $desti->delete();
    }

    public function edit(string $id){
        $desti = destination::findOrFail($id);
        return view('admin.destination.destinationedit',compact('desti'));
    }
}
