<?php

namespace App\Http\Controllers\admin;

use App\Traits\FileSaveTrait;
use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCourseController extends Controller
{
    use FileSaveTrait;
    
    public $course;

    public function __construct(Course $course)
    {
        $this->course = $course ;
    }

    public function index()
    {
        $courses = $this->course->take(8)->get();

        return view('admin.courses.all' , compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request , [
            'title'  => 'required',
            'description'  => 'required',
            'teacher_name' => 'required',
            'price'       => 'required',
            'cover_image' => 'required'
         
           ]);

           $data = $request->only('title' , 'description','teacher_name' , 'price');
    
           if ($request->hasFile('cover_image')) {
            $path = $this->uploadFile('images/lessons',$request->file('cover_image'));
            $data['cover_image'] = $path;
        }

           Course::create($data);
           return back()->with('success' , 'تم حفظ الكورس  بنجاح ');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $course = $this->course->withCount('lessons')->with('lessons')->findOrFail($id);

        return view('admin.courses.lesson' , compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $course = $this->course::find($id);
        return view('admin.courses.edit' , compact('course'));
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
        $this->validate($request , [
            'title'  => 'required',
            'description'  => 'required',
            'teacher_name' => 'required',
            'price'       => 'required',
            'cover_image' => 'required'
           ]);

     
           $data = $request->only('title' , 'description','teacher_name' , 'price');
    
           if ($request->hasFile('cover_image')) {
            $path = $this->uploadFile('images/lessons',$request->file('cover_image'));
            $data['cover_image'] = $path;
        }

        //    Course::create($data);
           $this->course->find($id)->update($data);
           return back()->with('success' , 'تم التعديل   بنجاح ');


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->course->find($id)->delete();
        return back()->with('success' , 'تم الحذف');
    }
}
