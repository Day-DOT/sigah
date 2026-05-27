<x-app-layout>

    <div class="p-10">

        <h1 class="text-4xl font-bold mb-8">
            Empleados
        </h1>

        <div class="bg-white shadow-lg rounded-2xl overflow-hidden">

            <table class="w-full">

                <thead class="bg-blue-600 text-white">

                    <tr>

                        <th class="p-4 text-left">ID</th>

                        <th class="p-4 text-left">No. Empleado</th>

                        <th class="p-4 text-left">Nombre</th>

                        <th class="p-4 text-left">Departamento</th>

                        <th class="p-4 text-left">Estado</th>

                        <th class="p-4 text-left">rfid</th>

                        <th class="p-4 text-left">ad</th>

                        <th class="p-4 text-left">bio</th>
                        

                    
                        
                        

                    </tr>

                </thead>

                <tbody>

                    @foreach($empleados as $empleado)

                        <tr class="border-b hover:bg-gray-100">

                            <td class="p-4">
                                {{ $empleado->id }}
                            </td>

                            <td class="p-4">
                                {{ $empleado->nom_empleado }}
                            </td>

                            <td class="p-4">
                                {{ $empleado->nombre }}
                            </td>

                            <td class="p-4">
                                {{ $empleado->departamento }}
                            </td>

                            <td class="p-4">

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                    {{ $empleado->estado }}

                                </span>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>