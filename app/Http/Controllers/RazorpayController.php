<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Booking;


class RazorpayController extends Controller
{
	
	public function payWithRazorpay()
    {
        return view('landing-page.razorpay');
    }
	
	public function payment(Request $request)
    {
        //Input items of form
        $order = Booking::where(['id' => $request->booking_id])->first();
        //get API Configuration
        $api = new Api(config('razor.razor_key'), config('razor.razor_secret'));
        //Fetch payment information by razorpay_payment_id
        $payment = $api->payment->fetch($request['razorpay_payment_id']);

        if (count($request->all()) && !empty($request['razorpay_payment_id'])) {
            try {
                $response = $api->payment->fetch($request['razorpay_payment_id'])->capture(array('amount' => $payment['amount']));
               // $order = Order::where(['id' => $response->description])->first();
                $tr_ref = $request['razorpay_payment_id'];

                $order->txn_id = $tr_ref;
                $order->payment_type = 'razor_pay';
                $order->payment_status = 'paid';
                $order->datetime = now();
                $order->save();
                //Helpers::send_order_notification($order);
            } catch (\Exception $e) {
                info($e);
                Order::
                where('id', $order->id)
                ->update([
                    'payment_type' => 'razor_pay',
                    'payment_status' => 'failed',
                    'datetime'=>now(),
                    'updated_at' => now(),
                ]);
                if ($order->callback != null) {
                    return redirect($order->callback . '&status=fail');
                }else{
                    return \redirect()->route('payment-fail');
                }
            }
        }

        if ($order->callback != null) {
            return redirect($order->callback . '&status=success');
        }else{
            return \redirect()->route('payment-success');
        }
    }

}

?>