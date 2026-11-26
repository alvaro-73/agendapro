<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('📂 Minha Agenda') }}
            </h2>

            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('contacts.export.pdf') }}"
                   class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-full font-bold text-white uppercase tracking-widest hover:bg-indigo-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    📄 Exportar PDF
                </a>

                <a href="{{ route('contacts.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-full font-bold text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <span class="mr-2">+</span> Adicionar Contato
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Barra de Busca Moderna -->
            <div class="mb-8">
                <form action="{{ route('contacts.index') }}" method="GET"
                      class="flex items-center gap-3">

                    <div class="relative flex-1 min-w-0">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Buscar por nome ou e-mail..."
                            class="w-full pl-12 pr-20 py-4 rounded-2xl border border-gray-200 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300 bg-white"
                        >

                        <!-- Ícone de Lupa -->
                        <div class="absolute inset-y-0 left-4 flex items-center text-gray-400 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <!-- Botão Limpar -->
                        @if($search)
                            <a href="{{ route('contacts.index') }}"
                               class="absolute inset-y-0 right-4 flex items-center text-sm text-gray-400 hover:text-red-500 transition-colors">
                                Limpar
                            </a>
                        @endif
                    </div>

                    <!-- Botão Buscar -->
                    <button type="submit"
                            class="shrink bg-indigo-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-md">
                        Buscar
                    </button>
                </form>
            </div>

            <!-- Grid de Contatos -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($contacts as $contact)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 group">
                        <div class="p-6">
                            <div class="flex items-center mb-6">

                                <!-- Foto do contato ou inicial -->
                                <div class="w-14 h-14 rounded-2xl shadow-lg overflow-hidden transform group-hover:rotate-12 transition-transform">
                                    @if($contact->photo)
                                        <img src="{{ asset('storage/' . $contact->photo) }}"
                                             alt="{{ $contact->name }}"
                                             class="w-full h-full object-contain bg-gray-100">
                                    @else
                                        <div style="width: 100%; height: 100%; background: linear-gradient(to bottom right, #6366f1, #9333ea); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 24px; line-height: 1; padding: 0; box-sizing: border-box;">
                                            {{ strtoupper(substr($contact->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                <div class="ml-4">
                                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-indigo-600 transition-colors">
                                        {{ $contact->name }}
                                    </h3>
                                    <p class="text-sm text-gray-400 font-medium">
                                        {{ $contact->type }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-3 text-gray-600">
                                <div class="flex items-center p-2 rounded-lg group-hover:bg-indigo-50 transition-colors">
                                    <span class="text-xl mr-3">📞</span>
                                    <span class="font-medium">{{ $contact->phone }}</span>
                                </div>

                                @if($contact->email)
                                    <div class="flex items-center p-2 rounded-lg group-hover:bg-indigo-50 transition-colors">
                                        <span class="text-xl mr-3">✉️</span>
                                        <span class="font-medium text-sm">{{ $contact->email }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-8 flex justify-between items-center border-t pt-4">
                                <a href="{{ route('contacts.edit', $contact) }}"
                                   class="text-indigo-600 hover:text-indigo-900 font-bold text-sm transition-all hover:underline">
                                    Editar Contato
                                </a>

                                <form action="{{ route('contacts.destroy', $contact) }}" method="POST"
                                      onsubmit="return confirm('Tem certeza que deseja excluir?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="w-10 h-10 flex items-center justify-center rounded-full text-red-500 hover:bg-red-100 transition-all transform hover:rotate-12">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center shadow-sm">
                        <div class="text-6xl mb-4">🔍</div>
                        <h3 class="text-xl font-bold text-gray-700">
                            Nenhum contato encontrado
                        </h3>
                        <p class="text-gray-500 mt-2">
                            Não encontramos resultados para "{{ $search }}".
                        </p>
                        <a href="{{ route('contacts.index') }}"
                           class="mt-4 inline-block text-indigo-600 font-bold hover:underline">
                            Ver todos os contatos
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
