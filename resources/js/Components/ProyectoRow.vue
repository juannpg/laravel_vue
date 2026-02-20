<script setup>
defineProps({
    proyecto: Object,
});

const emit = defineEmits(['edit', 'delete']);
</script>

<template>
    <tr class="hover:bg-white/5 transition-colors duration-200 group">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-blue-400">
            #{{ proyecto.id }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-200">
            {{ proyecto.nombre }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
            {{ proyecto.fecha_creacion }}
        </td>
        <td class="px-6 py-4 text-sm text-slate-400 max-w-xs truncate" :title="proyecto.descripcion">
            {{ proyecto.descripcion }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-300">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-900/30 text-blue-300 border border-blue-700/30">
                {{ proyecto.encargado }}
            </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
            <div class="flex items-center justify-end space-x-3 opacity-0 group-hover:opacity-100 transition-opacity">
                <button 
                    @click="$emit('edit', proyecto)"
                    class="p-2 rounded-lg bg-indigo-900/20 text-indigo-400 hover:bg-indigo-900/40 hover:text-indigo-300 transition-all"
                    title="Editar"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </button>
                <button 
                    @click="$emit('delete', proyecto)"
                    class="p-2 rounded-lg bg-red-900/20 text-red-400 hover:bg-red-900/40 hover:text-red-300 transition-all"
                    title="Borrar"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </td>
    </tr>
</template>
