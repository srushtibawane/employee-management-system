@extends('layouts.app')

@section('title', 'Leave')

@section('header')
    <header class="bg-white shadow-md px-4 md:px-6 py-4 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

                <div class="mt-10 md:mt-0">
                    <h1 class="text-2xl font-bold text-gray-700">
                        {{ $pageTitle ?? 'Leave' }}
                    </h1>
                    <p class="text-gray-500">Manage leave requests and approved time off.</p>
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
        <div class="flex flex-col sm:flex-row justify-end items-start sm:items-center  mb-6">
            <button
                class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg transition">
                New Leave Request
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">Requests Pending</p>
                <h2 class="text-3xl font-bold mt-2">14</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">Approved</p>
                <h2 class="text-3xl font-bold mt-2">28</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">Rejected</p>
                <h2 class="text-3xl font-bold mt-2">4</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                <p class="text-gray-500">This Month</p>
                <h2 class="text-3xl font-bold mt-2">42</h2>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px]">
                    <thead>
                        <tr class="border-b text-left text-gray-600">
                            <th class="py-3">Employee</th>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-4">Aman Sharma</td>
                            <td>Vacation</td>
                            <td>Jun 12 - Jun 15</td>
                            <td><span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">Pending</span></td>
                            <td><button class="text-blue-600 hover:underline">Review</button></td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-4">Priya Verma</td>
                            <td>Sick Leave</td>
                            <td>Jun 9 - Jun 11</td>
                            <td><span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">Approved</span></td>
                            <td><button class="text-blue-600 hover:underline">Review</button></td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4">Rajat Bawane</td>
                            <td>Personal</td>
                            <td>Jun 3</td>
                            <td><span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">Rejected</span></td>
                            <td><button class="text-blue-600 hover:underline">Review</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
