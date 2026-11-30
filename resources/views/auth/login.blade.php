<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-gray-800">Bem-vindo!</h2>
        <p class="font-medium text-gray-500">Acesse sua agenda eletrônica</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('error'))
        <div class="mb-4 animate-bounce rounded-r-xl border-l-4 border-red-500 bg-red-50 p-4 text-sm font-bold text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="relative">
            <label for="email" class="ml-2 text-xs font-bold uppercase text-gray-400">E-mail</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring focus:ring-indigo-200" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-6">
            <label for="password" class="ml-2 text-xs font-bold uppercase text-gray-400">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring focus:ring-indigo-200" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="mt-6 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm font-medium text-gray-600">Lembrar-me</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-indigo-600 transition-colors hover:text-indigo-900" href="{{ route('password.request') }}">Esqueceu a senha?</a>
            @endif
        </div>
        <div class="mt-10">
            <button type="submit" class="w-full transform rounded-2xl bg-indigo-600 py-4 font-black uppercase tracking-widest text-white shadow-lg transition-all duration-300 hover:scale-105 hover:bg-indigo-700 active:scale-95">Entrar no Sistema</button>
        </div>
        <div class="mt-8 border-t border-gray-100 pt-6 text-center">
            <p class="text-sm text-gray-500">Não tem uma conta?</p>
            <a href="{{ route('register') }}" class="mt-2 inline-block text-xs font-black uppercase tracking-tighter text-indigo-600 hover:underline">Criar conta agora</a>
        </div>
    </form>
</x-guest-layout>
