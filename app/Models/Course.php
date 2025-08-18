<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
        use HasFactory;
        protected $guarded = [
            'id',
        ];

  
        public function lessons()
        {
            return $this->hasMany(Lesson::class);
        }

     


        
        public function users()
        {
            return $this->belongsToMany(User::class, 'user_course', 'course_id', 'user_id');
        }


        public function isSubscribe()
        {
            
          if (!auth()->check()) {
            return false;
          }

          $user_id = auth()->user()->id;

          $user = $this->users()->find($user_id);

          if ($user) {
            return true;
          }

          return false;

        }
}
