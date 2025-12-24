<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar usuario</h2>

            <a href="{{ route('admin.users.index') }}" class="underline">Volver</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 text-green-700 bg-green-100 border border-green-200 rounded p-3">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 text-red-700 bg-red-100 border border-red-200 rounded p-3">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium mb-1">Nombre</label>
                        <input name="name" value="{{ old('name', $user->name) }}"
                               class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input name="email" type="email" value="{{ old('email', $user->email) }}"
                               class="w-full border rounded p-2" required>
                    </div>

                    <hr class="my-4">

                    <div>
                        <label class="block text-sm font-medium mb-1">Nueva contraseña (opcional)</label>
                        <input name="password" type="password" class="w-full border rounded p-2"
                               placeholder="Deja vacío para no cambiarla">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Confirmar nueva contraseña</label>
                        <input name="password_confirmation" type="password" class="w-full border rounded p-2">
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                                class="px-4 py-2 rounded text-white"
                                style="background:#111827;color:#ffffff;border:1px solid #111827;">
                            Guardar cambios
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
