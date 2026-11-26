<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestão de Usuários
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">
                        Usuários cadastrados
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left">Nome</th>
                                    <th class="px-4 py-3 text-left">E-mail</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-left">Ação</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="px-4 py-3">
                                            {{ $user->name }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if ($user->active)
                                                <span class="font-medium text-green-700">
                                                    Ativo
                                                </span>
                                            @else
                                                <span class="font-medium text-red-700">
                                                    Inativo
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3">
                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.toggle', $user) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                @if ($user->active)
                                                    <button
                                                        type="submit"
                                                        style="background-color: #dc2626; color: #ffffff; padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600;"
                                                    >
                                                        Desativar
                                                    </button>
                                                @else
                                                    <button
                                                        type="submit"
                                                        style="background-color: #16a34a; color: #ffffff; padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600;"
                                                    >
                                                        Ativar
                                                    </button>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center">
                                            Nenhum usuário cadastrado.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
