<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
   public function index($id)
   {
    //$lesson = Lesson::findOrFail($id);
    
  
    $lesson = Lesson::withCount('comments')->with('comments')->findOrFail($id);

    $course = $lesson->course ;

    if ($course->lessons->first()->id != $lesson->id) {
      if (!$course->isSubscribe())
      {
          return view('website.course.subscribe' , compact('lesson'));
      }
    }

    return view('website.course.lesson' , compact('lesson'));
   }
}
