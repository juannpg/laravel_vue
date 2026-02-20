<script setup>
import { ref } from "vue";
import { Link } from "@inertiajs/vue3";

const navItems = [
  { name: "Dashboard", route: "dashboard" },
  { name: "Cronometro", route: "cronometro" },
  { name: "Proyectos", route: "proyectos.index" },
];

const showingNavigationDropdown = ref(false);
const dropdownOpen = ref(false);
</script>

<template>
  <nav class="glass-panel border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex">
          <!-- Logo -->
          <div class="shrink-0 flex items-center">
            <!-- TODO: Sustituir href por route('dashboard') -->
            <a href="#">
              <svg
                class="block h-9 w-auto fill-current text-white"
                viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M12 2L2 7l10 5 10-5-10-5zm0 9l2.5-1.25L12 8.5l-2.5 1.25L12 11zm0 2.5l-5-2.5-5 2.5L12 22l10-8.5-5-2.5-5 2.5z"
                />
              </svg>
            </a>
          </div>

          <!-- TODO: Generar enlaces de navegación dinámicamente y controlar estado activo (request()->routeIs(...)) -->
          <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <Link
              v-for="item in navItems"
              :key="item.route"
              :href="route(item.route)"
              :class="[
                route().current(item.route)
                  ? 'border-blue-500 text-white'
                  : 'border-transparent text-slate-400 hover:text-white hover:border-slate-700 focus:text-white focus:border-slate-700',
                'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out',
              ]"
            >
              {{ item.name }}
            </Link>
          </div>
        </div>

        <div class="-me-2 flex items-center sm:hidden">
          <button
            @click="showingNavigationDropdown = !showingNavigationDropdown"
            class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none focus:bg-slate-800 focus:text-white transition duration-150 ease-in-out"
          >
            <svg
              class="h-6 w-6"
              stroke="currentColor"
              fill="none"
              viewBox="0 0 24 24"
            >
              <path
                :class="{
                  hidden: showingNavigationDropdown,
                  'inline-flex': !showingNavigationDropdown,
                }"
                class="inline-flex"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
              <path
                :class="{
                  hidden: !showingNavigationDropdown,
                  'inline-flex': showingNavigationDropdown,
                }"
                class="hidden"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div
      :class="{
        block: showingNavigationDropdown,
        hidden: !showingNavigationDropdown,
      }"
      class="hidden sm:hidden"
    >
      <div class="pt-2 pb-3 space-y-1">
        <Link
          v-for="item in navItems"
          :key="item.route"
          :href="route(item.route)"
          :class="[
            route().current(item.route)
              ? 'border-blue-500 text-blue-400 bg-slate-800/50 focus:text-blue-300 focus:bg-slate-800 focus:border-blue-400'
              : 'border-transparent text-slate-400 hover:text-white hover:bg-slate-800 hover:border-slate-600 focus:text-white focus:bg-slate-800 focus:border-slate-600',
            'block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium focus:outline-none transition duration-150 ease-in-out',
          ]"
        >
          {{ item.name }}
        </Link>
      </div>

      <div class="pt-4 pb-1 border-t border-gray-200">
        <div class="px-4">
          <!-- TODO: Sustituir por Auth::user()->name -->
          <div class="font-medium text-base text-slate-200">User Name</div>
          <!-- TODO: Sustituir por Auth::user()->email -->
          <div class="font-medium text-sm text-slate-500">user@example.com</div>
        </div>

        <div class="mt-3 space-y-1">
          <!-- TODO: Ruta de perfil real -->
          <a
            href="#"
            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-400 hover:text-white hover:bg-slate-800 hover:border-slate-600 focus:outline-none focus:text-white focus:bg-slate-800 focus:border-slate-600 transition duration-150 ease-in-out"
          >
            Profile
          </a>
          <!-- TODO: Logout real -->
          <button
            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-400 hover:text-white hover:bg-slate-800 hover:border-slate-600 focus:outline-none focus:text-white focus:bg-slate-800 focus:border-slate-600 transition duration-150 ease-in-out"
          >
            Log Out
          </button>
        </div>
      </div>
    </div>
  </nav>
</template>
