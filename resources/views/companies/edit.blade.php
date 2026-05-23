@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-xl w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Company</h1>

        <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-1">Name</label>
                <input type="text" name="name" value="{{ $company->name }}"
                       class="w-full border @error('name') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ $company->email }}"
                       class="w-full border @error('email') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Logo</label>
                <input type="file" name="logo"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @if($company->logo)
                    <div class="mt-3">
                        <img src="{{ asset('storage/'.$company->logo) }}" class="w-24 h-24 object-contain rounded border border-gray-200">
                    </div>
                @endif
                @error('logo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Website</label>
                <input type="url" name="website" value="{{ $company->website }}"
                       class="w-full border @error('website') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('website')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex space-x-3">
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded shadow">
                    Update
                </button>
                <a href="{{ route('companies.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium px-4 py-2 rounded shadow">
                    Back
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
