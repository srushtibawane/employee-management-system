@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

        <!-- MOBILE MENU BUTTON -->
        <button id="menuBtn"
            class="md:hidden fixed top-4 left-4 z-50 bg-teal-600 text-white w-11 h-11 rounded-lg shadow-lg">
            <i class="fa-solid fa-bars"></i>
        </button>

      

        <!-- OVERLAY -->
        <div id="overlay"
            class="fixed inset-0 bg-black/40 hidden z-30 md:hidden"></div>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto w-full">

            <!-- NAVBAR -->
           @section('header')
            <header class="bg-white shadow-md px-4 md:px-6 py-4 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

                            <div class="mt-10 md:mt-0">
                                <h1 class="text-2xl font-bold text-gray-700">
                                    {{ $pageTitle ?? 'Dashboard' }}
                                </h1>
                                <p class="text-gray-500 text-sm"> Welcome back, {{ Auth::user()->name ?? 'Admin' }} </p>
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

            <!-- CONTENT -->
            <section class="p-4 md:p-6">

                <!-- CARDS -->
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

                    <!-- CARD -->
                    <div
                        class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

                        <div class="flex justify-between items-center">

                            <div>
                                <p class="text-gray-500">
                                    Total Employees
                                </p>

                                <h2 class="text-3xl font-bold mt-2">
                                    250
                                </h2>
                            </div>

                            <div
                                class="w-16 h-16 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center">

                                <i class="fa-solid fa-users text-2xl"></i>

                            </div>

                        </div>

                    </div>

                    <!-- CARD -->
                    <div
                        class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

                        <div class="flex justify-between items-center">

                            <div>
                                <p class="text-gray-500">
                                    Present Today
                                </p>

                                <h2 class="text-3xl font-bold mt-2">
                                    220
                                </h2>
                            </div>

                            <div
                                class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center">

                                <i
                                    class="fa-solid fa-user-check text-2xl"></i>

                            </div>

                        </div>

                    </div>

                    <!-- CARD -->
                    <div
                        class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

                        <div class="flex justify-between items-center">

                            <div>
                                <p class="text-gray-500">
                                    On Leave
                                </p>

                                <h2 class="text-3xl font-bold mt-2">
                                    12
                                </h2>
                            </div>

                            <div
                                class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center">

                                <i
                                    class="fa-solid fa-calendar-days text-2xl"></i>

                            </div>

                        </div>

                    </div>

                    <!-- CARD -->
                    <div
                        class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">

                        <div class="flex justify-between items-center">

                            <div>
                                <p class="text-gray-500">
                                    Departments
                                </p>

                                <h2 class="text-3xl font-bold mt-2">
                                    8
                                </h2>
                            </div>

                            <div
                                class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">

                                <i
                                    class="fa-solid fa-building text-2xl"></i>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- TABLE + ACTIVITY -->
                <div class="grid lg:grid-cols-3 gap-6 mt-8">

                    <!-- TABLE -->
                    <div
                        class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">

                        <div
                            class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-5">

                            <h2 class="text-xl font-bold text-gray-700">
                                Employees
                            </h2>

                            <button
                                class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg transition">
                                Add Employee
                            </button>

                        </div>

                        <!-- TABLE -->
                        <div class="overflow-x-auto">

                            <table class="w-full min-w-[600px]">

                                <thead>

                                    <tr
                                        class="border-b text-left text-gray-600">

                                        <th class="py-3">Name</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <tr
                                        class="border-b hover:bg-gray-50 transition">

                                        <td class="py-4">Rajat Bawane</td>
                                        <td>Development</td>

                                        <td>
                                            <span
                                                class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                                                Active
                                            </span>
                                        </td>

                                        <td>
                                            <button
                                                class="text-blue-600 hover:underline">
                                                View
                                            </button>
                                        </td>

                                    </tr>

                                    <tr
                                        class="border-b hover:bg-gray-50 transition">

                                        <td class="py-4">Aman Sharma</td>
                                        <td>HR</td>

                                        <td>
                                            <span
                                                class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">
                                                Leave
                                            </span>
                                        </td>

                                        <td>
                                            <button
                                                class="text-blue-600 hover:underline">
                                                View
                                            </button>
                                        </td>

                                    </tr>

                                    <tr class="hover:bg-gray-50 transition">

                                        <td class="py-4">Priya Verma</td>
                                        <td>Finance</td>

                                        <td>
                                            <span
                                                class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                                                Active
                                            </span>
                                        </td>

                                        <td>
                                            <button
                                                class="text-blue-600 hover:underline">
                                                View
                                            </button>
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- RECENT ACTIVITY -->
                    <div class="bg-white rounded-2xl shadow-md p-6">

                        <h2
                            class="text-xl font-bold text-gray-700 mb-6">
                            Recent Activity
                        </h2>

                        <div class="space-y-5">

                            <div class="flex gap-4">

                                <div
                                    class="w-11 h-11 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center">

                                    <i class="fa-solid fa-user-plus"></i>

                                </div>

                                <div>
                                    <h3 class="font-semibold">
                                        New Employee Added
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        2 minutes ago
                                    </p>
                                </div>

                            </div>

                            <div class="flex gap-4">

                                <div
                                    class="w-11 h-11 bg-green-100 text-green-600 rounded-full flex items-center justify-center">

                                    <i class="fa-solid fa-check"></i>

                                </div>

                                <div>
                                    <h3 class="font-semibold">
                                        Attendance Updated
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        15 minutes ago
                                    </p>
                                </div>

                            </div>

                            <div class="flex gap-4">

                                <div
                                    class="w-11 h-11 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">

                                    <i
                                        class="fa-solid fa-money-check-dollar"></i>

                                </div>

                                <div>
                                    <h3 class="font-semibold">
                                        Payroll Generated
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        1 hour ago
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>

        </main>

    </div>


@endsection