
@extends('admin.theme.default')

@section('title')
الكورس
@endsection

@section('content')
<section class="playlist-details">
 
<div class="card mb-3">
        {{-- <video src="{{asset($course->cover_image)}}" controls poster="{{asset($course->cover_image)}}" id="video"></video> --}}
        <img height="600" src="{{asset($course->cover_image)}}" alt="">
        {{-- <span> {{$course->lessons_count}} videos</span> --}}
    <div class="card-body">
        <h5 class="card-title"> {{$course->teacher_name}} </h5>
        <h3 class="card-title"> {{$course->title}} </h3>
        <p class="card-text"> {!! $course->description !!} </p>
        <p class="card-text"><small class="text-muted">Last updated {{$course->created_at}} mins ago</small></p>
    </div>
</div>      
</section>

<section class="playlist-videos">
<div class="row">
       <div class="col-8">
           <h1 class="heading"> الدروس</h1>
       </div>
       <div class="col-4 text-left">
         <button type="button" class="btn btn-outline-dark my-3" data-bs-toggle="modal" 
         data-bs-target="#exampleModal{{ $course->id }}">
           اضافة درس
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
</div>
</div>
   

    <div class="row row-cols-3 row-cols-md-3 g-4">
        @foreach ($course->lessons as $lesson)
        {{-- <a class="box" href="{{route('lesson.index' , $lesson->id)}}"> --}}
        <div class="col">
            <div class="card h-100">
                <video src="{{asset($lesson->video)}}" controls poster="{{asset($lesson->cover_image)}}" id="video"></video>
                <div class="card-body">
                    <h5 class="card-title">  
                         {{$lesson->title}}
                        @if ($course->lessons->first()->id != $lesson->id)
                            @if (! $course->isSubscribe())
                            <i class="fa-solid fa-lock"></i>
                            @endif
                        @endif
                    </h5>
                    <p class="card-text"> {!! $lesson->description !!} </p>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-8">
                            
                                    <form method="POST"
                                    action="{{ route('lessons.destroy', $lesson->id) }}"
                                    onsubmit="return confirm('هل أنت متأكد أنك تريد حذف المنشور هذا؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        style="background-color: white;border: none;"><i
                                            class="far fa-trash-alt text-danger fa-lg"></i></button>
                                   </form>
                               
                            </div>
                            <div class="col-4 text-left">
                              <button type="button" class="btn btn-outline-dark my-1" data-bs-toggle="modal" 
                              data-bs-target="#editeModal{{ $lesson->id }}">
                                 تعديل
                             </button>
                        
                          <!-- Modal -->
                          <div class="modal fade" id="editeModal{{ $lesson->id }}" tabindex="-1"
                              aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                  <div class="modal-content">
                                      <div class="modal-header">
                                          <h7 class="modal-title" id="exampleModalLabel"> تعديل  الدرس </h7>
                                          <button type="button" class="btn-close" data-bs-dismiss="modal"
                                              aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                          <div class="col-md-12 bg-white py-3">
                                              <form method="POST"
                                                  action="{{ route('lessons.update', $lesson->id) }}"
                                                  enctype="multipart/form-data">
                                                  @csrf
                                                  @method('patch')
                                                  <input type="hidden" name="lesson_id" value="{{$lesson->id}}">
                                                  <label for="title" class="mb-2">عنوان الدرس</label>
                                                  <div class="input-group mb-3">
                                                      <input type="text" id="title"
                                                          class="form-control @error('title') is-invalid @enderror"
                                                          name="title" 
                                                          value="{{ $lesson->title }}">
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
                                                          {{-- {{ old('description') }} --}}
                                                          {!! $lesson->description !!}"
                                                      </textarea>
                                                      @error('description')
                                                          <span class="invalid-feedback">
                                                              <strong>{{ $message }}</strong>
                                                          </span>
                                                      @enderror
                                                  </div>
                        
                                                  <div class="input-group my-3 file-area">
                                                      <label for="image" class="mb-2">تعديل صورة الغلاف </label>
                                                      {{-- <input type="file" id="image" accept="image/*"  name="cover_image"> --}}
                                                      <input type="file" id="image" accept="image/*"  onchange="readCoverImage(this);" name="cover_image">
                                                          
                                                  </div>
                                                  <hr>
                                                  <div class="input-group my-3 file-area">
                                                      <label for="video" class="mb-2"> تعديل فيديو </label>
                                                      {{-- <input type="file" id="video" accept="video/*"   name="video">--}}
                                                      <input type="file" id="image" accept="video/*"  onchange="readCoverImage(this);" name="video">
                                                         
                                                  </div>
                                                  <button type="submit"
                                                      class="btn btn-outline-dark my-3">تعديل </button>
                        
                                              </form>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                     </div>
                     </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
     
</section>

@endsection










