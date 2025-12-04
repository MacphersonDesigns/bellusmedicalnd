<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Models\ProductServiceCategory;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Blogs',
            'pageName' => 'Blogs',
            'showTableInfo' => false,
        ];

        $blogs = Blog::get();

        return view('admin.blogs.index', compact('blogs', 'pageData'));
        // return view('blogs.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pageData = (object)[
            'pageTabTitle' => 'Blogs',
            'pageName' => 'Blogs',
            'showTableInfo' => false,
        ];

        return view('admin.blogs.create', compact('pageData'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'description' => 'nullable|string',

        ]);


        $blogData =  Blog::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'description' => $request->description,
        ]);

        // Find the service by ID

        // Handle Media Uploads
        if ($request->hasFile('blog_image')) {
            $blogData->clearMediaCollection('blog_image');
            $blogData->addMedia($request->file('blog_image'))->toMediaCollection('blog_image');
        }


        return redirect()->back()->with('success', 'Blog Created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pageData = (object)[
            'pageTabTitle' => 'Edit Home Page',
            'pageName' => 'Edit Home Page',
            'showTableInfo' => false,
        ];

        $blog = Blog::find($id);
        return view('admin.blogs.edit', compact('blog', 'pageData'));
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Find blog
        $blog = Blog::findOrFail($id);

        // Update basic fields
        $blog->update([
            'title'            => $request->title,
            'slug'             => $request->slug,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'description'      => $request->description,
        ]);

        // Handle Media Uploads
        if ($request->hasFile('blog_image')) {
            $blog->clearMediaCollection('blog_image'); // Purana image delete
            $blog->addMedia($request->file('blog_image'))->toMediaCollection('blog_image');
        }

        return redirect()->back()->with('success', 'Blog updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $blog = Blog::find($id);
        $blog->delete();
        return redirect()->route('blogs.index')->with('success', __('Blog successfully deleted.'));
    }
}
