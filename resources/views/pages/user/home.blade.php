<x-user.layout>
    <x-slot:title>Home</x-slot:title>
    <x-slot:hero>
        <!-- Hero Section (Tanpa DaisyUI) -->
        <div class="relative min-h-screen bg-cover bg-center flex items-center justify-center"
            style="background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794');">

            <!-- Overlay -->


            <!-- Content -->
            <div class="relative z-10 text-center text-white px-6">
                <div class="max-w-lg mx-auto">
                    <h1 class="mb-5 text-xl font-semibold md:text-3xl lg:text-4xl">
                        Welcome to Library App
                    </h1>
                    <p class="mb-5 text-sm md:text-base">
                        Choose from a wide range of popular books from all the categories you want here.
                    </p>
                    <a href="#books"
                        class="inline-block px-4 py-2 text-sm font-medium bg-gray-800 text-white rounded hover:bg-gray-700 transition">
                        Check Our Books
                    </a>
                </div>
            </div>
        </div>
    </x-slot:hero>

    <!-- Section Buku -->
    <section id="books" class="py-12 px-6 md:px-16 bg-white">
        <h2 class="text-2xl font-semibold mb-6 text-center">📚 Buku Pilihan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $books = [
                    ['title' => 'Pemrograman Web Dasar', 'desc' => 'Belajar HTML, CSS, dan PHP untuk pemula.', 'img' => 'https://picsum.photos/300/200?random=1'],
                    ['title' => 'Belajar Laravel', 'desc' => 'Panduan membangun aplikasi dengan Laravel.', 'img' => 'https://picsum.photos/300/200?random=2'],
                    ['title' => 'Algoritma & Struktur Data', 'desc' => 'Dasar-dasar logika pemrograman.', 'img' => 'https://picsum.photos/300/200?random=3'],
                    ['title' => 'Desain UI/UX Modern', 'desc' => 'Membuat tampilan aplikasi yang menarik.', 'img' => 'https://picsum.photos/300/200?random=4'],
                ];
            @endphp

            @foreach ($books as $book)
                <div class="bg-gray-50 p-4 rounded-lg shadow hover:shadow-md transition">
                    <img src="{{ $book['img'] }}" alt="{{ $book['title'] }}" class="w-full h-40 object-cover rounded mb-3">
                    <h3 class="text-lg font-semibold mb-2">{{ $book['title'] }}</h3>
                    <p class="text-sm text-gray-600">{{ $book['desc'] }}</p>
                    <button class="mt-3 px-3 py-1 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">Lihat</button>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section Kategori -->
    <section id="categories" class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-bold mb-6 text-center">📖 Kategori Buku</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 shadow rounded-lg text-center hover:shadow-md transition">
                    <p class="font-semibold">Fiksi</p>
                </div>
                <div class="bg-white p-6 shadow rounded-lg text-center hover:shadow-md transition">
                    <p class="font-semibold">Non-Fiksi</p>
                </div>
                <div class="bg-white p-6 shadow rounded-lg text-center hover:shadow-md transition">
                    <p class="font-semibold">Sejarah</p>
                </div>
                <div class="bg-white p-6 shadow rounded-lg text-center hover:shadow-md transition">
                    <p class="font-semibold">Teknologi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Sederhana -->
  

    <x-slot:scripts>
        <!-- Script Toggle Menu -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const navButton = document.getElementById('navButton');
                const navMenu = document.getElementById('navMenu');

                navButton.addEventListener('click', () => {
                    navMenu.classList.toggle('hidden');
                    navMenu.classList.toggle('flex');
                });
            });
        </script>
    </x-slot:scripts>
</x-user.layout>