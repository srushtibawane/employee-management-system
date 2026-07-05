@extends('layouts.app')

@section('title', 'Settings')

@section('header')
<header class="bg-white shadow-md px-4 md:px-6 py-4 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

                <div class="mt-10 md:mt-0">
                    <h1 class="text-2xl font-bold text-gray-700">
                        {{ $pageTitle ?? 'Settings' }}
                    </h1>
                    <p class="text-gray-500">Manage your account and application preferences.</p>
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
            <button class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg transition">
                Save Changes
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Profile Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Name</label>
                        <input type="text" class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 focus:border-teal-500 focus:outline-none" placeholder="Your name" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Email</label>
                        <input type="email" class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 focus:border-teal-500 focus:outline-none" placeholder="you@example.com" />
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Preferences</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-gray-200 p-4">
                        <div>
                            <h4 class="font-semibold text-gray-700">Notifications</h4>
                            <p class="text-sm text-gray-500">Receive updates and alerts.</p>
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="rounded text-teal-600 focus:ring-teal-500" checked />
                            <span class="text-sm text-gray-600">Enabled</span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-gray-200 p-4">
                        <div>
                            <h4 class="font-semibold text-gray-700">Dark Mode</h4>
                            <p class="text-sm text-gray-500">Switch theme for better night visibility.</p>
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="rounded text-teal-600 focus:ring-teal-500" />
                            <span class="text-sm text-gray-600">Off</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
