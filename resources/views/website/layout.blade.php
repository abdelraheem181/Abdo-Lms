<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="{{asset('css/style.css')}}">

   @stack('css')

</head>
<body @class(['', 'padding' => Auth::check()]) @if(app()->getLocale()=='ar') dir="rtl"  @endif  >

<header class="header">
   
   <section class="flex">

      <a href="{{route('course.index')}}" class="logo"> Abdo-Edu </a>

      <form action="{{ route('search')  }}" method="post" class="search-form">
         @csrf
         <input type="search" name="keyword" required placeholder="search courses..." maxlength="100">
         <button type="submit" class="fas fa-search"></button>
      </form>

      <div class="icons">

         @if (app()->getLocale()=='en')
            <div id="menu-btn" class="fas fa-">
               <a href="{{route('change.lang','ar')}}"> ar </a>
             </div>
         @else
         <div id="menu-btn" class="fas fa-">
            <a href="{{route('change.lang','en')}}"> en </a>
          </div>
         @endif

         
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <div id="toggle-btn" class="fas fa-sun">
         </div>
        
      </div>

      <div class="profile"  @if(app()->getLocale()=='ar') style="left:2rem; right:unset"  @endif  >
            @guest
            <div class="flex-btn" >
               <a href="{{ route('login') }}" class="option-btn"> @lang("login") </a>
               <a href="{{ route('register') }}" class="option-btn"> @lang("register") </a>
            </div> 


            @else
            <img src="{{asset('images/pic-1.jpg')}}" class="image" alt="">
            <h3 class="name">{{ Auth::user()->name }}</h3>
            <p class="role"> {{ Auth::user()->role }}  </p>
            {{-- <a href="profile.html" class="btn">view profile</a> --}}
               <form method="POST" action="{{ route('logout') }}" x-data>
                  @csrf
                  <button type="submit" class="option-btn"> @lang("logout")</button>
            </form>
            <div>
               @if ( Auth::user()->role == 'admin')
               <a href="{{ route('dashboard') }}" class="option-btn">@lang("dashboard")</a> 
               @endif
            
            </div>
            @endguest
      </div>

   </section>

</header>


@auth

<div class="side-bar">

   <div id="close-btn">
      <i class="fas fa-times"></i>
   </div>

   <div class="profile">
      <img src="{{asset('images/pic-1.jpg')}}" class="image" alt="">
      <h3 class="name"> {{ Auth::user()->name }} </h3>
      <p class="role"> {{ Auth::user()->role }} </p>
      {{-- <a href="profile.html" class="btn">view profile</a> --}}
   </div>

   <nav class="navbar">
      {{-- <a href="home.html"><i class="fas fa-home"></i><span>home</span></a> --}}
      <a href="{{route('about')}}"><i class="fas fa-question"></i><span>@lang("about")</span></a>
      <a href="{{route('course.index')}}"><i class="fas fa-graduation-cap"></i><span>@lang("Courses")</span></a>
      <a href="{{route('posts.index')}}"><i class="fas fa-chalkboard-user"></i><span>@lang("Posts")</span></a>
      {{-- <a href="contact.html"><i class="fas fa-headset"></i><span>contact us</span></a> --}}
   </nav>

</div>

@endauth




<main>
      @yield('main')
</main>




<footer class="footer">

   &copy; copyright @ 2024 by <span>mr. Abdelraheem</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="{{asset('js/script.js')}}"></script>

<script src="https://code.jquery.com/jquery-3.4.1.js"></script>

@stack('js')

</body>
</html>