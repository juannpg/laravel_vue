<script setup lang="ts">
import { usePage } from "@inertiajs/vue3";
import { ref } from "vue";
import { Link } from "@inertiajs/vue3";

const dropdownOpen = ref<boolean>(false);

const auth = usePage().props.auth.user;
</script>

<template>
  <header
    class="glass-panel h-16 flex items-center justify-between px-6 shadow-sm z-10 relative"
  >
    <div class="flex items-center">
      <button
        class="sm:hidden text-slate-400 hover:text-white focus:outline-none"
      >
        <svg
          class="h-6 w-6"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16"
          />
        </svg>
      </button>
      <h2 class="text-xl font-semibold text-slate-100 hidden sm:block">
        <!-- TODO: Hacer dinámico este título (slot o prop) -->
        Panel de Control
      </h2>
    </div>

    <div class="flex items-center space-x-4">
      <div v-if="auth">
        <div class="relative">
          <button
            @click="dropdownOpen = !dropdownOpen"
            class="flex items-center space-x-2 text-sm focus:outline-none hover:bg-slate-800/50 rounded-full py-1 px-2 transition-colors border border-transparent hover:border-slate-700"
          >
            <div
              class="h-8 w-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-md border border-blue-400/30"
            >
              {{ auth.name.charAt(0).toUpperCase() }}
            </div>
            <span class="font-medium text-slate-200">{{ auth.name }}</span>
            <svg
              class="w-4 h-4 text-slate-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 9l-7 7-7-7"
              ></path>
            </svg>
          </button>

          <div
            v-show="dropdownOpen"
            class="absolute right-0 mt-2 w-48 bg-slate-900/95 backdrop-blur-md rounded-lg shadow-xl py-1 ring-1 ring-white/10 focus:outline-none z-50 border border-slate-800"
          >
            <Link
              :href="route('profile.edit')"
              class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors"
              >Perfil
            </Link>
            <Link
              :href="route('logout')"
              method="post"
              class="block w-full text-left px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors"
            >
              Cerrar Sesión
            </Link>
          </div>
        </div>
      </div>
      <div v-else>
        <Link
          :href="route('login')"
          class="text-sm text-gray-700 hover:bg-gray-50 rounded-full py-1 px-2 transition-colors border border-transparent hover:border-gray-200"
          >Login</Link
        >
        <Link
          :href="route('register')"
          class="text-sm text-gray-700 hover:bg-gray-50 rounded-full py-1 px-2 transition-colors border border-transparent hover:border-gray-200"
          >Register</Link
        >
      </div>
    </div>
  </header>
</template>
