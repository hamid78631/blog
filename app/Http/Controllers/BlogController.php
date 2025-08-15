<?php

namespace App\Http\Controllers;
use App\Models\Post ; 
use App\Models\Tag ; 
use App\Models\User ; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Http\Requests\BlogFilterRequest;
use Illuminate\Support\Str;
use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\FormPostRequest;
use App\Models\Category ; 

class BlogController extends Controller
{

    public function create(){
        $post = new Post();
        $post->title ='Bonjour';
        return view('blog.create',[
            'post' => $post,  
            'categories' => Category::select('id' , 'name')->get()
        ]);
    }
    public function store(FormPostRequest $request) {
        $post = Post::create($request->validated());
        return redirect()->route('blog.show' , ['slug' => $post->slug , 'post' => $post->id])->with('success' ,"L'article a bien été sauvegardé");
    }

    public function edit(Post $post){
        return view('blog.edit',[
            'post' => $post , 
            'categories' => Category::select('id'  , 'name')->get(), 
            'tags' => Tag::select('id', 'name')->get()
        ]);
    }
    public function update(Post $post , FormPostRequest $request){
        $post->update($request->except('tags'));

    // Synchronisation des tags depuis le select multiple
        $tags = $request->input('tags', []); // récupère tableau ou []
        $post->tags()->sync($tags);
        
        return redirect()->route('blog.show' , ['slug' => $post->slug , 'post' => $post->id])
        ->with('success' ,"L'article a bien été modifié");
    }

    public function index(){  

       
        return view('blog.index' , ['posts' => Post::with('Category' , 'tags')->paginate(10)]);
        
    }

    public function show(string $slug, Post $post)
    {
        if($post->slug !== $slug ){
            return to_route('blog.show' , ['slug' =>$post->slug , 'id'=>$post->id]);
        }
        return view('blog.show', [
            'post' => $post
        ]);
    }
}