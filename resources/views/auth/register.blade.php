<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-gray-800">Crie sua Conta</h2>
        <p class="font-medium text-gray-500">Comece a organizar sua agenda hoje</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="relative">
            <label for="name" class="ml-2 text-xs font-bold uppercase text-gray-400">Nome Completo</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Ex: João Silva" class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring focus:ring-indigo-200" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div class="relative mt-6">
            <label for="email" class="ml-2 text-xs font-bold uppercase text-gray-400">E-mail</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="seu@email.com" class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring focus:ring-indigo-200" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="relative mt-6">
            <label for="password" class="ml-2 text-xs font-bold uppercase text-gray-400">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring focus:ring-indigo-200" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="relative mt-6">
            <label for="password_confirmation" class="ml-2 text-xs font-bold uppercase text-gray-400">Confirmar Senha</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring focus:ring-indigo-200" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        <div class="mt-10">
            <button type="submit" class="w-full transform rounded-2xl bg-indigo-600 py-4 font-black uppercase tracking-widest text-white shadow-lg transition-all duration-300 hover:scale-105 hover:bg-indigo-700 active:scale-95">Finalizar Cadastro</button>
        </div>
        <div class="mt-8 border-t border-gray-100 pt-6 text-center">
            <p class="text-sm text-gray-500">Já possui uma conta?</p>
            <a href="{{ route('login') }}" class="mt-2 inline-block text-xs font-black uppercase tracking-tighter text-indigo-600 hover:underline">Fazer Login</a>
        </div>
    </form>
</x-guest-layout>
