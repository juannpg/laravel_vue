<script setup>
import { ref, computed } from 'vue';
import ProyectoRow from './ProyectoRow.vue';

const props = defineProps({
    proyectos: Array,
});

defineEmits(['edit', 'delete']);

const sortKey = ref(null);
const sortOrder = ref('asc');

const sortedProyectos = computed(() => {
    if (!sortKey.value) return props.proyectos;

    return [...props.proyectos].sort((a, b) => {
        let valA = a[sortKey.value];
        let valB = b[sortKey.value];

        // Handle possible null values
        if (valA === null) valA = '';
        if (valB === null) valB = '';

        if (typeof valA === 'string') {
            valA = valA.toLowerCase();
            valB = valB.toLowerCase();
        }

        if (valA < valB) return sortOrder.value === 'asc' ? -1 : 1;
        if (valA > valB) return sortOrder.value === 'asc' ? 1 : -1;
        return 0;
    });
});

const sortBy = (key) => {
    if (sortKey.value === key) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortKey.value = key;
        sortOrder.value = 'asc';
    }
};
</script>

<template>
    <div class="w-full">
        <table class="min-w-full">
            <thead class="bg-slate-900/80 border-b border-white/10">
                <tr>
                    <th @click="sortBy('id')" scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest cursor-pointer hover:text-blue-400 transition-colors group">
                        <div class="flex items-center gap-1">
                            ID
                            <span class="inline-flex">
                                <svg v-if="sortKey === 'id'" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" :class="sortOrder === 'asc' ? 'rotate-0' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 opacity-0 group-hover:opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </th>
                    <th @click="sortBy('nombre')" scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest cursor-pointer hover:text-blue-400 transition-colors group">
                        <div class="flex items-center gap-1">
                            Nombre
                            <span class="inline-flex">
                                <svg v-if="sortKey === 'nombre'" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" :class="sortOrder === 'asc' ? 'rotate-0' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 opacity-0 group-hover:opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </th>
                    <th @click="sortBy('fecha_creacion')" scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest cursor-pointer hover:text-blue-400 transition-colors group">
                        <div class="flex items-center gap-1">
                            Fecha Inicio
                            <span class="inline-flex">
                                <svg v-if="sortKey === 'fecha_creacion'" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" :class="sortOrder === 'asc' ? 'rotate-0' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 opacity-0 group-hover:opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </th>
                    <th @click="sortBy('descripcion')" scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest cursor-pointer hover:text-blue-400 transition-colors group">
                        <div class="flex items-center gap-1">
                            Descripción
                            <span class="inline-flex">
                                <svg v-if="sortKey === 'descripcion'" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" :class="sortOrder === 'asc' ? 'rotate-0' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 opacity-0 group-hover:opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </th>
                    <th @click="sortBy('encargado')" scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-widest cursor-pointer hover:text-blue-400 transition-colors group">
                        <div class="flex items-center gap-1">
                            Encargado
                            <span class="inline-flex">
                                <svg v-if="sortKey === 'encargado'" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" :class="sortOrder === 'asc' ? 'rotate-0' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 opacity-0 group-hover:opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>
                    </th>
                    <th scope="col" class="relative px-6 py-4">
                        <span class="sr-only">Acciones</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <ProyectoRow 
                    v-for="proyecto in sortedProyectos" 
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
