@extends('admin.theme.default')

@section('content')

<section class="playlist-details">


      <h1 class="heading">playlist details</h1>
   
      <div class="row">
   
         <div class="column">
            <div class="thumb">
               <img src="{{asset('images/thumb-1.png')}}" alt="">
               <span> {{$course->lessons_count}} videos</span>
            </div>
         </div>
         <div class="column">
            <div class="tutor">
               <img src="{{asset('images/pic-2.jpg')}}" alt="">
               <div>
                  <h3> {{$course->teacher_name}} </h3>
                  <span> {{$course->created_at}} </span>
               </div>
            </div>
      
            <div class="details">
               <h3> {{$course->title}} </h3>
               <p> {!! $course->description !!} </p>
               <a href="{{route('buy.course', $course->id)}}" class="inline-btn">Buy Course</a>
            </div>
         </div>
      </div>
   </section>

   <section class="playlist-videos">

      <h1 class="heading">playlist videos</h1>
   
      <div class="box-container">
      @foreach ($course->lessons as $lesson)
      <a class="box" href="{{route('lesson.index' , $lesson->id)}}">
            <i class="fas fa-play"></i>
            <img src="{{asset('images/post-1-1.png')}}" alt="">
            <h3> 
               {{$lesson->title}}

               @if ($course->lessons->first()->id != $lesson->id)
                   @if (! $course->isSubscribe())
                   <i class="fa-solid fa-lock"></i>
                   @endif
               @endif

             </h3>
         </a> 
      @endforeach
      </div>
   
   </section>


      
@endsection

