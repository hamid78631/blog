<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\support\Facades\Storage;
/**
 * @mixin IdeHelperPost
 */
class Post extends Model
{
    use HasFactory;
    protected $fillable =[
        'title',
        'slug',
        'content', 
        'category_id', 
        // 'tags',
        'image'
    ];

    public function category (){
        return $this->belongsTo(Category::class);
    }
    public function tags(){
        return $this->belongsToMany(Tag::class);
    }

    public function imageUrl():string {
        return Storage::disk('public')->url($this->image);
    }
}
