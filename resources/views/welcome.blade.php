<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])  {{-- INI WAJIB --}}
</head>

<body>

    <!-- Navbar -->
    <div class="navbar bg-base-100 px-8 shadow-md">
        <div class="flex-1">
            <a class="text-xl font-bold">Library App</a>
        </div>
        <div class="flex-none space-x-2">
            <a href="#" class="btn btn-ghost">Home</a>
            <a href="#" class="btn btn-ghost">Book</a>
            <a href="#" class="btn btn-outline btn-sm">Login</a>
            <a href="#" class="btn btn-primary btn-sm">Register</a>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero min-h-screen" style="background-image: url('wallhaven.jpg');">
        <div class="hero-overlay bg-black bg-opacity-60"></div>
        <div class="hero-content text-center text-neutral-content">
            <div class="max-w-md">
                <h1 class="mb-5 text-4xl font-bold text-white">Welcome to Library App</h1>
                <p class="mb-5 text-white">
                    Choose from a wide range of popular books from all the categories you want here.
                </p>
                <a href="#" class="btn bg-white text-black hover:bg-gray-200 font-semibold">Check Our Books</a>
            </div>
        </div>
    </div>

</body>
</html>