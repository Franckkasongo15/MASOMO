<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="w-full  h-full   place-items-center mt-32">
        <div class="   w-110 h-152  shadow-2xl shadow-gray-300 content-center text-center rounded-sm" >
            <h2 class="text-5xl mb-8 font-bold p  "> Connexion </h2>
            <div class="w-full  space-y-3 ">
                <h2 class="text-left ml-7">Mot de passe </h2>
                <input class="w-96 border-1  border-amber-500   rounded-sm  p-3  focus:outline-none   focus:border-2 focus:border-amber-600" type="email" placeholder="Entrer votre email ">

                <h2 class="text-left ml-7">Adress mail</h2>
                <input class="w-96 border-1  border-amber-500   rounded-sm  p-3  focus:outline-none   focus:border-2 focus:border-amber-600 "   placeholder="Entrer votre mot de passe " >
            </div>
            <button type="submit" class="p-3 mt-10 w-4/6 text-white bg-sky-500 rounded-full">Se connecter </button>


            <div class="flex  items-center pl-5 pr-5">
                <hr class=" mt-10 mb-10 border-amber-500 w-full h-1 pl-2">
                <span class="pr-2 pl-2">OU</span>
                <hr class=" mt-10 mb-10 border-amber-500 w-full h-1 pr-2">
            </div>


            <button type="submit" class="p-3  w-4/6  border-2 border-sky-500 rounded-full"> Reinitiliser le mot de passe </button>

        </div>

    </div>

</body>
</html>
