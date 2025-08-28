<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Training; // تأكد من استدعاء الموديل المناسب
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{

    public function processPayment(Request $request , Training $training)
    {
         if (!auth()->check()) {
                 return redirect()->route('login');
              }

        Stripe::setApiKey(env('STRIPE_SECRET'));

     $session = Session::create([
            'payment_method_types'=>['card'],
            'line_items'=> [
                [
                    'price_data'=> [
                        'currency'=>'usd',
                        'product_data'=>[
                       'name' => $training->title,
                        ],
                        'unit_amount'=>$training->price * 100,
                    ],
                    'quantity'=>1,
                ],
            ],

            'mode'=>'payment',
            'success_url'=> route('payment.success'),
            'cancel_url'=> route('payment.cancel'),

        ]);


        return redirect($session->url);
    }


    public function success()
    {
        return view('user.success');
    }

    public function cancel()
    {
        return view('user.cancel');
    }
}
