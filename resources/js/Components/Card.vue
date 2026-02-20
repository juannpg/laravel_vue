<script setup>
import { defineProps } from "vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
  nombre: String,
  descripcion: String,
  accion: String,
  url: String,
  imagen: String,
});
</script>

<template>
  <div class="glass-card w-96 rounded-xl overflow-hidden h-96 hover:scale-[1.02] transition-transform duration-300">
    <figure class="h-48 overflow-hidden">
      <img :src="imagen" :alt="nombre" class="w-full h-full object-cover" />
    </figure>
    <div class="p-6 flex flex-col h-48">
      <h2 class="text-xl font-bold text-white mb-2">{{ nombre }}</h2>
      <p class="text-slate-300 flex-grow">
        {{ descripcion }}
      </p>
      <div class="mt-4 flex justify-end">
        <Link :href="url" class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white transition-colors duration-200 font-medium shadow-lg shadow-blue-500/30">
          {{ accion }}
        </Link>
      </div>
    </div>
  </div>
</template>
