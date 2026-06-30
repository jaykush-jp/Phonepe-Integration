@extends('layouts.app')
@section('title', 'Make Payment')

@section('content')
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-8 text-white text-center">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-lock text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold">Secure Payment</h1>
            <p class="text-purple-200 text-sm mt-1">Powered by PhonePe Payment Gateway</p>
        </div>

        <!-- Form -->
        <form action="{{ route('phonepe.pay') }}" method="POST" class="px-6 py-8 space-y-5">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="fa-solid fa-user text-sm"></i>
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Enter Name"
                        class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('name') border-red-400 @enderror" />
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="test@example.com"
                        class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('email') border-red-400 @enderror" />
                </div>
            </div>

            <!-- Mobile -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mobile Number</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm font-medium">+91</span>
                    <input type="tel" name="mobile" value="{{ old('mobile') }}" required maxlength="10"
                        placeholder="9999999999"
                        class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('mobile') border-red-400 @enderror" />
                </div>
            </div>

            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (₹)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-500 font-semibold">₹</span>
                    <input type="number" name="amount" value="{{ old('amount') }}" required min="1" step="0.01"
                        placeholder="500.00"
                        class="w-full pl-8 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('amount') border-red-400 @enderror" />
                </div>
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3 rounded-lg transition-all duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                <i class="fa-solid fa-shield-halved"></i>
                Pay Securely
            </button>

            <!-- Trust Badges -->
            <div class="flex items-center justify-center gap-4 pt-2">
                <span class="text-xs text-gray-400 flex items-center gap-1">
                    <i class="fa-solid fa-lock text-green-500"></i> SSL Secured
                </span>
                <span class="text-xs text-gray-400 flex items-center gap-1">
                    <i class="fa-solid fa-shield text-blue-500"></i> PCI DSS
                </span>
                <span class="text-xs text-gray-400 flex items-center gap-1">
                    <i class="fa-solid fa-circle-check text-purple-500"></i> UPI Enabled
                </span>
            </div>
        </form>
    </div>
@endsection
