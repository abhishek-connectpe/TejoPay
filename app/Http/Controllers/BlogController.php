<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogController extends Controller
{
    /**
     * Display a listing of the blog posts
     */
    public function index(Request $request)
    {
        $query = DB::table('blog_posts')->orderBy('created_at', 'desc');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $posts = $query->paginate(15);

        return view('admin.blog.index', [
            'posts' => $posts,
            'page_title' => 'Manage Blog Posts'
        ]);
    }

    /**
     * Show form to create a new blog post
     */
    public function create()
    {
        return view('admin.blog.create', [
            'page_title' => 'Add Blog Post'
        ]);
    }

    /**
     * Store a newly created blog post
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:published,draft,scheduled',
            'featured_image' => 'nullable|image|max:2048',
            'excerpt' => 'nullable|max:500',
        ]);

        $slug = Str::slug($request->title);
        $uniqueSlug = $slug;
        $counter = 1;
        
        while (DB::table('blog_posts')->where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = $slug . '-' . $counter++;
        }

        $publishedAt = ($request->status == 'scheduled' && $request->has('published_at'))
            ? Carbon::parse($request->published_at)
            : (($request->status == 'published') ? Carbon::now() : null);

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $imagePath = 'blog/featured/' . $filename;
            $image->move(public_path('blog/featured'), $filename);
        }

        DB::table('blog_posts')->insert([
            'title' => $request->title,
            'slug' => $uniqueSlug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'user_id' => Auth::id(),
            'status' => $request->status,
            'published_at' => $publishedAt,
            'featured_image' => $imagePath,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post created successfully');
    }

    /**
     * Show form to edit a blog post
     */
  public function edit($id)
{
    $post = DB::table('blog_posts')->where('id', $id)->first();

    if (!$post) {
        return response()->json(['error' => 'Post not found'], 404);
    }

    return response()->json(['response' => $post]);
}


    /**
     * Update the blog post
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'status' => 'required|in:published,draft,scheduled',
            'featured_image' => 'nullable|image|max:2048',
            'excerpt' => 'nullable|max:500',
        ]);

        $post = DB::table('blog_posts')->where('id', $id)->first();
        
        if (!$post) {
            return redirect()->route('admin.blog.index')->with('error', 'Blog post not found');
        }

        $slug = Str::slug($request->title);
        $uniqueSlug = $slug;
        $counter = 1;
        
        while (DB::table('blog_posts')->where('slug', $uniqueSlug)->where('id', '!=', $id)->exists()) {
            $uniqueSlug = $slug . '-' . $counter++;
        }

        $publishedAt = ($request->status == 'scheduled' && $request->has('published_at'))
            ? Carbon::parse($request->published_at)
            : (($request->status == 'published' && !$post->published_at) ? Carbon::now() : $post->published_at);

        $imagePath = $post->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($post->featured_image && file_exists(public_path($post->featured_image))) {
                unlink(public_path($post->featured_image)); // Delete old image
            }
            $image = $request->file('featured_image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $imagePath = 'blog/featured/' . $filename;
            $image->move(public_path('blog/featured'), $filename);
        }

        DB::table('blog_posts')->where('id', $id)->update([
            'title' => $request->title,
            'slug' => $uniqueSlug,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'status' => $request->status,
            'published_at' => $publishedAt,
            'featured_image' => $imagePath,
            'updated_at' => now()
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated successfully');
    }

    /**
     * Delete a blog post
     */
    public function destroy($id)
    {
        $post = DB::table('blog_posts')->where('id', $id)->first();
        
        if (!$post) {
            return redirect()->route('admin.blog.index')->with('error', 'Blog post not found');
        }

        if ($post->featured_image && file_exists(public_path($post->featured_image))) {
            unlink(public_path($post->featured_image));
        }
        
        DB::table('blog_posts')->where('id', $id)->delete();
        
        return redirect()->route('admin.blog.index')->with('success', 'Blog post deleted successfully');
    }
    
      public function getPosts()
    {
        try {
            // Get all blog posts ordered by date descending (newest first)
            $posts = DB::table('blog_posts')
                ->select(
                    'id',
                    'title',
                    'content',
                    'excerpt',
                    
                   
                    'featured_image as authorImage',
                  
                    
                    'published_at as date',
                    DB::raw("CONCAT('/blog/', slug) as url")
                  
                )
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Transform the content field to limit its size in the response
           
            
            return response()->json($posts);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch blog posts',
                'message' => $e->getMessage()
            ], 500);
        }
    }
      public function getPostsid($id)
    {
        try {
            // Get all blog posts ordered by date descending (newest first)
            $posts = DB::table('blog_posts')->where('id' , $id)
                ->select(
                    'id',
                    'title',
                    'content',
                    'excerpt',
                    
                   
                    'featured_image as authorImage',
                  
                    
                    'published_at as date',
                    DB::raw("CONCAT('/blog/', slug) as url")
                  
                )
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Transform the content field to limit its size in the response
           
            
            return response()->json($posts);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch blog posts',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
