@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-6 mt-10">

    <h2 class="text-2xl font-bold mb-6 text-center">
        Edit Employee
    </h2>

    <form action="{{ route('employees.update', $employees->id) }}"
      method="POST"
      enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-4">
            <label>Name</label>
            <input type="text" name="name"
                value="{{ old('name', $employees->name) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email', $employees->email) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Position -->
        <div class="mb-4">
            <label>Position</label>
            <input type="text" name="position"
                value="{{ old('position', $employees->position) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Department -->
        <div class="mb-4">
            <label>Department</label>
            <input type="text" name="department"
                value="{{ old('department', $employees->department) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Salary -->
        <div class="mb-4">
            <label>Salary</label>
            <input type="number" name="salary"
                value="{{ old('salary', $employees->salary) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Gender -->
        <div class="mb-4">
            <label>Gender</label>
            <select name="gender" class="w-full border rounded p-2">
                <option value="Male" {{ old('gender', $employees->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender', $employees->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ old('gender', $employees->gender) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <!-- Start Date -->
        <div class="mb-4">
            <label>Start Date</label>
            <input type="date" name="start_date"
                value="{{ old('start_date', $employees->start_date) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label>Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="Active" {{ old('status', $employees->status) == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status', $employees->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="On Leave" {{ old('status', $employees->status) == 'On Leave' ? 'selected' : '' }}>On Leave</option>
            </select>
        </div>

        <!-- Phone -->
        <div class="mb-4">
            <label>Phone</label>
            <input type="text" name="phone"
                value="{{ old('phone', $employees->phone) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Location -->
        <div class="mb-4">
            <label>Location</label>
            <input type="text" name="location"
                value="{{ old('location', $employees->location) }}"
                class="w-full border rounded p-2">
        </div>

        <!-- Current Profile Image -->
        @if($employees->profile)
            <div class="mb-4">
                <label>Current Profile</label><br>
                <img src="{{ asset('storage/'.$employees->profile) }}"
                    class="w-32 h-32 object-cover rounded border">
            </div>
        @endif

        <!-- New Profile Image -->
        <div class="mb-4">
            <label>Change Profile</label>
            <input type="file" name="profile"
                class="w-full border rounded p-2">
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Update Employee
        </button>

    </form>

</div>

@endsection