<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class PaymentController extends Controller
{
    private function api(): Api
    {
        return new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
    }

    // Called by JS when "Pay Now" is clicked
    public function createOrder(User $user)
    {
        if ($user->payment_status === 'paid') {
            return response()->json(['error' => 'Already paid'], 422);
        }

        $amountPaise = (int) round($user->membership_fee * 100);

        try {
            $order = $this->api()->order->create([
                'receipt'  => 'user_' . $user->id . '_' . time(),
                'amount'   => $amountPaise,
                'currency' => 'INR',
                'notes'    => ['user_id' => $user->id, 'role' => $user->role],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Could not create order'], 500);
        }

        Payment::create([
            'user_id'           => $user->id,
            'razorpay_order_id' => $order['id'],
            'amount'            => $amountPaise,
            'status'            => 'created',
        ]);

        return response()->json([
            'order_id' => $order['id'],
            'amount'   => $amountPaise,
            'key'      => config('services.razorpay.key'),
        ]);
    }

    // Called after successful checkout
    public function verify(Request $request, User $user)
    {
        $data = $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $payment = Payment::where('razorpay_order_id', $data['razorpay_order_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        try {
            $this->api()->utility->verifyPaymentSignature($data);
        } catch (SignatureVerificationError $e) {
            $payment->update(['status' => 'failed']);
            return redirect()->route('payment.show', $user)->with('error', 'Payment verification failed.');
        }

        $payment->update([
            'razorpay_payment_id' => $data['razorpay_payment_id'],
            'razorpay_signature'  => $data['razorpay_signature'],
            'status'              => 'paid',
        ]);

        $user->update(['payment_status' => 'paid']);

        return redirect()->route('membership')->with('success', 'Payment successful!');
    }
}