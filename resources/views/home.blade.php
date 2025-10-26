<x-app-layout>
    @include('layouts.navbar')

    <div class="w-full ">
        <div class="   bg-gray-50       ">
            <main class=" mt-20 flex-grow  relative ">
                <img class="z-40" src="{{asset('img/topsphere-media-5uhOqA194JQ-unsplash.jpg')}}" alt="#" >
                <div class="absolute inset-0 text-6xl font-bold text-white w-3/5 pt-40 pl-32 pr-32 ">
                    <div>
                        <p>Puisque vos enfants merite une bonne formation,</p>
                        <p>Choisissez pour  eux <span class="text-orange-400" >MASOMO </span>  reconnus pour  sa formation de qualitée</p>
                    </div>
                    <div class="mt-10">
                        <div>
                            <div class="text-2xl font-light gap-y-36 ">
                                Preparer l'avenir de vos enfant en  choisissant
                            </div>
                            <div class="text-2xl font-light gap-y-36 ">
                                le meuilleur de la formation en RDC
                            </div>

                        </div>

                        <button class="bg-sky-500 text-white  items-center p-3 pl-4 pr-4 rounded-md mt-5  text-2xl flex" type="button" >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z" clip-rule="evenodd" />
                            </svg>

                            s'inscrire
                        </button>
                    </div>

                </div>
            </main>



            <div class="mt-20  justify-center flex-col col-1 justify-items-center  w-full  mb-10">
                <h2 class="text-center  text-2xl  font-light text-orange-400 mb-10 "> Complexe scolaire MASOMO</h2>

                <p class=" text-center w-5/12  font-bold text-3xl text-blue-950">
                    Masomo est une  ecole  chretienne agrée catholique reconu comme ecole de reference qui propose plusieurs cycle de formations reputé pour sa formation de qualité   le tout au tour des ses valeurs  qui sont la discipline, le travail, courage
                </p>
                <hr class=" mt-10 mb-10 bg-orange-400 w-0.5 h-25">

                <div class="w-full  h-96 mb-20  " >
                    <div class="relative w-full overflow-hidden   h-full ">
                        <div id="carousel-container" class="flex transition-transform duration-500 ease-in-out space-x-16  scrollbar-hidden   h-full    ">
                            <div class="flex-shrink-0 w-5/12 h-110 bg-blue-950">Div 1</div>
                            <div class="flex-shrink-0 w-5/12 h-110 bg-blue-950">Div 2</div>
                            <div class="flex-shrink-0 w-5/12 h-110 bg-blue-950">Div 3</div>
                            <div class="flex-shrink-0 w-5/12 h-110 bg-blue-950">Div 4</div>
                        </div>

                        <button id="prev-btn" class="absolute top-1/2 -translate-y-1/2 left-0 z-10 border-4 border-gray-400 bg-blue-950   text-white p-2 rounded-full h-28  w-28 ">
                            &#10094;
                        </button>
                        <button id="next-btn" class="absolute top-1/2 -translate-y-1/2 right-0 z-10  text-white p-2 rounded-full  border-4 border-gray-400 bg-blue-950 h-28  w-28  ">
                            &#10095;
                        </button>

                        <div id="indicators" class=" mt-10 absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2 ">
                        </div>
                    </div>

                </div>
            </div>



            <div class="text-center  ">
                <h1 class="text-5xl font-bold  mt-10 mb-5">Recent posts</h1>
                <span class="font-light text-gray-400 mb-5">voici les quelques actualitées du complexe scolaire Masomo qui peuvent vous aider</span>

                <div class="flex justify-center gap-x-12 mt-5 mb-10   h-160  ">
                    <div class=" w-3/12   h-80">
                        <img class="rounded-md max-w-full h-full object-cover" src="{{asset('img/chase-clark-T69h1_YfR-w-unsplash.jpg')}}" alt="#" >
                        <div class="mt-5">
                            <h1 class="text-left font-bold text-3xl " >Hello word pour tout le monde </h1>
                            <p class="text-left mt-5">
                                lorem ldfjdljfodfj efoenfoenf feonoenreo noenfeone nfoenfoenfoe fnofneofnoenfe nofenfoenfenfne oneofnoefn onfoenfonefonefneonfofne oneonfen
                            </p>

                            <p class="flex justify-between mt-5">
                        <span class="flex gap-x-5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                            </svg>
                            le 31/09/2026
                        </span>
                                <button class="text-sky-500 font-bold">Lire plus</button>
                            </p>


                        </div>
                    </div>


                    <div class=" w-3/12   h-80">
                        <img class="rounded-md max-w-full h-full object-cover" src="{{asset('img/santi-vedri-O5EMzfdxedg-unsplash.jpg')}}" alt="#" >
                        <div class="mt-5">
                            <h1 class="text-left font-bold text-3xl " >Hello word pour tout le monde </h1>
                            <p class="text-left mt-5">
                                lorem ldfjdljfodfj efoenfoenf feonoenreo noenfeone nfoenfoenfoe fnofneofnoenfe nofenfoenfenfne oneofnoefn onfoenfonefonefneonfofne oneonfen
                            </p>

                            <p class="flex justify-between mt-5">
                        <span class="flex gap-x-5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                            </svg>
                            le 31/09/2026
                        </span>
                                <button class="text-sky-500 font-bold">Lire plus</button>
                            </p>


                        </div>
                    </div>

                    <div class=" w-3/12   h-80">
                        <img class="rounded-md max-w-full h-full object-cover" src="{{asset('img/bargain-stylish-empty-deal-coworker.jpg')}}" alt="#" >
                        <div class="mt-5">
                            <h1 class="text-left font-bold text-3xl " >Hello word pour tout le monde </h1>
                            <p class="text-left mt-5">
                                lorem ldfjdljfodfj efoenfoenf feonoenreo noenfeone nfoenfoenfoe fnofneofnoenfe nofenfoenfenfne oneofnoefn onfoenfonefonefneonfofne oneonfen
                            </p>

                            <p class="flex justify-between mt-5">
                        <span class="flex gap-x-5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                            </svg>
                            le 31/09/2026
                        </span>
                                <button class="text-sky-500 font-bold">Lire plus</button>
                            </p>


                        </div>
                    </div>

                </div>
            </div>

        </div>








        <div class=" relative flex justify-between pl-32 pr-32  mt-96 mb-32  ">
            <div class="   w-full" >
                <div class="flex  items-center  text-4xl gap-x-5 font-bold text-sky-500   ">
                    <hr class="w-12 rounded-sm p-0 m-0 h-2 border-0 bg-sky-500 start-6/12 " >
                    FAQ
                </div>

                <p class=" text-5xl ">
                    Recevez de reponses au questions le plus poser par les utilisateurs
                </p>
            </div>

            <div class="h-96  w-full space-y-5">

                <details class=" border-1  border-amber-100    rounded-md p-5  ">
                    <summary class="  mr-32  ">
                        Comment prendre une inscription pour les nouveaux  ?
                    </summary>
                    Vous devez remplire le formulaire en ligne disponible sur notre application avec les informations authentique
                </details>

                <details class=" border-1  border-amber-100    rounded-md p-5  ">
                    <summary class="  mr-32  ">
                        Apres inscription en ligne sur la platforme que doit-je faire ?
                    </summary>
                    Rende-vous a l'administration de l'ecole pour confirmer votre inscription
                </details>

                <details class=" border-1  border-amber-100    rounded-md p-5  ">
                    <summary class="  mr-32  ">
                        Comment consulter les resultats sur la platforme ?
                    </summary>
                    Connecter vous avec votre adress mail de le mots de passe fournit par l'etablissement et assurer vous d'etre en ordre avec tout les fraits  exiger
                </details>

                <details class=" border-1  border-amber-100    rounded-md p-5  ">
                    <summary class="  mr-32  ">
                        Les informations disponible sur le site sont mises á jour ?
                    </summary>
                    Les informations disponible sur le site sont  mises á jour á une frequence de plus au moins 48h
                </details>
            </div>
        </div>
    </div>




    @vite(['resources/js/script.js'])
    @include('footer')

</x-app-layout>



