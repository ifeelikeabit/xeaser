<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Blog;
use App\Models\User;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;

use function PHPUnit\Framework\isNull;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();
        $authors = User::all();

        return view('blog.index', compact('blogs','authors'));
    }

    public function dashboard()
    {
        $useremail = Auth::User()->email;

        $blogs = Blog::where('author', $useremail)->get(['name', 'id', 'author', 'created_at', 'updated_at']);

        return view('blog.dashboard', compact( 'blogs'));
    }


    public function getAuthor($author)
    {
        $user = User::where('email', $author)->first();


        $blogs = Blog::where('author', $author)->get(['name', 'id', 'author', 'created_at', 'updated_at']);

        if ($user && $blogs->isNotEmpty()) {

            return view('blog.author', compact('user', 'blogs'));
        } else {

            return response()->json(['message' => 'Author not found'], 404);
        }
    }
    public function create()
    {
        return view('blog.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'string|required',
            'author' => 'string|nullable',
            'data' => 'string'
        ]);
        Blog::create([
            'name' => $request->name,
            'author' => Auth::user()->email,
            'data' => $request->data ?? 'no entry',
        ]);
        return redirect()->route('blog.index')->with('success', 'blog created');
    }


    public function get($author, $id)
    {

        $blog = Blog::where('author', $author)->where('id', $id)->first();
        if ($blog) {

            return view('blog.show', compact('blog'));
        } else {

            return response()->json(['message' => 'Blog not found'], 404);
        }
    }
    public function edit(Request $req)
    {
        $blog = Blog::findOrFail($req->id);
        return view('blog.edit', compact('blog'));
    }

    public function save(Request $request)
    {

        Blog::findOrFail($request->id)->update([
            'name' => $request->name,
            'data' => $request->data,
        ]);
        
        return redirect()->route('blog.dashboard')->with('success', 'update success');
    }


    public function profile()
    {
        $user = Auth::User();
        return view('blog.profile', compact('user'));
    }

    public function delete(Request $request)
{

    if($request->author == null || $request->id == null) {
        return redirect()->route('blog.index')->with('error', 'Invalid data provided');
    }
    $blog = Blog::findOrFail($request->id);
    $blog->delete();
    return redirect()->back()->with('success', 'Delete success');
}

}
