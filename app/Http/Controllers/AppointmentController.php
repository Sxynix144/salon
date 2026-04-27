<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Payment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['customer', 'service', 'payment'])
            ->orderByDesc('appointment_date')
            ->get();
        $services = Service::all();
        return view('appointments.index', compact('appointments', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'contact'          => 'required|string|max:20',
            'email'            => 'nullable|email|max:255',
            'service_id'       => 'required|exists:services,service_id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'notes'            => 'nullable|string',
        ]);

        // Create or find customer
        $customer = Customer::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'contact'    => $request->contact,
            'email'      => $request->email,
        ]);

        $appointment = Appointment::create([
            'customer_id'      => $customer->customer_id,
            'service_id'       => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status'           => 'Pending',
            'notes'            => $request->notes,
        ]);

        // Auto-create an unpaid payment record
        $service = Service::findOrFail($request->service_id);
        Payment::create([
            'appointment_id' => $appointment->appointment_id,
            'amount'         => $service->price,
            'payment_method' => 'Cash',
            'status'         => 'Unpaid',
        ]);

        return back()->with('success', 'Appointment booked successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'service_id'       => 'required|exists:services,service_id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status'           => 'required|in:Pending,Confirmed,Completed,Cancelled',
            'notes'            => 'nullable|string',
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->update($request->only('service_id', 'appointment_date', 'appointment_time', 'status', 'notes'));

        // Update payment amount if service changed
        $service = Service::findOrFail($request->service_id);
        if ($appointment->payment) {
            $appointment->payment->update(['amount' => $service->price]);
        }

        return back()->with('success', 'Appointment updated successfully.');
    }

    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();
        return back()->with('success', 'Appointment deleted successfully.');
    }
}