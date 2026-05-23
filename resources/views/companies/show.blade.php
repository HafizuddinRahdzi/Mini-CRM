@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-xl w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $company->name }}</h1>

        <p class="text-gray-700 mb-2">
            <span class="font-semibold">Email:</span> {{ $company->email }}
        </p>
        <p class="text-gray-700 mb-4">
            <span class="font-semibold">Website:</span> {{ $company->website }}
        </p>

        @if($company->logo)
            <div class="mb-6">
                <img src="{{ asset('storage/'.$company->logo) }}" 
                     class="w-24 h-24 object-contain rounded border border-gray-200">
            </div>
        @endif

        <h3 class="text-xl font-semibold text-gray-800 mb-3">Employees</h3>
        <ul class="list-disc list-inside space-y-1 text-gray-700">
            @foreach($company->employees as $employee)
                <li>
                    {{ $employee->first_name }} {{ $employee->last_name }}
                    <span class="text-sm text-gray-500">({{ $employee->email }})</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-6 flex space-x-3">
            <a href="{{ route('companies.index') }}"
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium px-4 py-2 rounded shadow">
               Back
            </a>
        </div>
    </div>
</div>
@endsection
