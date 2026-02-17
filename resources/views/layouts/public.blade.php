<!DOCTYPE html>
<html lang="en">
<head>
    {{-- Head --}}
    @include('partials.head', [
        'title' => $title,
        'description' => $description,
    ])
</head>

<body class="min-h-screen flex flex-col bg-gray-100">

    {{-- Page Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer>
        @include('partials.footer')
    </footer>

    @livewireScripts
</body>
</html>
