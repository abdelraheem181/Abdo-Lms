@extends('admin.theme.default')

@section('title')
         المنشورات
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa fa-table"></i>  المنشورات
                <div class="text-left">
                    <a href="{{route('post.create')}}">
                        <button type="submit" class="btn btn-dark">اضافة منشور </button>
                    </a>
                </div>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>الرقم</th>
                                <th>العنوان</th>
                                <th>المحتوى</th>
                                <th>الكاتب</th>
                                <th>تعديل</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                                <tr>
                                    <td>{{ $post->id }}</td>
                                    <td>{{ $post->title }}</td>
                                    <td>{!! \Illuminate\Support\Str::limit($post->description,100) !!}</td>
                                    <td>{{ $post->user->name }}</td>
                                    <td>
                                      <form method="GET" action="{{ route('post.edit', $post->id) }}">
                                          @csrf
                                          @method('PATCH')
                                          <button type="submit" class="float-left" style="background-color: white;border: none;"><i class="far fa-edit text-success fa-lg"></i></button>
                                      </form>
                                    </td>
                                    <td>
                                      <form method="POST" action="{{ route('post.destroy', $post->id) }}" onsubmit="return confirm('هل أنت متأكد أنك تريد حذف المنشور هذا؟')">
                                          @csrf
                                          @method('DELETE')
                                          <button type="submit" class="float-left" style="background-color: white;border: none;"><i class="far fa-trash-alt text-danger fa-lg"></i></button>
                                      </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                      
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection