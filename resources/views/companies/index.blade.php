@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-100 p-6">
    <div class="bg-white shadow-lg rounded-lg p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">List of Companies</h1>

        <a href="{{ route('companies.create') }}"
           class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-medium px-4 py-2 rounded shadow mb-4">
            Add Company
        </a>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-200 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left">#</th>
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Logo</th>
                        <th class="px-4 py-2 text-left">Website</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($companies as $company)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">
                            {{ ($companies->currentPage() - 1) * $companies->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-4 py-2">{{ $company->name }}</td>
                        <td class="px-4 py-2">{{ $company->email }}</td>
                        <td class="px-4 py-2">
                            @if($company->logo)
                                <img src="{{ asset('storage/'.$company->logo) }}" class="w-20 h-20 object-contain rounded">
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $company->website }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('companies.show', $company->id) }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm shadow">
                                View
                            </a>
                            <a href="{{ route('companies.edit', $company->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm shadow">
                                Edit
                            </a>
                            <form action="{{ route('companies.destroy', $company->id) }}" method="POST" class="inline" 
                                onsubmit="return confirm('Are you sure you want to delete this company?');">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm shadow">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $companies->links() }}
        </div>
    </div>
</div>
@endsection
