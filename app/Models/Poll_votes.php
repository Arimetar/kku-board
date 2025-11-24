<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Poll_votes extends Model
{
    use HasFactory;
    protected $fillable = ['poll_id','option_id','user_id'];
    function poll(){
        return $this->hasOne(Polls::class, 'poll_id');
    }
    function pollOpt(){
        return $this->hasOne(Poll_options::class, 'poll_option');
    }
}
