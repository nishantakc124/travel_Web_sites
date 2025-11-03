<?php

namespace App\Http\Controllers;

use App\Models\tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class tourcontroller extends Controller
{
    public function index()
    {
        $tour = tour::all();
        return view('admin.tour', compact('tour'));
    }

    public function view()
    {
        return view('admin.tour.tourcreate');
    }

    public function edit(Request $request)
    {
        $valid = $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'featured_image_1' => 'required',
            'status' => 'required',
            'slug' => 'required',
            'published' => 'required',
            'people'=>'required',
            'time'=>'required',
        ]);
        // $path1 = $request->file('image')->storeAs('blogs', 'public');
        if ($request->hasFile('featured_image_1')) {
            $path = $request->file('featured_image_1')->store('tour', 'public');
        }

        $valid['featured_image_1'] = $path;
        tour::create($valid);
        return Redirect()->back();
    }

    public function update(Request $request, string $id)
    {
        $valid = $request->validate([
            'title' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'featured_image_1' => 'required',
            'status' => 'required',
            'slug' => 'required',
            'published' => 'required',
            'people'=>'required',
            'time'=>'required',

        ]);

        $tour = tour::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($tour->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($tour->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($tour->image);
            }
            $path = $request->file('featured_image_1')->store('tour', 'public');
        }
        $valid['featured_image_1'] = $path;

        $tour->update($valid);
        return redirect()->back();
    }

    public function delete(string $id)
    {
        $tour = tour::findOrFail($id);
        $tour->delete();
        return redirect()->back()->with('sucess');
    }

    public function edits(string $id)
    {
        $tour = tour::findOrFail($id);
        return view('admin.tour.touredit', compact('tour'));
    }
}
