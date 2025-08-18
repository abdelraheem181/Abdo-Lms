    <!-- Sidebar -->
    <ul class="pr-0 navbar-nav bg-gradient-secondary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <div class="">
            Abdo Lms
        </div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      {{-- {{ request()->is('admin/dashboard') ? 'active':'' }} --}}
      <li class="nav-item">
        <a class="nav-link text-right" href="{{route('dashboard')}}">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>الإحصائيات</span></a>
      </li>

      <!-- Nav Item - Pages Collapse Menu -->
      {{-- {{ request()->is('admin/category*') ? 'active' : ''}} --}}
      <li class="nav-item {{ request()->is('admin/courses*') ? 'active' : ''}}">
        <a class="nav-link text-right" href="{{route('courses.index')}}">
        <i class="fas fa-book-open"></i>
          <span>الكورسات</span>
        </a>
      </li>

      <!-- Nav Item - Utilities Collapse Menu -->
      {{-- {{ request()->is('admin/user*') ? 'active' : ''}} --}}
      <li class="nav-item {{ request()->is('admin/user*') ? 'active' : ''}}">
        <a class="nav-link text-right" href="{{route('user.index')}}">
            {{-- {{route('user.index')}} --}}
          <i class="fas fa-users"></i>
          <span>الطلاب</span>
        </a>
      </li>

      <!-- Nav Item - Posts Collapse Menu -->
      {{-- {{ request()->is('admin/posts*') ? 'active' : ''}} --}}
      <li class="nav-item {{ request()->is('admin/posts*') ? 'active' : ''}}">
        <a class="nav-link text-right" href="{{route('post.index')}}">
            {{-- {{route('posts.index')}} --}}
        <i class="fas fa-pen-fancy"></i>
          <span>المنشورات</span>
        </a>
      </li>

      <!-- Nav Item - Charts -->
      {{-- {{ request()->is('admin/role*') ? 'active' : ''}} --}}
      {{-- <li class="nav-item">
        <a class="nav-link text-right" href="#">
         
        <i class="fas fa-table"></i>
          <span>الدروس</span></a>
      </li> --}}

      <!-- Nav Item - Tables -->
      {{-- {{ request()->is('admin/permission') ? 'active' : ''}} --}}
      {{-- <li class="nav-item">
        <a class="nav-link text-right" href="#">
           
        <i class="fas fa-folder"></i>
          <span>الصلاحيات</span></a>
      </li> --}}
      {{-- {{ request()->is('admin/page*') ? 'active' : ''}} --}}
      {{-- <li class="nav-item">
        <a class="nav-link text-right" href="#">
            
        <i class="fas fa-file"></i>
          <span>الصفحات</span></a>
      </li> --}}

      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->