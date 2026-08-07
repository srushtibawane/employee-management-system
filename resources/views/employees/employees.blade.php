@extends('layouts.app')

@section('title', 'Employees')

@section('header')
    <header class="bg-white shadow-md px-4 md:px-6 py-4 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

                <div class="mt-10 md:mt-0">
                    <h1 class="text-2xl font-bold text-gray-700">
                        {{ $pageTitle ?? 'employees' }}
                    </h1>
                    <p class="text-gray-500">Manage your employee records and departments.</p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-4 w-full lg:w-auto">

                    <div class="relative w-full sm:w-72">

                        <input type="text"
                            placeholder="Search..."
                            class="w-full border rounded-lg px-4 py-2 pl-10 outline-none focus:ring-2 focus:ring-teal-500">

                        <i
                            class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-gray-400"></i>

                    </div>

                    <div class="flex items-center gap-3">

                        <img src="https://i.pravatar.cc/100"
                            class="w-11 h-11 rounded-full border-2 border-teal-500">

                        <div>
                            <h3 class="font-semibold text-gray-700">
                                {{ Auth::user()->name ?? 'Administrator' }}
                            </h3>
                            <p class="text-sm text-gray-500">
                                Administrator
                            </p>
                        </div>

                    </div>

                </div>

    </header>
@endsection

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row justify-end items-start sm:items-center mb-6">
            
            <a href="{{ route('employees.add') }}"
                class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg transition">
                Add Employee
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">Total Employees</p>
                <h2 class="text-3xl font-bold mt-2">250</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">Departments</p>
                <h2 class="text-3xl font-bold mt-2">8</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">Active</p>
                <h2 class="text-3xl font-bold mt-2">238</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">On Leave</p>
                <h2 class="text-3xl font-bold mt-2">12</h2>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px]">
                    <thead>
                        <tr class="border-b text-left text-gray-600">
                            <th class="py-3">Name</th>
                            <th>Department</th>
                            <th>Email</th>
                            <th>Profile
                            <th >Status</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-4">{{ $employee->name }}</td>
                            <td>{{ $employee->department }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $employee->profile) }}" alt="Profile Image" class="w-10 h-10 rounded-full">
                            </td>
                            <td>
                                <span @class([
                                    'px-3 py-1 rounded-full text-sm',
                                    'bg-green-100 text-green-600' => $employee->status === 'Active',
                                    'bg-gray-100 text-gray-600' => $employee->status === 'Inactive',
                                    'bg-yellow-100 text-yellow-600' => $employee->status === 'On Leave',
                                ])>
                                    {{ $employee->status }}
                                </span>
                            </td>
                            <td class="flex items-center gap-2 py-4">
                                <!-- View -->
                                <a href="{{ route('employees.show', $employee) }}"
                                class="text-blue-600 hover:text-blue-800"
                                title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('employees.destroy', $employee->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">
                                No employees found.
                            </td>
                        </tr>
                        @endforelse
                        
                    </tbody>
                </table>
                
                <div class="mt-6 pt-4">
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
