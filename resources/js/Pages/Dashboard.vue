<script setup>
import Layout from "@/Layouts/Layout.vue";
import Card from "@/Components/Card.vue";

const items = [
  {
    nombre: "Cronometro",
    descripcion: "Un cronometro con js",
    accion: "vamos",
    url: "/cronometro",
    imagen: "/cronometro.jpg",
  },
  {
    nombre: "Proyectos",
    descripcion: "para ver los proyectos",
    accion: "a ver",
    url: "/proyectos",
    imagen: "/proyectos.jpg",
  },
];
</script>

<template>
  <Layout>
    <div class="flex flex-row p-2 gap-2 h-screen">
      <Card
        v-for="(item, _) in items"
        :key="_"
        :nombre="item.nombre"
        :descripcion="item.descripcion"
        :accion="item.accion"
        :url="item.url"
        :imagen="item.imagen"
      />
    </div>
  </Layout>
</template>
