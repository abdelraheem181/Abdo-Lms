<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPostController extends Controller
{
    public $post;

    public function __construct(Post $post)
    {
        $this->post = $post ;
    }
    public function index()
    {
        $posts = $this->post::with('user')->take(8)->get();

        return view('admin.posts.all' , compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.posts.create');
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
         
           ]);
    
           if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . $file->getClientOriginalName();
            $file->storeAs('public/images/' , $filename);
           }
           $request->user()->posts()->create($request->all() + ['image_path'=>$filename ?? 'default.jpg']);
           return back()->with('success' , 'تم حفظ المنشور بنجاح ');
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
        $post = $this->post::find($id);
        return view('admin.posts.edit' , compact('post'));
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
         
           ]);
    
       
            if ($request->has('cover_image')) {
                Storage::disk('public')->delete($request->cover_image );
                $this->post->cover_image = $this->uploadImage( $request->cover_image );
           }
           $this->post->find($id)->update($request->all() + ['image_path'=>$filename ?? 'default.jpg']);
           return back()->with('success' , 'تم تعديل المنشور بنجاح ');
    
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $po_delete = $this->post::find($id);
        $po_delete->delete();
        return back()->with('success' , 'تم حذف المنشور');
    }
}
