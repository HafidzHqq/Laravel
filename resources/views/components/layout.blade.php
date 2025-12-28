<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
      @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>
<body class="bg-gradient-to-b from-white via-slate-100 to-gray-400 min-h-screen">

<div class="min-h-full">
    <x-Navbar ></x-Navbar>
    <x-Header >{{ $title }}</x-Header>
     <main class="py-10 px-40 ">
    {{ $slot }}
    </main>


<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</body>
</html>