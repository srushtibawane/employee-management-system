@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 py-10">
    <div class="max-w-5xl mx-auto">

        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Employee Details
            </h1>

            <a href="{{ route('employees') }}"
                class="bg-gray-700 text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition">
                ← Back
            </a>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <!-- Top -->
            <div class="bg-gradient-to-r from-teal-600 to-indigo-400 h-36"></div>

            <div class="px-8 pb-8">

                <!-- Profile -->
                <div class="flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">

                    <img src="{{ asset('storage/'.$employee->profile) }}"
                        alt="Profile"
                        class="w-36 h-36 rounded-full border-4 border-white shadow-lg object-cover">

                    <div class="flex-1 text-center md:text-left">

                        <h2 class="text-3xl font-bold text-gray-800">
                            {{ $employee->name }}
                        </h2>

                        <p class="text-gray-500 text-lg">
                            {{ $employee->position }}
                        </p>

                        <div class="mt-3">

                            <span
                                class="px-4 py-2 rounded-full text-sm font-semibold
                                @if($employee->status == 'Active')
                                    bg-green-100 text-green-700
                                @elseif($employee->status == 'Inactive')
                                    bg-red-100 text-red-700
                                @else
                                    bg-yellow-100 text-yellow-700
                                @endif">

                                {{ $employee->status }}

                            </span>

                        </div>

                    </div>

                </div>

                <!-- Details -->
                <div class="grid md:grid-cols-2 gap-6 mt-10">

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Email</p>
                        <h4 class="font-semibold">{{ $employee->email }}</h4>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Phone</p>
                        <h4 class="font-semibold">{{ $employee->phone }}</h4>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Department</p>
                        <h4 class="font-semibold">{{ $employee->department }}</h4>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Position</p>
                        <h4 class="font-semibold">{{ $employee->position }}</h4>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Salary</p>
                        <h4 class="font-semibold">₹{{ number_format($employee->salary) }}</h4>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Gender</p>
                        <h4 class="font-semibold">{{ $employee->gender }}</h4>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Location</p>
                        <h4 class="font-semibold">{{ $employee->location }}</h4>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">
                        <p class="text-gray-500">Joining Date</p>
                        <h4 class="font-semibold">{{ $employee->start_date }}</h4>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex gap-4 mt-10">

                    <a href="{{ route('employees.edit',$employee->id) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                        Edit Employee
                    </a>

                    <form action="{{ route('employees.destroy',$employee->id) }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Delete this employee?')"
                            class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg">

                            Delete Employee

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection