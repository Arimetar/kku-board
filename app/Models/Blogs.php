<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blogs extends Model
{
    protected $fillable = [
    'title', 'content', 'category', 'user_id', 'hidden_reason', 'admin_comment', // other fields
];

    use HasFactory;
    use SoftDeletes;
    function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function comments(){
        return $this->hasMany(Comments::class);
    }
    function cate_name(){
        return $this->belongsTo(Categories::class, 'category');
    }
    public function poll(){
        return $this->hasOne(Polls::class);
    }
    
    
}
