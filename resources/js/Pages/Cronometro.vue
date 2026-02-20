<script setup lang="ts">
import Layout from "../Layouts/Layout.vue";
import { ref, watch } from "vue";

const minutos = ref<number>(0);
const segundos = ref<number>(0);
const milisegundos = ref<number>(0);
const isRunning = ref<boolean>(false);
let intervalId: NodeJS.Timeout | null = null;

const iniciar = (): void => {
  if (isRunning.value) return;
  isRunning.value = true;
  intervalId = setInterval(() => {
    milisegundos.value++;
  }, 10);
};

const detener = (): void => {
  isRunning.value = false;
  if (intervalId !== null) {
    clearInterval(intervalId);
    intervalId = null;
  }
};

const resetear = (): void => {
  detener();
  milisegundos.value = 0;
  segundos.value = 0;
  minutos.value = 0;
};

const toggle = (): void => {
  if (isRunning.value) {
    detener();
  } else {
    iniciar();
  }
};

watch(milisegundos, () => {
  if (isRunning.value && milisegundos.value === 100) {
    milisegundos.value = 0;
    segundos.value++;
  }
});

watch(segundos, () => {
  if (isRunning.value && segundos.value === 60) {
    segundos.value = 0;
    minutos.value++;
  }
});

const format = (numero) => numero.toString().padStart(2, "0");
</script>

<template>
  <Layout>
    <div className="bg-base-200 flex min-h-screen items-center justify-center">
      <div className="card bg-base-100 w-96 p-8 shadow-xl">
        <div className="mb-6 flex items-end justify-center gap-4">
          <div className="bg-base-200 rounded-lg px-4 py-3 text-center">
            <div className="font-mono text-4xl">{{ format(minutos) }}</div>
            <div className="text-xs opacity-60">MIN</div>
          </div>

          <div className="pb-4 font-mono text-3xl">:</div>

          <div className="bg-base-200 rounded-lg px-4 py-3 text-center">
            <div className="font-mono text-4xl">{{ format(segundos) }}</div>
            <div className="text-xs opacity-60">SEG</div>
          </div>

          <div className="pb-4 font-mono text-3xl">:</div>

          <div className="bg-base-200 rounded-lg px-4 py-3 text-center">
            <div className="font-mono text-2xl">{{ format(milisegundos) }}</div>
            <div className="text-xs opacity-60">MS</div>
          </div>
        </div>

        <div className="flex justify-center gap-4">
          <button @click="toggle" className="btn btn-primary">
            {{ isRunning ? "Stop" : "Start" }}
          </button>
          <button @click="resetear" className="btn btn-outline">Reset</button>
        </div>
      </div>
    </div>
  </Layout>
</template>
