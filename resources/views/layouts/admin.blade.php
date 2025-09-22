<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css') {{-- Or whatever your CSS import method is --}}
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">

    <div class="min-h-screen flex flex-col">
        <header class="bg-white shadow">
            <div class="container mx-auto px-4 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold">Admin Panel</h1>
                <nav class="space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                    <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:underline">Products</a>
                </nav>
            </div>
        </header>

        <main class="flex-grow container mx-auto px-4 py-6">
            @yield('content')
        </main>

        <footer class="bg-white border-t mt-8">
            <div class="container mx-auto px-4 py-4 text-sm text-gray-600 text-center">
                &copy; {{ now()->year }} Admin Panel
            </div>
        </footer>
    </div>

</body>
</html>
