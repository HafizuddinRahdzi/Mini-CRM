@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-100 p-6">
    <div class="bg-white shadow-lg rounded-lg p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">List of Employees</h1>

        <a href="{{ route('employees.create') }}"
           class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-medium px-4 py-2 rounded shadow mb-4">
            Add Employee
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
                        <th class="px-4 py-2 text-left">First Name</th>
                        <th class="px-4 py-2 text-left">Last Name</th>
                        <th class="px-4 py-2 text-left">Company</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Phone No</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($employees as $employee)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">
                            {{ ($employees->currentPage() - 1) * $employees->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-4 py-2">{{ $employee->first_name }}</td>
                        <td class="px-4 py-2">{{ $employee->last_name }}</td>
                        <td class="px-4 py-2">{{ $employee->companies->name }}</td>
                        <td class="px-4 py-2">{{ $employee->email }}</td>
                        <td class="px-4 py-2">{{ $employee->phone_no }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('employees.show', $employee->id) }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm shadow">
                                View
                            </a>
                            <a href="{{ route('employees.edit', $employee->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm shadow">
                                Edit
                            </a>
                            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm shadow">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-gray-500">No employees found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $employees->links() }}
        </div>
    </div>
</div>
@endsection
