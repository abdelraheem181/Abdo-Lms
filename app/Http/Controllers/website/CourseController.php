<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use Illuminate\Http\Request;

class CourseController extends Controller
{

  public function index()
  {
    $courses = Course::withCount('lessons')->take(9)->get();

    return view('website.home', compact('courses'));
  }

  
  public function all()
  {
    $courses = Course::withCount('lessons')->get();

    return view('website.all', compact('courses'));
  }
  
 public function show($id)
 {
    $course = Course::withCount('lessons')->with('lessons')->findOrFail($id);

    return view('website.course.show' , compact('course'));
 }

 public function buyCourse($id)
  {
    $course = Course::findOrFail($id);

    $user_id = auth()->user()->id;

    \Stripe\Stripe::setApiKey(config('stripe.sk'));

    // $data = [
    //   'line_items' => [
    //       'price_data' => [
    //           'product_data' => [
    //             'name' => $course->title
    //           ],
    //           'currency' => 'sar',
    //           'unit_amount' => $course->price
    //       ]
    //     ],
    //     'mode'=> 'payment',
    //     'success_url'=> route('success-url'),
    //     'cancel_url'=> route('cancel-url'),
    // ];


    $data = [
      'line_items'  => [
          [
              'price_data' => [
                  'currency'     => 'usd',
                  'product_data' => [
                      'name' => $course->title,
                  ],
                  'unit_amount'  => $course->price * 100,
              ],
              'quantity'   => 1,
          ],
      ],
      'mode'        => 'payment',
      'success_url' =>  route('success-url').'?session_id={CHECKOUT_SESSION_ID}',
      'cancel_url'  =>  route('cancel-url',),
  ];

    // return $data;

    $session = \Stripe\Checkout\Session::create($data);

    Order::create([
      'session_id' => $session->id,
      'course_id' => $course->id,
      'price' => $course->price,
      'user_id' => $user_id,
      'status' => 'pending',
    ]);

    return redirect()->away($session->url);
  }

}
