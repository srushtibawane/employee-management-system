@extends('layouts.app')

@section('title', 'Add Employee')

@section('header')
<header class="bg-white shadow-md px-4 md:px-6 py-4 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
    <div class="mt-10 md:mt-0">
        <h1 class="text-2xl font-bold text-gray-700">{{ $pageTitle ?? 'Add Employee' }}</h1>
        <p class="text-gray-500">Create a new employee record for your team.</p>
    </div>
</header>
@endsection

@section('content')
    <div class="bg-white rounded-2xl shadow-md p-6 max-w-3xl mx-auto">
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    <form action="{{ route('employees.store') }}" method="POST" class="space-y-5" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Full Name<span class="text-red-500">*</span></label>
                <input type="text" name="name" placeholder="Enter full name" value="{{ old('name')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Email Address<span class="text-red-500">*</span></label>
                <input type="email" name="email" placeholder="Enter email" value="{{ old('email')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Department<span class="text-red-500">*</span></label>
                <input type="text" name="department" placeholder="Enter department" value="{{ old('department')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Position<span class="text-red-500">*</span></label>
                <input type="text" name="position" placeholder="Enter position" value="{{ old('position')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            
            
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Salary<span class="text-red-500">*</span></label>
                <input type="text" name="salary" placeholder="Enter salary" value="{{ old('salary')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Gender<span class="text-red-500">*</span></label>
                <select id="gender"name="gender"class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600"
                required>
                    <option value="{{ old('gender') }}">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Start Date<span class="text-red-500">*</span></label>
                <input type="date" name="start_date" value="{{ old('start_date')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Status<span class="text-red-500">*</span></label>
                <select name="status" value
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="On Leave">On Leave</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Phone<span class="text-red-500">*</span></label>
                <input type="text" name="phone" placeholder="Enter phone number" value="{{ old('phone')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Location</label>
                <input type="text" name="location" placeholder="Enter work location" value="{{ old('location')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">Profile Picture</label>
                <input type="file" name="profile" accept="image/*" value="{{ old('profile')}}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-600" />
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF up to 2MB</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3 pt-4">
            <button type="submit"
                class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg transition w-full sm:w-auto">
                Save Employee
            </button>
            <a href="{{ route('employees') }}"
                class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg text-center w-full sm:w-auto hover:bg-gray-50 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
