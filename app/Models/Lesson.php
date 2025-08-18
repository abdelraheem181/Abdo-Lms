<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    
   protected $guarded = [
    'id',
   ];

    public function comments()
    {
        return $this->hasMany(Comment::class)->orderBy('created_at' , 'DESC');
    }

 
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

}
