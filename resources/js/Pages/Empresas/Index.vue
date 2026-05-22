<script setup>
defineProps({
    empresas: Array
})
</script>

<template>
    <div class="p-6">

        <div class="flex justify-between mb-6">

            <h1 class="text-2xl font-bold">
                Empresas
            </h1>

            <a
                href="/empresas/create"
                class="bg-blue-600 text-white px-4 py-2 rounded"
            >
                Nueva Empresa
            </a>

        </div>

        <table class="w-full border">

            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">Nombre</th>
                    <th class="p-2 text-left">RUT</th>
                    <th class="p-2 text-left">Correo</th>
                    <th class="p-2 text-left">Acciones</th>
                </tr>
            </thead>

            <tbody>

                <tr
                    v-for="empresa in empresas"
                    :key="empresa.id"
                    class="border-t"
                >
                    <td class="p-2">
                        {{ empresa.nombre }}
                    </td>

                    <td class="p-2">
                        {{ empresa.rut }}
                    </td>

                    <td class="p-2">
                        {{ empresa.correo }}
                    </td>

                    <td class="p-2">
                        <a
                            :href="`/empresas/${empresa.id}/edit`"
                            class="text-blue-600"
                        >
                            Editar
                        </a>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>
</template>