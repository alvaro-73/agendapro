<x-guest-layout>

    <div class="text-center mb-8">
        <div class="text-4xl mb-3">🚀</div>

        <h2 class="text-3xl font-extrabold text-gray-800">
            Crie sua conta!
        </h2>

        <p class="text-gray-500 mt-2">
            Comece a organizar seus contatos com o AgendaPro.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nome -->
        <div>
            <x-input-label for="name" value="Nome completo" />

            <x-text-input
                id="name"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Digite seu nome"
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- E-mail -->
        <div class="mt-5">
            <x-input-label for="email" value="E-mail" />

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="Digite seu e-mail"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Senha -->
        <div class="mt-5">
            <x-input-label for="password" value="Senha" />

            <x-text-input
                id="password"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Crie uma senha"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirmar senha -->
        <div class="mt-5">
            <x-input-label for="password_confirmation" value="Confirmar senha" />

            <x-text-input
                id="password_confirmation"
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Digite sua senha novamente"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Ações -->
        <div class="mt-7">
            <x-primary-button class="w-full justify-center py-3 rounded-xl text-sm">
                Criar minha conta →
            </x-primary-button>
        </div>

    </form>

    <div class="mt-7 text-center border-t border-gray-100 pt-6">
        <p class="text-sm text-gray-500">
            Já possui uma conta?

            <a
                href="{{ route('login') }}"
                class="font-bold text-indigo-600 hover:text-indigo-800 transition"
            >
                Fazer login
            </a>
        </p>
    </div>

</x-guest-layout>
