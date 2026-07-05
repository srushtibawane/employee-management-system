<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Employee Management System</title>

        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Google Font -->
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
    <body class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-teal-600 from-50% to-gray-200 to-50%">

        <!-- Title -->
        <h1 class="absolute top-10 text-white text-2xl sm:text-4xl md:text-5xl title-font text-center">
            Employee Management System
        </h1>

        <!-- Login Box -->
        <div class="w-[380px] max-w-[90%] bg-white mt-24 p-8 rounded shadow-xl">
            
            <h2 class="text-center text-3xl font-semibold text-gray-800 mb-6">
                <i class="fa-solid fa-user mr-2"></i> Register
            </h2>

            <form action="{{ route('registerSave') }}" method="POST">
                @csrf
                <!-- fullname -->
                <div class="mb-3">
                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        FULL NAME
                    </label>
                    <input
                        type="text" name="name"
                        placeholder="Enter Full Name"
                        class="w-full px-3 py-3 border border-gray-300 rounded focus:outline-none focus:border-teal-600"
                        required
                    >
                </div>

                <!--Email-->
                <div class="mb-3">
                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        Email
                    </label>
                    <input
                        type="email" name="email"
                        placeholder="Enter Email"
                        class="w-full px-3 py-3 border border-gray-300 rounded focus:outline-none focus:border-teal-600"
                        required
                    >
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        PASSWORD
                    </label>
                    <input
                        type="password" name="password"
                        placeholder="Enter Password"
                        class="w-full px-3 py-3 border border-gray-300 rounded focus:outline-none focus:border-teal-600"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                    CONFIRM PASSWORD
                    </label>
                    <input
                        type="password" name="password_confirmation"
                        placeholder="Confirm Password"
                        class="w-full px-3 py-3 border border-gray-300 rounded focus:outline-none focus:border-teal-600"
                        required
                    >
                </div>

                
                <!-- Sign In Button -->
                <button type="submit"class="w-full bg-teal-600 hover:bg-teal-700 text-white py-3 rounded mb-4 transition">
                    CREATE ACCOUNT
                </button>

                @if ($errors->any())
                <div class="text-red bg-teal-400">
                    <div class="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error}}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                <!-- signup Link -->
                <p class="text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="/signin" class="text-teal-600 font-medium hover:underline">
                        Sign In
                    </a>
                </p>

            </form>
        </div>

    </body>
</html>