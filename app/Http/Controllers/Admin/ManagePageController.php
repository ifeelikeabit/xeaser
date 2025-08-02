<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Facades\Validator;


class ManagePageController extends Controller
{
    public function index()
    {
        $pages = Page::all();
        return view('admin.pages.index', compact('pages'));
    }
    public function render($slug)
    {
        $page = Page::where('slug', $slug)->first(['content', 'slug']);
        if(!$page) return view('alert');
        return view('admin.pages.render', compact('page'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }
    public function store(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'slug' => 'unique:pages,slug|required'
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $value = $req->content ? $req->content : 'boş';

        Page::create([
            'slug' => $req->slug,
            'content' => $value

        ]);
        return redirect()->route(route: 'admin.pages.index')->with('success', 'Page create success');
    }


    public function edit(Request $req)
    {
        $page = Page::findOrFail($req->id);
        return view('admin.pages.edit', compact('page'));
    }
    public function save(Request $req)
    {
        Page::findOrFail($req->id)->update([
            'slug' => $req->slug,
            'content' => $req->content,
        ]);
        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully');
    }

    public function delete(Request $req)
    {
        Page::findOrFail($req->id)->delete();
        return redirect()->back()->with('success', 'Page delete success');
    }
}
