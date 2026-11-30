<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-gray-800">Recuperar Senha</h2>
        <p class="font-medium text-gray-500">Enviaremos um link para você redefinir sua senha</p>
    </div>

    <div class="mb-6 text-sm leading-relaxed text-gray-600">
        Esqueceu sua senha? Sem problemas. Basta nos informar seu endereço de e-mail e enviaremos um link de redefinição que permitirá que você escolha uma nova.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="relative">
            <label for="email" class="ml-2 text-xs font-bold uppercase text-gray-400">Seu E-mail</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="seu@email.com" class="mt-1 block w-full rounded-2xl border-gray-100 bg-gray-50 py-3 shadow-sm transition-all focus:border-indigo-500 focus:ring focus:ring-indigo-200" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-10">
            <button type="submit" class="w-full transform rounded-2xl bg-indigo-600 py-4 font-black uppercase tracking-widest text-white shadow-lg transition-all duration-300 hover:scale-105 hover:bg-indigo-700 active:scale-95">Enviar Link de Recuperação</button>
        </div>
        <div class="mt-8 border-t border-gray-100 pt-6 text-center">
            <a href="{{ route('login') }}" class="inline-block text-xs font-black uppercase tracking-tighter text-indigo-600 hover:underline">Voltar para o Login</a>
        </div>
    </form>
</x-guest-layout>
