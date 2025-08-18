@extends('admin.theme.default')

@section('content')


<div class="col-md-8">
    <h2 class="h4 my-4">
        اضافة كورس جديد
    </h2>
</div>
<div class="col-md-12 bg-white py-3">
    @if($errors->any())
    {{ implode('', $errors->all('<div>:message</div>')) }}
@endif
    <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="title" class="mb-2">عنوان الكورس</label>
        <div class="input-group mb-3">
            <input type="text" id="title" class="form-control @error('title') is-invalid @enderror" name="title"
                placeholder="حدد عنوان الكورس" value="{{ old('title') }}">
            @error('title')
                <span class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <label for="editor" class="mb-2"> وصف الكورس</label>
        <div class="input-group d-inline">
            <textarea id="editor" class="form-control  @error('description') is-invalid @enderror" name="description"
                rows="3">{{ old('description') }}</textarea>
            @error('description')
                <span class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <label for="text" class="mb-2">الاستاذ</label>
        <div class="input-group mb-3">
            <input type="text" id="text" class="form-control @error('teacher_name') is-invalid @enderror"
                name="teacher_name" placeholder=" استاذ الكورس" value="{{ old('teacher_name') }}">
            @error('teacher_name')
                <span class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <label for="text" class="mb-2">السعر</label>
        <div class="input-group mb-3">
            <input type="number" id="number" class="form-control @error('price') is-invalid @enderror" name="price"
                placeholder="  سعر الكورس" value="{{ old('price') }}">
            @error('price')
                <span class="invalid-feedback">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="input-group my-3 file-area">
            <label for="image" class="mb-2">صورة الغلاف</label>
            <input type="file" id="image" accept="image/*" onchange="readCoverImage(this);" name="cover_image">
          
        </div>


        <button type="submit" class="btn btn-outline-dark my-3">اضافة </button>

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
        .create(document.querySelector('#editor'), {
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
        })
        .catch(error => {
            console.error(error);
        });

</script>
@endsection
