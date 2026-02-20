<script setup>
import ProyectoRow from './ProyectoRow.vue';

defineProps({
    proyectos: Array,
});

defineEmits(['edit', 'delete']);
</script>

<template>
    <div class="w-full">
        <table class="min-w-full">
            <thead class="bg-slate-900/80 border-b border-white/10">
                <tr>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest">
                        ID
                    </th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest">
                        Nombre
                    </th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest">
                        Fecha Inicio
                    </th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest">
                        Descripción
                    </th>
                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest">
                        Encargado
                    </th>
                    <th scope="col" class="relative px-6 py-4">
                        <span class="sr-only">Acciones</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <ProyectoRow 
                    v-for="proyecto in proyectos" 
                    :key="proyecto.id" 
                    :proyecto="proyecto"
                    @edit="$emit('edit', proyecto)"
                    @delete="$emit('delete', proyecto)"
                />
                <tr v-if="proyectos.length === 0">
                    <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500 italic">
                        No hay proyectos registrados aún.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
