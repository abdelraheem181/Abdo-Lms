@extends('website.layout')

@section('main')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/subsucribe.css') }}">
@endpush


<div class="start-btn">
    <a href="#">View Modal</a>
</div>

<div class="center modal-box">
    <div class="fas fa-times"></div>
    <div class="fas fa-envelope icon1"></div>
    <header>Subscribe for Updates</header>
    <p>
        Lorem ipsum dolor sit amet, consectetur adipisicing elit.
    </p>
    <form action="">
        <div class="fas fa-envelope icon2"></div>
        <input type="email" required placeholder="abc@example.com">
        <button>Subscribe</button>
    </form>
    <div class="icons">
        <i class="fab fa-facebook-f"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-youtube"></i>
    </div>
    <div class="credit">Made with <span style="color:#9867c5;font-size:20px;">❤</span> by <a
            href="https://www.learningrobo.com/">Learning Robo</a></div>
</div>

@push('js')
    <script>
      $(document).ready(function(){
           $('.start-btn').click(function(){
             $('.modal-box').toggleClass("show-modal");
             $('.start-btn').toggleClass("show-modal");
           });
           $('.fa-times').click(function(){
             $('.modal-box').toggleClass("show-modal");
             $('.start-btn').toggleClass("show-modal");
           });
         });
    </script>
@endpush

@endsection
