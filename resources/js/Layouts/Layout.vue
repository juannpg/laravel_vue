<script setup>
import Header from "../Components/Header.vue";
import Nav from "../Components/Nav.vue";
import Footer from "../Components/Footer.vue";
</script>

<template>
  <Header />
  <Nav />
  <slot />
  <Footer />
</template>
