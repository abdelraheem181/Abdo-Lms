@extends('website.layout')

@section('main')

<section class="watch-video">

    <div class="video-container">
        <div class="video">
            <video src="{{ asset($lesson->video) }}" controls poster="{{ asset($lesson->cover_image) }}"
                id="video"></video>
        </div>
        <h3 class="title">{{ $lesson->title }}</h3>
        <div class="info">
            <p class="date"><i class="fas fa-calendar"></i><span>{{ $lesson->created_at }}</span></p>
            {{-- <p class="date"><i class="fas fa-heart"></i><span>44 likes</span></p> --}}
        </div>
        <div class="tutor">
            <img src="{{ asset('images/pic-2.jpg') }}" alt="">
            <div>
                <h3>{{ Auth::user()->name }}</h3>
                {{-- <span>developer</span> --}}
            </div>
        </div>
        <form action="" method="post" class="flex">
            <a href="playlist.html" class="inline-btn">@lang("view playlist")</a>
            {{-- <button><i class="far fa-heart"></i><span>like</span></button> --}}
        </form>
        <p class="description">
            {!!$lesson->description!!}
        </p>
    </div>
</section>

<section class="comments">

    <h3 class="heading">  {{ count($lesson->comments) }} @lang("comment")</h3>

    @if(Auth::check())
        <form action="{{ route('comment.store') }}" id="comments" method="POST" class="add-comment">
            @csrf
            <h3>@lang("add comments")</h3>
            <textarea name="comment" type="text" placeholder="enter your comment" required maxlength="1000" cols="30"
                rows="10"></textarea>
            <button type="submit" class="inline-btn">@lang("add Comment")</button>
            <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
        </form>
    @else
        <div class="alert alert-info mt-3" role="alert">
            @lang("You can add comment until login")
        </div>
        {{-- <a href="{{ route('login') }}" class="option-btn">login</a> --}}
    @endif


    <h1 class="heading"> @lang("user comments") </h1>

    <div class="box-container">
        @foreach($lesson->comments as $comment)
            <div class="box">
                <div class="user">
                    <img src="{{ asset('images/pic-1.jpg') }}" alt="">
                    <div>
                        <h3>{{ $comment->user->name }}</h3>
                        <span>{{ $comment->created_at->format('m j o') }}</span>
                    </div>
                </div>
                <div class="comment-box">{{ $comment->comment }}</div>
                @can('update',$comment)
                    <a href="/comments/{{ $comment->id }}/edit" class="inline-option-btn"></a>
                @endcan
                <!-- <input type="submit" value="edit comment" name="edit_comment" class="inline-option-btn"> -->

                @auth

                    @if($comment->user->id == Auth::user()->id )
                        <form action="{{ route('comment.destroy', $comment->id) }}"
                            method="POST" class="flex-btn">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="float-left" style="background-color: white;border: none;"
                                onclick="return confirm('Are you sure you want to delete this Comment?')"><i
                                    class="far fa-trash-alt text-danger fa-lg"></i></button>
                        </form>

                    @endif

                @endauth

            </div>


        @endforeach
    </div>

</section>

@endsection
