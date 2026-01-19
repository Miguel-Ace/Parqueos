<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body class="">
    {{-- @livewire('components.nav') --}}

    <main class="grid grid-cols-8 h-screen">
        @livewire('components.aside')

        <div class="col-span-8 xl:col-span-7 bg-slate-500 text-white">         
            @livewire('components.nav')
            
            {{$slot}}
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>