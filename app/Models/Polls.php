<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Polls extends Model
{
    protected $fillable = ['poll_text','blog_id'];
    use HasFactory;
    use SoftDeletes;
    function blog(): BelongsTo
    {
        return $this->belongsTo(Blogs::class, 'blog_id');
    }
    public function poll_options(){
        return $this->hasMany(Poll_options::class);
    }
    

    

}
