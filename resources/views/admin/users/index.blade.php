<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Usuarios</h2>

            <a href="{{ route('admin.users.create') }}"
               class="px-4 py-2 rounded text-white"
               style="background:#111827;color:#ffffff;border:1px solid #111827;">
                Crear usuario
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 text-green-700 bg-green-100 border border-green-200 rounded p-3">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2 pr-2">ID</th>
                                <th class="py-2 pr-2">Nombre</th>
                                <th class="py-2 pr-2">Email</th>
                                <th class="py-2 pr-2">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b">
                                    <td class="py-2 pr-2">{{ $user->id }}</td>
                                    <td class="py-2 pr-2">{{ $user->name }}</td>
                                    <td class="py-2 pr-2">{{ $user->email }}</td>
                                    <td class="py-2 pr-2">
                                        <div class="flex gap-3">
                                            <a class="underline" href="{{ route('admin.users.edit', $user) }}">
                                                Editar
                                            </a>

                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('¿Eliminar usuario?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="underline text-red-700">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-gray-500">No hay usuarios.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
