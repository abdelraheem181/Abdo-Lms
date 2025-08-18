<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
   function success(Request $request)  {

    \Stripe\Stripe::setApiKey(config('stripe.sk'));

        $session_id = $request->session_id;

        $session = \Stripe\Checkout\Session::retrieve($session_id);

        if ($session->status == 'complete') {

            $order = Order::where('session_id',$session_id)->firstOrFail();

            $course = Course::findOrFail($order->course_id);

            $course->users()->attach($order->user_id, ['price' => $order->price]);


            return redirect()->route('course.show',$course->id)->with('success','تم الشراء بنجاح');
        }

    }

   function cancel(Request $request)  {
        return $request->all();
   }
}
