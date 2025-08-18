@extends('website.layout')


@section('main')
<section class="courses">

      <h1 class="heading"> @lang("our courses") </h1>
   
      <div class="box-container">
      @foreach ($courses as $course)
      <div class="box">
            <div class="tutor">
               <img src="{{asset('images/pic-1.jpg')}}" class="image" alt="">
               <div class="info">
                  <h3> {{$course->teacher_name}} </h3>
                  <span> {{$course->created_at}} </span>
               </div>
            </div>
            <div class="thumb">
               <img src="{{ asset($course->cover_image) }}" alt="">
               <span>{{$course->lessons_count}} @lang("videos") </span>
            </div>
            <h3 class="title"> {{$course->title}} </h3>
            <a href="{{route('course.show', $course->id)}}" class="inline-btn"> @lang("view playlist")</a>
         </div>  
      @endforeach
      </div>
   
      <div class="more-btn">
         <a href="{{route('course.all')}}" class="inline-option-btn"> @lang("view all courses")</a>
      </div>
   
   </section>
@endsection

