<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear empleado
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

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

                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium mb-1">Nombre</label>
                        <input name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Contraseña</label>
                        <input name="password" type="password" class="w-full border rounded p-2" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Confirmar contraseña</label>
                        <input name="password_confirmation" type="password" class="w-full border rounded p-2" required>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button
                            type="submit"
                            class="px-4 py-2 rounded"
                            style="background:#111827;color:#ffffff;border:1px solid #111827;"
                        >
                            Crear empleado
                        </button>
                    </div>



                </form>

            </div>
        </div>
    </div>
</x-app-layout>
