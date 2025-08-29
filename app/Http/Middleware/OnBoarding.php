<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;

class OnBoarding
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && (Auth::user()->user_type == 'provider' || Auth::user()->user_type == 'panda')) {

            $paymentpaid = Payment::whereIn('payment_status', ['paid'])->where('customer_id','=',Auth::user()->id)
                            ->first();
            $paymentpending= Payment::whereIn('payment_status', ['pending'])->where('customer_id','=',Auth::user()->id)
                            ->first();                

            if ($paymentpaid) {
                return $next($request);
            }else if($paymentpending){
                return redirect('subscription');   
            }
             else {
                return redirect('subscription');
            }
        }

        
        return $next($request);
    }
}
