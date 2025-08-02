<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Parsedown;


class ManageBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();

        return view('admin.blogs.index', compact('blogs'));
    }

    // Blog default validator
    protected function validator(Request $request)
    {
        $request->validate([
            'name' => 'string|required',
            'author' => 'string|nullable',
            'data' => 'string'
        ]);
    }
    //Create blog


    public function create()
    {
        return view('admin.blogs.create');
    }


    public function store(Request $request)
    {
        $this->validator($request);

        Blog::create([
            'name' => $request->name,
            'author' => Auth::user()->email,
            'data' => $request->data ?? 'no entry',
        ]);
        return redirect()->route('admin.blogs.index')->with('success', 'blog created');
    }


    public function show($id)
    {
        $post = Blog::find($id);
        $parsedown = new Parsedown();
        $post->data = $parsedown->text($post->data); // Markdown'ı HTML'ye dönüştür
        return view('admin.blogs.show', compact('post'));
    }
    

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blogs.edit', compact('blog'));
    }
}
