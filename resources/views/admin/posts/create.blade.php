@extends('admin.theme.default')

@section('content')
<div class="col-md-12">
    <h2 class="h4 my-4">
        أضف موضوعًا جديدًا
    </h2>
</div>
<div class="col-md-12 bg-white py-3">
    <form method="POST" action="{{route('post.store')}}" enctype="multipart/form-data">
         @csrf
        <label for="title" class="mb-2">عنوان المنشور</label>
        <div class="input-group mb-3">
            <input type="text" id="title" class="form-control @error('title') is-invalid @enderror" name="title" placeholder="حدد عنوان الموضوع" value="{{old('title')}}">
            @error('title')
                <span class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <label for="editor" class="mb-2">محتوى المنشور</label>
        <div class="input-group d-inline">
            <textarea id="editor" class="form-control  @error('description') is-invalid @enderror" name="description" rows="3">{{old('description')}}</textarea>
            @error('description')
                <span class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group my-3 file-area">
            <label for="image" class="mb-2">صورة الغلاف</label>
            <input type="file" id="image" accept="image/*"  onchange="readCoverImage(this);" name="image_cover">
            <div class="input-title">اسحب الصورة إلى هنا أو انقر للاختيار يدويًا</div>
        </div>
        <div class="row">
            <img id="cover-image-thumb" class="col-2" width="100" height="100"> 
            <span class="input-name col-6"></span>
        </div>

        <button type="submit" class="btn btn-outline-dark my-3">نشر </button>

     </form>
</div>



@endsection


@section('script')

    <script>
        function readCoverImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.querySelector('#cover-image-thumb').setAttribute('src', e.target.result);
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <script>
        ClassicEditor
            .create( document.querySelector( '#editor' ), {
                language: {
                // The UI will be Arabic.
                ui: 'ar',

                // the content will be edited in Arabic.
                content: 'ar'
                },
                
                toolbar: {
                    items: [
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    '|',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'undo',
                    'redo',
                    '|',
                    'Blockquote'
                    ]
                }
            } )
            .catch( error => {
                console.error( error );
            } );
    </script>
@endsection
