@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-lg w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            First Name: <span class="font-normal">{{ $employee->first_name }}</span>
        </h1>
        <p class="text-lg text-gray-700 mb-2">
            <span class="font-semibold">Last Name:</span> {{ $employee->last_name }}
        </p>
        <h1 class="text-xl font-semibold text-gray-800 mb-2">
            Company: <span class="font-normal">{{ $employee->companies->name }}</span>
        </h1>
        <p class="text-lg text-gray-700 mb-2">
            <span class="font-semibold">Email:</span> {{ $employee->email }}
        </p>
        <p class="text-lg text-gray-700">
            <span class="font-semibold">Phone No:</span> {{ $employee->phone_no }}
        </p>

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('employees.index') }}"
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium px-4 py-2 rounded shadow">
               Back
            </a>
        </div>
    </div>
</div>
@endsection
