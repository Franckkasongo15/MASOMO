<x-guest-layout>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <h2 class="text-5xl mb-8 font-bold mt-10  "> Connexion </h2>

                <!-- Email Address -->

                <div class="text-left ">
                    <x-input-label class="" for="email" :value="__('Email')" />
                    <x-text-input  placeholder="Entrer votre mot de passe " id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>


                <!-- Password -->
                <div class="mt-4 text-left ">
                    <x-input-label   for="password" :value="__('Password')" />

                    <x-text-input placeholder="Entrer votre mot de passe " id="password" class="block mt-1 w-full"
                                  type="password"
                                  name="password"
                                  required autocomplete="current-password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>





                <div class="block mt-4 ml-7 text-left">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <x-primary-button class="">
                    {{ __('Se connecter') }}
                </x-primary-button>




                <div class="flex  items-center pl-5 pr-5" >
                    <hr class=" mt-10 mb-10 border-amber-500 w-full h-1 pl-2">
                    <span class="pr-2 pl-2">OU</span>
                    <hr class=" mt-10 mb-10 border-amber-500 w-full h-1 pr-2">
                </div>


                <div class="flex items-center justify-center mt-4">


                    @if (Route::has('password.request'))


                            <button  type="submit" class="p-3  w-4/6  border-2 border-sky-500 rounded-full">
                                <a class=" " href="{{ route('password.request') }}">
                                    {{ __('Reinitiliser le mot de passe ?') }}
                                </a>
                            </button>
                    @endif
                </div>

            </form>


</x-guest-layout>



