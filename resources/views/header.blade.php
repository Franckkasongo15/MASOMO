<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css'])
    <title>@yield('title')</title>
</head>

<body class="    flex flex-col  ">
    <header  class=" h-20  flex  content-center justify-between pl-32  top-0 w-full fixed  z-50    ">
        <a href="{{route('home')}}" class=" content-center text-4xl font-bold  border-r pr-5  border-orange-400 ">Masomo</a>
        <ul class=" items-center flex   gap-10 justify-end  pr-32 text-gray-600 font-bold  ">
            <li class="place-items-center">
                <a  class="{{request()->routeIs('home') ? 'text-black': 'text-gray-600' }}" href="{{route('home')}}">ACCEUIL</a>
                <svg id="link_1_svg"  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="orange" class="size-3  {{request()->routeIs('home') ? 'block': 'hidden' }}  ">
                    <circle cx="12" cy="12" r="12"  />
                </svg>
            </li>

            <li class="place-items-center">
                <a  class="{{request()->routeIs('about') ? 'text-black': 'text-gray-600' }}" href="{{route('about')}}">Á propos</a>
                <svg id="link_1_svg"  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="orange" class="size-3  {{request()->routeIs('about') ? 'block': 'hidden' }}  ">
                    <circle cx="12" cy="12" r="12"  />
                </svg>
            </li>

            <li class="place-items-center">
                <a  class="{{request()->routeIs('news') ? 'text-black': 'text-gray-600' }}" href="{{route('news')}}">News</a>
                <svg id="link_1_svg"  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="orange" class="size-3  {{request()->routeIs('news') ? 'block': 'hidden' }}  ">
                    <circle cx="12" cy="12" r="12"  />
                </svg>
            </li>
            <li> <a href="#">INSCRIPTION </a> </li>
            <li> <a href="{{route('auth')}}"> <button class="bg-sky-500 text-white items-center p-3 rounded-md "> Se connecter  </button></a> </li>
        </ul>
    </header>
