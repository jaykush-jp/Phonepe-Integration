@extends('layouts.app')
@section('title', 'Payment Successful')

@section('content')
<div class="bg-white rounded-2xl shadow-xl overflow-hidden text-center">

    <div class="bg-gradient-to-r from-green-400 to-emerald-500 px-6 py-10 text-white">
        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
            <i class="fa-solid fa-circle-check text-4xl"></i>
        </div>
        <h1 class="text-2xl font-bold">Payment Successful!</h1>
        <p class="text-green-100 mt-1 text-sm">Your transaction was completed securely.</p>
    </div>

    @if($payment)
    <div class="px-6 py-6 space-y-3 text-left">
        <div class="bg-gray-50 rounded-xl p-4 space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Order ID</span>
                <span class="font-mono font-semibold text-gray-800 text-xs">{{ $payment->merchant_order_id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Customer</span>
                <span class="font-medium text-gray-800">{{ $payment->customer_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Amount Paid</span>
                <span class="font-bold text-green-600 text-base">₹{{ number_format($payment->amount, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Status</span>
                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $payment->status }}</span>
            </div>
        </div>
    </div>
    @endif

    <div class="px-6 pb-6">
        <a href="{{ route('payment.form') }}"
           class="block w-full bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-semibold py-3 rounded-lg transition-all">
            Make Another Payment
        </a>
    </div>
</div>
@endsection
