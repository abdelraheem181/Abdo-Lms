@extends('admin.theme.default')

@section('title')
الكورسات
@endsection

@section('content')
<div class="container-fluid">
    @if($errors->any())
    {{ implode('', $errors->all('<div>:message</div>')) }}
@endif
    <div class="card mb-3">
        <div class="card-header">
            <i class="fa fa-table"></i> الكورسات
            <div class="text-left">
                <a href="{{ route('courses.create') }}">
                    <button type="submit" class="btn btn-dark"> اضافة كورس  </button>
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
                            <th>الاستاذ</th>
                            <th>السعر</th>
                            <th>تعديل</th>
                            <th>حذف</th>
                            <th>اضافة درس</th>
                            <th>عرض الدروس</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr>
                                <td>{{ $course->id }}</td>
                                <td>{{ $course->title }}</td>
                                <td>{!! \Illuminate\Support\Str::limit($course->description,100) !!}</td>
                                <td>{{ $course->teacher_name }}</td>
                                <td>{{ $course->price }}</td>
                                <td>
                                    <form method="GET"
                                        action="{{ route('courses.edit', $course->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="float-left"
                                            style="background-color: white;border: none;"><i
                                                class="far fa-edit text-success fa-lg"></i></button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST"
                                        action="{{ route('courses.destroy', $course->id) }}"
                                        onsubmit="return confirm('هل أنت متأكد أنك تريد حذف المنشور هذا؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="float-left"
                                            style="background-color: white;border: none;"><i
                                                class="far fa-trash-alt text-danger fa-lg"></i></button>
                                    </form>
                                </td>
                                <td>
                                    {{-- <a href="{{route('courses.show', $course->id) }}"
                                    class="float-left" style="background-color: white;border: none;"><i
                                        class="fa fa-eye" aria-hidden="true"></i></a> --}}

                                    <button type="button" class="btn btn-outline-dark my-3" data-bs-toggle="modal" 
                                        data-bs-target="#exampleModal{{ $course->id }}">
                                        +
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModal{{ $course->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"> اضافة درس </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="col-md-12 bg-white py-3">
                                                        <form method="POST"
                                                            action="{{ route('lessons.store') }}"
                                                            enctype="multipart/form-data">
                                                            @csrf
                                                            <input type="hidden" name="course_id" value="{{$course->id}}">
                                                            <label for="title" class="mb-2">عنوان الدرس</label>
                                                            <div class="input-group mb-3">
                                                                <input type="text" id="title"
                                                                    class="form-control @error('title') is-invalid @enderror"
                                                                    name="title" placeholder="حدد عنوان الدرس"
                                                                    value="{{ old('title') }}">
                                                                @error('title')
                                                                    <span class="invalid-feedback">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>

                                                            <label for="editor" class="mb-2"> وصف الدرس</label>
                                                            <div class="input-group">
                                                                <textarea id="editor"
                                                                    class="form-control  @error('description') is-invalid @enderror"
                                                                    name="description"
                                                                    cols="3"
                                                                    rows="3">
                                                                    {{ old('description') }}
                                                                </textarea>
                                                                @error('description')
                                                                    <span class="invalid-feedback">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>

                                                            <div class="input-group my-3 file-area">
                                                                <label for="image" class="mb-2">اضافة صورة الغلاف </label>
                                                                <input type="file" id="image" accept="image/*"
                                                                     name="cover_image">
                                                            </div>
                                                            <hr>
                                                            <div class="input-group my-3 file-area">
                                                                <label for="video" class="mb-2"> اضافة فيديو </label>
                                                                <input type="file" id="video" accept="video/*"
                                                                     name="video">
                                                            </div>
                                                            <button type="submit"
                                                                class="btn btn-outline-dark my-3">اضافة </button>

                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                                <td>
                                    <a href="{{route('courses.show', $course->id) }}"
                                    class="float-left" style="background-color: white;border: none;"><i
                                        class="fa fa-eye" aria-hidden="true"></i></a> 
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
