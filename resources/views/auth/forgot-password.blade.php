<x-guest-layout>

    <div class="text-center mb-8">
        <div class="text-4xl mb-3">🔐</div>

        <h2 class="text-3xl font-extrabold text-gray-800">
            Recuperar senha
        </h2>

        <p class="text-gray-500 mt-2 text-sm leading-relaxed">
            Não se preocupe! Informe seu e-mail e enviaremos um link para você criar uma nova senha.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- E-mail -->
        <div>
            <x-input-label for="email" value="E-mail" />

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Digite seu e-mail cadastrado"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Botão -->
        <div class="mt-7">
            <x-primary-button class="w-full justify-center py-3 rounded-xl text-sm">
                Enviar link de recuperação →
            </x-primary-button>
        </div>
    </form>

    <!-- Voltar ao login -->
    <div class="mt-7 text-center border-t border-gray-100 pt-6">
        <a
            href="{{ route('login') }}"
            class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition"
        >
            ← Voltar para o login
        </a>
    </div>

</x-guest-layout>
