

    <header  class="  md:flex w-full     ">
        <nav  id="nav-pc" class="hidden h-20  md:flex  content-center justify-between pl-32  top-0 w-full fixed bg-white z-50">
            <a href="{{route('home')}}" class=" content-center text-4xl font-bold  border-r pr-5  border-orange-400 ">Masomoooo</a>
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
                <li>

                    @auth
                        <div class="flex">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                 class="size-20">
                                <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75
                            12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716
                            9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12
                            15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0
                            1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd"
                                />
                            </svg>
                            <span class="space-x-0  content-center text-black">
                            <h2 class=" " >{{auth()->user()->name}}</h2>
                            <h2 class="" >{{auth()->user()->email}}</h2>
                        </span>

                        </div>

                    @endauth

                    @guest
                        <a href="{{route('auth')}}"> <button class="bg-sky-500 text-white items-center p-3 rounded-md "> Se connecter </button></a>
                    @endguest
                </li>
            </ul>
        </nav>

        <nav class="w-full bg-white md:hidden flex justify-between h-20  fixed top-0 z-50 px-4">
            <ul class="md:hidden pl-4 grid place-items-center justify-start    w-full ">
                <li class="justify-center font-bold size-10">
                    <a href="{{route('home')}}" class=" content-center text-4xl font-bold  border-r pr-5  border-orange-400 ">Masomoooo</a>
                </li>
            </ul>

            <div class=" flex md:hidden  ">
                <button type="button" id="burger-button"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400
                            hover:text-gray-700 hover:bg-gray-100 focus:outline-none"
                        aria-expanded="false">

                    <svg id="icon-open" class="h-6 w-6 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4
                                6h16M4 12h16M4 18h16" />
                    </svg>

                    <svg id="icon-close" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6
                                18L18 6M6 6l12 12" />
                    </svg>

                </button>
            </div>

            <nav id="mobile-menu" class="hidden md:hidden">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="#about" class="block px-3 py-2 text-base font-medium">À Propos Mobile</a>
                </div>
            </nav>
        </nav>


    </header>
