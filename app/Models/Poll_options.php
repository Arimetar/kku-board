<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Poll_options extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['option','poll_id'];

    public function poll(){
        return $this->belongsTo(Polls::class, 'poll_id');
    }
}
