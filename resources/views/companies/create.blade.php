@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-xl w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Create Company</h1>

        <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border @error('name') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                       required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border @error('email') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Logo</label>
                <input type="file" name="logo"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                @error('logo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Website</label>
                <input type="url" name="website" value="{{ old('website') }}"
                       class="w-full border @error('website') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                @error('website')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex space-x-3">
                <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded shadow">
                    Save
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
