@extends('website.layout')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/subsucribe.css') }}">
@endpush

@section('main')
@if(Session::has('success'))
    <div class="alert alert-success" role="alert">
        {{ Session::get('success') }}
    </div>
@endif

<section class="playlist-details">


    <h1 class="heading">@lang("playlist details")</h1>

    <div class="row">

        <div class="column">
            <div class="thumb">
                <img src="{{ asset( $course->cover_image) }}" alt="">
                <span> {{ $course->lessons_count }}  @lang("videos") </span>
            </div>
        </div>
        <div class="column">
            <div class="tutor">
                <img src="{{ asset('images/pic-1.jpg') }}" class="image" alt="">
                <div>
                    <h3> {{ $course->teacher_name }} </h3>
                    <span> {{ $course->created_at }} </span>
                </div>
            </div>

            <div class="details">
                <h3> {{ $course->title }} </h3>
                <p> {!!$course->description!!} </p>
                @if(! $course->isSubscribe())
                    <a href="{{ route('buy.course', $course->id) }}" class="inline-btn">
                        @lang("Buy Course") | {{ $course->price }} @lang("USD")
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="playlist-videos">

    <h1 class="heading">@lang("playlist videos")</h1>

    <div class="box-container">

        @foreach($course->lessons as $lesson)


            @if($course->lessons->first()->id != $lesson->id)
                @if(! $course->isSubscribe())
                    <a class="box start-btn" href="javascript:void(0)">
                        <i class="fas fa-play"></i>
                        <img src="{{ asset($lesson->cover_image) }}" alt="">
                        <h3>
                            {{ $lesson->title }}
                             <i class="fa-solid fa-lock"></i>
                        </h3>
                    </a>

                  @else

                  <a class="box" href="{{route('lesson.index' , $lesson->id)}}">
                     <i class="fas fa-play"></i>
                     <img src="{{ asset($lesson->cover_image) }}" alt="">
                     <h3>
                         {{ $lesson->title }}
                     </h3>
                 </a>

                @endif

            @else

            <a class="box" href="{{route('lesson.index' , $lesson->id)}}">
               <i class="fas fa-play"></i>
               <img src="{{ asset($lesson->cover_image) }}" alt="">
               <h3>
                   {{ $lesson->title }}
               </h3>
           </a>

            @endif

        @endforeach
    </div>

</section>

@endsection

{{-- modal --}}
<div class="center modal-box">
    <div class="fas fa-times"></div>
    <div class="fas fa-cart-shopping icon1"></div>
    <header> @lang("Buy course to show lessons") </header>
    <p>
       @lang("Lorem ipsum dolor sit amet, consectetur adipisicing elit")
    </p>
    <form action="">
        <h4> {{$course->title}} </h4>
        <a href="{{ route('buy.course', $course->id) }}" class="inline-btn">
         @lang("Buy Course") | {{ $course->price }} @lang("USD")
     </a>
    </form>
    <div class="icons">
        <i class="fab fa-facebook-f"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-youtube"></i>
    </div>
</div>

{{-- modal --}}


@push('js')
    <script>
        $(document).ready(function () {
            $('.start-btn').click(function () {
                $('.modal-box').toggleClass("show-modal");
               //  $('.start-btn').toggleClass("show-modal");
            });
            $('.fa-times').click(function () {
                $('.modal-box').toggleClass("show-modal");
               //  $('.start-btn').toggleClass("show-modal");
            });
        });

    </script>
@endpush
