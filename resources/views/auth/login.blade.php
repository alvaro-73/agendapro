<x-guest-layout>

    <div class="text-center mb-8">
        <div class="text-4xl mb-3">👋</div>

        <h2 class="text-3xl font-extrabold text-gray-800">
            Bem-vindo de volta!
        </h2>

        <p class="text-gray-500 mt-2">
            Acesse sua conta para continuar organizando sua agenda.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('error'))
        <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-sm text-red-600">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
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
                autocomplete="current-password"
                placeholder="Digite sua senha"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Lembrar acesso -->
        <div class="flex items-center justify-between mt-5">

            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    name="remember"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Lembrar de mim
                </span>
            </label>

            @if (Route::has('password.request'))
                <a
                    class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition"
                    href="{{ route('password.request') }}"
                >
                    Esqueceu a senha?
                </a>
            @endif

        </div>

        <!-- Botão -->
        <div class="mt-7">
            <x-primary-button class="w-full justify-center py-3 rounded-xl text-sm">
                Entrar na minha conta →
            </x-primary-button>
        </div>

    </form>

    <div class="mt-7 text-center border-t border-gray-100 pt-6">
        <p class="text-sm text-gray-500">
            Ainda não possui uma conta?

            <a
                href="{{ route('register') }}"
                class="font-bold text-indigo-600 hover:text-indigo-800 transition"
            >
                Cadastre-se
            </a>
        </p>
    </div>

</x-guest-layout>
