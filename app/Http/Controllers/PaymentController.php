<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentOffers;
use App\Models\Payment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    // Admin: List all payment applications
    public function index()
    {
        $Payment = Payment::all();
        return view('backend.payment.index', compact('Payment'));
    }

    // Admin: Show form to create a new payment application
    public function create()
    {
        $payment = Payment::all();
        return view('backend.payment.create', compact('payment'));
    }

    // Admin: Store a new payment application
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'payment_justification' => 'required|file|mimes:pdf|max:10240', // 10 MB maximum file size
            'message' => 'nullable|string',
            'payment_id' => 'required|exists:payments,id', // Ensure the payment exists
        ]);

        // Handle payment_justification upload
        $payment_justificationPath = null;
        if ($request->hasFile('payment_justification')) {
            $payment_justificationName = uniqid() . '.' . $request->file('payment_justification')->getClientOriginalExtension();
            $payment_justificationPath = $request->file('payment_justification')->storeAs('pdf/payment_justification', $payment_justificationName, 'public');
        }

        // Create a new payment application
        $payment = new Payment();
        $payment->payment_id = $request->payment_id;
        $payment->name = $request->name;
        $payment->email = $request->email;
        $payment->phone = $request->phone;
        $payment->payment_justification = $payment_justificationPath;
        $payment->message = $request->message;
        $payment->status = 0; // Default to pending
        $payment->save();

        return redirect()->route('paymentapplication.index')
            ->with('success', 'Payment application submitted successfully.');
    }

    // User: Submit a payment application
    public function userstorepayment(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'payment_justification' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'message' => 'nullable|string',
        ]);

             // Handle CV upload
             if ($request->hasFile('payment_justification')) {
                // Generate a unique name for the PDF file
                $cvName = uniqid() . '.' . $request->file('payment_justification')->getClientOriginalExtension();
                // Store the PDF file in the 'public/pdf/CV' directory
                $justificationPath = $request->file('payment_justification')->storeAs('payment_justification', $cvName, 'public');
            } else {
                $justificationPath = null;
            }

        // Save the payment application
        $payment = new Payment();
        $payment->user_name = $request->user_name;
        $payment->email = $request->email;
        $payment->payment_justification = $justificationPath;
        $payment->message = $request->message;
        $payment->status = 0; // Default status is pending
        $payment->save();

        Session::flash('success', 'Payment application submitted successfully.');

        return back();
    }

    // Admin: Show form to edit a payment application
    public function edit($id)
    {
        $paymentApplication = Payment::findOrFail($id);
        $payments = Payment::all();
        return view('backend.payment.edit', compact('paymentApplication', 'payments'));
    }

    // Admin: Update a payment application
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'payment_justification' => 'nullable|file|mimes:pdf|max:10240', // 10 MB maximum file size
            'message' => 'nullable|string',
            'payment_id' => 'required|exists:payments,id', // Ensure the payment exists
        ]);

        $payment = Payment::findOrFail($id);

        // Handle payment_justification upload
        if ($request->hasFile('payment_justification')) {
            if ($payment->payment_justification) {
                Storage::disk('public')->delete($payment->payment_justification);
            }
            $payment_justificationName = uniqid() . '.' . $request->file('payment_justification')->getClientOriginalExtension();
            $payment_justificationPath = $request->file('payment_justification')->storeAs('pdf/payment_justification', $payment_justificationName, 'public');
            $payment->payment_justification = $payment_justificationPath;
        }

        $payment->payment_id = $request->payment_id;
        $payment->name = $request->name;
        $payment->email = $request->email;
        $payment->phone = $request->phone;
        $payment->message = $request->message;
        $payment->status = $request->status ?? $payment->status;
        $payment->save();

        return redirect()->route('paymentapplication.index')
            ->with('success', 'Payment application updated successfully.');
    }

    // Admin: Delete a payment application
    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->payment_justification) {
            Storage::disk('public')->delete($payment->payment_justification);
        }

        $payment->delete();

        return redirect()->route('paymentapplication.index')
            ->with('success', 'Payment application deleted successfully.');
    }
}
