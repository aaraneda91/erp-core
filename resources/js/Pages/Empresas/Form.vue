<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    empresa: Object,
    btn_accion: String
})

const form = useForm({
    nombre: props.empresa.nombre ?? '',
    slug: props.empresa.slug ?? '',
    rut: props.empresa.rut ?? '',
    correo: props.empresa.correo ?? '',
    telefono: props.empresa.telefono ?? '',
})

const eliminar = () => {
    if (!confirm('¿Desea eliminar esta empresa?')) {
        return
    }
    form.delete(`/empresas/${props.empresa.id}`)
}

const submit = () => {
    if (props.empresa.id ) {
        form.put(`/empresas/${props.empresa.id}`)
    } else {
        form.post('/empresas')
    }
}

</script>

<template>

    <div class="p-6">

        <h1 class="text-2xl font-bold mb-6">
            Editar Empresa
        </h1>

        <form
            @submit.prevent="submit"
            class="space-y-4"
        >

            <div>
                <label>Nombre</label>

                <input
                    v-model="form.nombre"
                    type="text"
                    class="w-full border rounded px-3 py-2"
                >

                <div
                    v-if="form.errors.nombre"
                    class="text-red-500 text-sm"
                >
                    {{ form.errors.nombre }}
                </div>
            </div>

            <div>
                <label>Slug</label>

                <input
                    v-model="form.slug"
                    type="text"
                    class="w-full border rounded px-3 py-2"
                >

                <div
                    v-if="form.errors.slug"
                    class="text-red-500 text-sm"
                >
                    {{ form.errors.slug }}
                </div>
            </div>

            <div>
                <label>RUT</label>

                <input
                    v-model="form.rut"
                    type="text"
                    class="w-full border rounded px-3 py-2"
                >
            </div>

            <div>
                <label>Correo</label>

                <input
                    v-model="form.correo"
                    type="email"
                    class="w-full border rounded px-3 py-2"
                >
            </div>

            <div>
                <label>Teléfono</label>

                <input
                    v-model="form.telefono"
                    type="text"
                    class="w-full border rounded px-3 py-2"
                >
            </div>

            <div class="flex items-center">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded"
                    :disabled="form.processing"
                >
                    {{ btn_accion }}
                </button>

                <button
                    v-if="props.empresa.id"
                    type="button"
                    @click="eliminar"
                    class="bg-red-600 text-white px-4 py-2 rounded ml-2"
                    :disabled="form.processing"
                >
                Eliminar
                </button>
            </div>
        </form>

    </div>

</template>