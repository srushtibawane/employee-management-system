<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">

        <style>
            body {
                font-family: 'Poppins', sans-serif;
            }

            .title-font {
                font-family: 'Great Vibes', cursive;
            }
        </style>
</head>

<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-teal-600 shadow-lg">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <h1 class="text-2xl sm:text-4xl font-bold text-white title-font">
                Employee Management System
            </h1>

            <div class="space-x-3">
                <a href="/signin"
                    class="px-5 py-2 bg-white text-teal-600 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Sign In
                </a>

                <a href="/register"
                    class="px-5 py-2 bg-yellow-400 text-gray-900 rounded-lg font-semibold hover:bg-yellow-300 transition">
                    Register
                </a>
            </div>

        </div>
    </div>
</nav>

<!-- Hero Section -->

<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="grid lg:grid-cols-2 gap-10 items-center">

        <div>

            <h1 class="text-5xl font-bold text-gray-800 leading-tight">

                Manage Employees
                <span class="text-teal-600">
                    Efficiently
                </span>

            </h1>

            <p class="mt-6 text-lg text-gray-600">

                A modern Employee Management System built using Laravel,
                Tailwind CSS, MySQL, and JavaScript. Manage employee records,
                departments, attendance, and user roles through a secure and
                responsive web application.

            </p>

            <div class="mt-8 flex gap-4">

                <a href="/signin"
                    class="bg-teal-600 text-white px-8 py-3 rounded-lg hover:bg-teal-700 transition">

                    Sign In

                </a>

                <a href="/register"
                    class="border-2 border-teal-600 text-teal-600 px-8 py-3 rounded-lg hover:bg-teal-600 hover:text-white transition">

                    Register

                </a>

            </div>

        </div>

        <div>

           <img src="{{ asset('image/Employee-Management-System.jpg') }}" alt="Employee Management System"class="w-full">

        </div>

    </div>

</section>

<!-- Features -->

<section class="bg-white py-20">

<div class="max-w-7xl mx-auto px-6">

<h2 class="text-4xl font-bold text-center mb-12">

Key Features

</h2>

<div class="grid md:grid-cols-3 gap-8">

<div class="bg-gray-50 rounded-xl shadow-md p-8 text-center">

<div class="text-5xl mb-4">👨‍💼</div>

<h3 class="text-xl font-semibold">

Employee Records

</h3>

<p class="mt-3 text-gray-600">

Manage employee information with complete CRUD operations.

</p>

</div>

<div class="bg-gray-50 rounded-xl shadow-md p-8 text-center">

<div class="text-5xl mb-4">🏢</div>

<h3 class="text-xl font-semibold">

Departments

</h3>

<p class="mt-3 text-gray-600">

Assign employees to departments and manage roles.

</p>

</div>

<div class="bg-gray-50 rounded-xl shadow-md p-8 text-center">

<div class="text-5xl mb-4">📊</div>

<h3 class="text-xl font-semibold">

Reports

</h3>

<p class="mt-3 text-gray-600">

Generate employee reports and monitor system activity.

</p>

</div>

</div>

</div>

</section>

<!-- Footer -->

<footer class="bg-teal-600 text-white text-center py-5">

<p>

© 2026 Employee Management System | Developed by Srushti Bawane

</p>

</footer>

</body>
</html>