<?php

namespace App\Http\Controllers;

use App\Models\blogs;
use Illuminate\Http\Request;

class blogscontroller extends Controller
{
    public function index()
    {
        $blogs = blogs::all();
        return view('admin.blog', compact('blogs'));
    }

    public function view()
    {
        return view('admin.blogs.blogscreate');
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
        ]);
        // $path1 = $request->file('image')->storeAs('blogs', 'public');
        if ($request->hasFile('featured_image_1')) {
            $path = $request->file('featured_image_1')->store('blogs', 'public');
        }

        $valid['featured_image_1'] = $path;
        blogs::create($valid);
        return redirect()->route('blog');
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

        ]);

        $blogs = blogs::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($blogs->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($blogs->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($blogs->image);
            }
            $path = $request->file('featured_image_1')->store('blogs', 'public');
        }
        $valid['featured_image_1'] = $path;

        $blogs->update($valid);
        return redirect()->route('blogs');
    }

    public function delete(string $id)
    {
        $blogs = blogs::findOrFail($id);
        $blogs->delete();
        return redirect()->route('blogs')->with('sucess');
    }

    public function edits(string $id)
    {
        $blogs = blogs::findOrFail($id);
        return view('admin.blogs.blogsedit', compact('blogs'));
    }
}
