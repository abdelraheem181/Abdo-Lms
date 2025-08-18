<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Traits\FileSaveTrait;
use Illuminate\Http\Request;

class AdminLessonController extends Controller
{

    use FileSaveTrait;
    
    public $lesson;

    public function __construct(Lesson $lesson)
    {
        $this->lesson = $lesson ;
    }

    public function index()
    {
        $lesson = $this->lesson->take(8)->get();

        return view('admin.lesson.all' , compact('lesson'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
            $this->validate($request, [
            'title' => 'required|string|max:255',
            'course_id' => 'required',
            'description' => 'required',
            'cover_image' => 'required',
            'video' => 'required',
      ]);
      
      $data = $request->only('title' , 'description','course_id');

     if ($request->hasFile('cover_image')) {
        $path = $this->uploadFile('images/lessons',$request->file('cover_image'));
        $data['cover_image'] = $path;
    }

     if ($request->hasFile('video')) {
        $path = $this->uploadFile('videos/lessons',$request->file('video'));
        $data['video'] = $path;
    }

    Lesson::create($data);

    return back()->with('success' , 'تم حفظ الدرس  بنجاح ');


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'string|max:255',
            'course_id' => 'numeric',
            'description' => 'string',
            'cover_image' => 'image',
            'video' => 'file',
      ]);
      
      $data = $request->only('title' , 'description','course_id');

     if ($request->hasFile('cover_image')) {
        $path = $this->uploadFile('images/lessons',$request->file('cover_image'));
        $data['cover_image'] = $path;
    }

     if ($request->hasFile('video')) {
        $path = $this->uploadFile('videos/lessons',$request->file('video'));
        $data['video'] = $path;
    }

    if ($data) {
        Lesson::find($id)->update($data);
    }


    return back()->with('success' , 'تم تعديل الدرس  بنجاح ');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->lesson->find($id)->delete();
        return back()->with('success' , 'تم الحذف');
    }
}
