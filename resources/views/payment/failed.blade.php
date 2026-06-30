@extends('layouts.app')
@section('title', 'Payment Failed')

@section('content')
<div class="bg-white rounded-2xl shadow-xl overflow-hidden text-center">

    <div class="bg-gradient-to-r from-red-400 to-rose-500 px-6 py-10 text-white">
        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-circle-xmark text-4xl"></i>
        </div>
        <h1 class="text-2xl font-bold">Payment Failed</h1>
        <p class="text-red-100 mt-1 text-sm">Something went wrong with your transaction.</p>
    </div>

    <div class="px-6 py-6">
        @if($error)
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm mb-4">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ $error }}
        </div>
        @endif

        <p class="text-gray-500 text-sm mb-6">
            No amount was deducted. Please try again or use a different payment method.
        </p>

        <a href="{{ route('payment.form') }}"
           class="block w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 rounded-lg transition-all">
            Try Again
        </a>
    </div>
</div>
@endsection
