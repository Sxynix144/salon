<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['appointment.customer', 'appointment.service'])
            ->orderByDesc('created_at')
            ->get();
        return view('payments.index', compact('payments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|in:Cash,GCash,Card',
            'status'         => 'required|in:Paid,Unpaid',
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update([
            'payment_method' => $request->payment_method,
            'status'         => $request->status,
            'paid_at'        => $request->status === 'Paid' ? now() : null,
        ]);

        // If paid, mark appointment as Completed
        if ($request->status === 'Paid') {
            $payment->appointment->update(['status' => 'Completed']);
        }

        return back()->with('success', 'Payment updated successfully.');
    }
}