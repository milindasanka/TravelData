<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('business', 'user')
            ->orderBy('id', 'desc')
            ->get();

        return redirect()->route('roles.list')
            ->with('success', 'Role created successfully!');
    }

    public function view()
    {
        $user = auth()->user();

        $topups = Payment::where('user_id', $user->id)
            ->with('business')
            ->orderBy('id', 'desc')
            ->get();

        return redirect()->route('roles.list')
            ->with('success', 'Role created successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'payment_time' => 'required',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:card,cash,wallet',
            'slip' => 'required|file|mimes:jpg,png,pdf|max:2048',
            'remarks' => 'nullable|string'
        ]);

        $user = auth()->user();

        $path = $request->file('slip')->store('payment_slips');

        Payment::create([
            'business_id' => $user->business_id,
            'user_id' => $user->id,
            'agent_code' => $user->business->agent_code,
            'payment_date' => $request->payment_date,
            'payment_time' => $request->payment_time,
            'amount' => $request->amount,
            'type' => $request->type,
            'slip_path' => $path,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('roles.list')
            ->with('success', 'Role created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,declined',
            'amount' => 'nullable|numeric|min:1',
            'admin_note' => 'nullable|string'
        ]);

        $payment = Payment::findOrFail($id);

        if ($request->amount) {
            $payment->amount = $request->amount;
        }

        $payment->status = $request->status;
        $payment->admin_note = $request->admin_note;
        $payment->save();

        // If approved, update wallet and create transaction
        if ($request->status == 'approved') {
            $this->approvePayment($payment);
        }

        return redirect()->route('roles.list')
            ->with('success', 'Role created successfully!');
    }

    protected function approvePayment(Payment $payment)
    {
        $wallet = Wallet::firstOrCreate(
            ['business_id' => $payment->business_id]
        );

        $wallet->balance += $payment->amount;
        $wallet->save();

        Transaction::create([
            'business_id' => $payment->business_id,
            'amount' => $payment->amount,
            'currency_id' => $wallet->currency_id,
            'type' => 'cash',
            'status' => 'success',
            'reference' => 'WALLET-TOPUP - ' . $payment->id,
        ]);

        return redirect()->route('roles.list')
            ->with('success', 'Role created successfully!');
    }
}
