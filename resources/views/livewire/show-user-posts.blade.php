<x-mios.base>
    <div class="mb-2 flex items-center justify-between">
        <div>
            <input type="search" placeholder="Buscar..." class="rounded-lg" wire:model.live="buscar" />
        </div>
        @livewire('crear-post')
    </div>
    @if ($posts->count())
        <div class="overflow-x-auto bg-white shadow-lg rounded-xl">
            <table class="min-w-full text-sm text-gray-700">

                <!-- Cabecera -->
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Imagen</th>
                        <th class="px-6 py-4 text-left cursor-pointer" wire:click="ordenar('titulo')">
                            <i class="fas fa-sort mr-1"></i>Título
                        </th>
                        <th class="px-6 py-4 text-left cursor-pointer" wire:click="ordenar('contenido')">
                            <i class="fas fa-sort mr-1"></i>Contenido
                        </th>
                        <th class="px-6 py-4 text-left cursor-pointer" wire:click="ordenar('estado')">
                            <i class="fas fa-sort mr-1"></i>Estado
                        </th>
                        <th class="px-6 py-4 text-left cursor-pointer" wire:click="ordenar('category')">
                            <i class="fas fa-sort mr-1"></i>Categoría
                        </th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody class="divide-y divide-gray-200">

                    <!-- Fila de ejemplo -->
                    @foreach ($posts as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Imagen -->
                            <td class="px-6 py-4">
                                <img src="{{ Storage::url($item->imagen) }}" alt="Post image"
                                    class="w-14 h-14 rounded-lg object-cover" />
                            </td>

                            <!-- Título -->
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $item->titulo }}
                            </td>

                            <!-- Contenido -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $item->contenido }}
                            </td>

                            <!-- Estado -->
                            <td class="px-6 py-4">
                                <p @class([
                                    'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold text-white',
                                    'bg-red-600' => $item->estado == 'Borrador',
                                    'bg-green-600' => $item->estado == 'Publicado',
                                ])>
                                    {{ $item->estado }}
                                </p>
                            </td>

                            <!-- Categoría -->
                            <td class="px-6 py-4">
                                <p class="text-center text-sm text-white px-3 py-1 rounded-lg"
                                    style="background-color: {{ $item->category->color }}">
                                    {{ $item->category->nombre }}
                                </p>
                            </td>

                            <!-- Acciones -->
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-3">
                                    <button class="text-blue-600 hover:text-blue-800 transition">
                                        ✏️
                                    </button>
                                    <button class="text-red-600 hover:text-red-800 transition">
                                        🗑️
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
        <div class="mt-2">
            {{ $posts->links() }}
        </div>
    @else
        <x-mios.alerta>
            No se encontró ningún Post, aproveche para crear alguno.
        </x-mios.alerta>
    @endif
</x-mios.base>
