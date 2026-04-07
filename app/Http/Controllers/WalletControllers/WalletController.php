<?php

namespace App\Http\Controllers\WalletControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Wallet;
use Log;

class WalletController extends Controller
{
    public function walletBalance(Request $request): Response
    {
        $business = auth()->user()->business()->with('wallet.currency')->first();

        $wallet = [
            'balance' => $business->wallet->balance,
            'currency' => $business->wallet->currency->value,
        ];
        $topups = Payment::where('user_id', auth()->user()->id)
            ->with('business')
            ->orderBy('id', 'desc')
            ->get();


        return Inertia::render('Wallets/WalletBalance', ['topups' => $topups, 'wallet'=>$wallet]);
    }

    public function uploadReciept(Request $request)
    {
        $agent_code = auth()->user()->business->agent_code;

        return Inertia::render('Wallets/UploadReceipt', ['agent_code' => $agent_code]);
    }

    public function submitReceipt(Request $request)
    {
        Log::info('Submit Receipt Request: ', $request->all());
        $request->validate([
            'payment_date' => 'required|date',
            'payment_time' => 'required',
            'amount' => 'required|numeric|min:1',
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
            'slip_path' => $path,
            'remarks' => $request->remarks,
        ]);

        $agent_code = auth()->user()->business->agent_code;

        return Inertia::render('Wallets/UploadReceipt', ['agent_code' => $agent_code]);



    }

    public function acknowledgePayment(Request $request)
    {

        $payments = Payment::with('business', 'user')
            ->orderBy('id', 'desc')
            ->get();

        return Inertia::render('Wallets/AcknowledgePayment',['payments'=>$payments]);
    }

    public function acknowledgePaymentApprove(Request $request)
    {
        log::info('Acknowledge Payment Approve Request: ', $request->all());
        $request->validate([
            'status' => 'required|in:approved,declined',
            'amount' => 'nullable|numeric|min:1',
            'admin_note' => 'nullable|string'
        ]);

        $payment = Payment::findOrFail($request->id);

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

        $payments = Payment::with('business', 'user')
            ->orderBy('id', 'desc')
            ->get();

        return Inertia::render('Wallets/AcknowledgePayment',['payments'=>$payments]);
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
            'currency_id' => '$wallet->currency_id',
            'currency' => 'LKR',
            'type' => 'cash',
            'status' => 'success',
            'reference' => 'WALLET-TOPUP - ' . $payment->id,
        ]);

    }

    public function getImage($filePath) {
        log::info($filePath);
        $path = storage_path("app/private/" . $filePath);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }
}
