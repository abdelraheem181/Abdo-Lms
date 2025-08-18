@extends('website.layout')

@section('main')
<section class="playlist-details">


    <h1 class="heading">@lang("playlist posts")</h1>
 

    @foreach($posts as $post)
        <div class="row">
            <div class="column">
                <div class="tutor">
                    <img src="{{ asset('images/pic-2.jpg') }}" alt="">
                    <div>
                        <h3> {{ $post->user->name }} </h3>
                        <span> {{ $post->created_at }} </span>
                    </div>
                </div>

                <div class="details">
                    <h3> {{ $post->title }} </h3>
                    <p> {!! Str::limit($post->description ,200) !!} </p>
                  
                </div>
            </div>
          <hr style="border: 0.5px solid rgb(53, 48, 48); width: 100%">
        </div>
     
    @endforeach

</section>
@endsection
