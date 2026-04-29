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
use Illuminate\Support\Facades\Auth ; 
use Illuminate\Support\Arr ; 
use Illuminate\Support\Facades\Storage ; 

class BlogController extends Controller
{

    public function create(){
        $post = new Post();
        return view('blog.create',[
            'post'       => $post,
            'categories' => Category::select('id','name')->get(),
            'tags'       => Tag::select('id','name')->get(),
        ]);
    }

    public function destroy(Post $post){
        if($post->image){
            Storage::disk('public')->delete($post->image);
        }
        $post->tags()->detach();
        $post->delete();
        return redirect()->route('blog.index')->with('success', "L'article a bien été supprimé.");
    }
    public function store(FormPostRequest $request) {
        $post = Post::create($this->extractData(new Post() , $request));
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
        
        $post->update(Arr::except($this->extractData($post , $request), ['tags']));
        $tags = $request->input('tags', []); // récupère tableau ou []
        $post->tags()->sync($tags);
        
        return redirect()->route('blog.show' , ['slug' => $post->slug , 'post' => $post->id])
        ->with('success' ,"L'article a bien été modifié");
    }

    private function extractData(Post $post , FormPostRequest $request) :array {
        $data = $request->validated();
        $image = $request->file('image');
        /** @var UploadedFile|null image */

        if($image === null || $image->getError()){
            return $data ;
        }
        
        if($post->image){
            Storage::disk('public')->delete($post->image);
        }
        $data['image'] = $image->store('blog' , 'public');
        
        return $data ;
     
    }

    public function index(){
        return view('blog.index', ['posts' => Post::with('category','tags')->latest()->paginate(9)]);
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