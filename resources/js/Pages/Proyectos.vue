<script setup>
import Layout from "@/Layouts/Layout.vue";
import ProyectosTable from "@/Components/ProyectosTable.vue";
import Modal from "@/Components/Modal.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import InputError from "@/Components/InputError.vue";
import { useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
  proyectos: Array,
});

const form = useForm({
  id: null,
  nombre: "",
  fecha_creacion: "",
  descripcion: "",
  encargado: "",
});

const showingModal = ref(false);
const isEditing = ref(false);

const openModal = (proyecto = null) => {
  isEditing.value = !!proyecto;
  if (proyecto) {
    form.id = proyecto.id;
    form.nombre = proyecto.nombre;
    form.fecha_creacion = proyecto.fecha_creacion;
    form.descripcion = proyecto.descripcion;
    form.encargado = proyecto.encargado;
  } else {
    form.reset();
    form.id = null;
  }
  showingModal.value = true;
};

const closeModal = () => {
  showingModal.value = false;
  form.reset();
  form.clearErrors();
};

const submit = () => {
  if (isEditing.value) {
    form.put(route("proyectos.update", form.id), {
      onSuccess: () => closeModal(),
    });
  } else {
    form.post(route("proyectos.store"), {
      onSuccess: () => closeModal(),
    });
  }
};

const deleteProyecto = (proyecto) => {
  if (confirm("¿Estás seguro de que quieres borrar este proyecto?")) {
    form.delete(route("proyectos.destroy", proyecto.id));
  }
};
</script>

<template>
  <Layout>
    <template #header>
      <h2
        class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight"
      >
        Proyectos
      </h2>
    </template>

    <div class="py-12 min-h-screen">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div
          class="glass-panel overflow-hidden shadow-2xl sm:rounded-2xl border border-white/5"
        >
          <div class="p-8">
            <div
              class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4"
            >
              <div>
                <h3
                  class="text-2xl font-bold bg-linear-to-r from-blue-400 to-sky-400 bg-clip-text text-transparent"
                >
                  Gestión de Proyectos
                </h3>
                <p class="text-slate-400 mt-1">
                  Administra y supervisa todos los proyectos activos.
                </p>
              </div>
              <PrimaryButton
                @click="openModal(null)"
                class="bg-blue-600 hover:bg-blue-500 shadow-lg shadow-blue-900/20 transform transition hover:scale-105"
              >
                <span class="flex items-center gap-2">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                      clip-rule="evenodd"
                    />
                  </svg>
                  Nuevo Proyecto
                </span>
              </PrimaryButton>
            </div>

            <div
              class="rounded-xl overflow-hidden border border-white/10 bg-slate-950/50 backdrop-blur-sm"
            >
              <ProyectosTable
                :proyectos="proyectos"
                @edit="openModal"
                @delete="deleteProyecto"
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    <Modal :show="showingModal" @close="closeModal">
      <div class="p-8 bg-slate-900 border border-white/10 rounded-2xl shadow-2xl">
        <h2 class="text-2xl font-bold bg-linear-to-r from-blue-400 to-sky-400 bg-clip-text text-transparent mb-6">
          {{ isEditing ? "Editar Proyecto" : "Nuevo Proyecto" }}
        </h2>

        <div class="space-y-5">
          <div>
            <InputLabel for="nombre" value="Nombre del Proyecto" class="text-slate-400 mb-1.5" />
            <TextInput
              id="nombre"
              type="text"
              class="mt-1 block w-full bg-slate-950/50 border-white/10 text-slate-100 focus:ring-blue-500/50"
              v-model="form.nombre"
              required
              autofocus
              placeholder="Ej: Rediseño Web"
            />
            <InputError class="mt-2" :message="form.errors.nombre" />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <InputLabel for="fecha_creacion" value="Fecha de Inicio" class="text-slate-400 mb-1.5" />
              <TextInput
                id="fecha_creacion"
                type="date"
                class="mt-1 block w-full bg-slate-950/50 border-white/10 text-slate-100"
                v-model="form.fecha_creacion"
                required
              />
              <InputError class="mt-2" :message="form.errors.fecha_creacion" />
            </div>

            <div>
              <InputLabel for="encargado" value="Encargado" class="text-slate-400 mb-1.5" />
              <TextInput
                id="encargado"
                type="text"
                class="mt-1 block w-full bg-slate-950/50 border-white/10 text-slate-100"
                v-model="form.encargado"
                required
                placeholder="Nombre del responsable"
              />
              <InputError class="mt-2" :message="form.errors.encargado" />
            </div>
          </div>

          <div>
            <InputLabel for="descripcion" value="Descripción" class="text-slate-400 mb-1.5" />
            <textarea
              id="descripcion"
              class="mt-1 block w-full bg-slate-950/50 border border-white/10 text-slate-100 rounded-lg p-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all min-h-30"
              v-model="form.descripcion"
              required
              placeholder="Describe los objetivos y alcance del proyecto..."
            ></textarea>
            <InputError class="mt-2" :message="form.errors.descripcion" />
          </div>
        </div>

        <div class="mt-10 flex justify-end gap-3">
          <SecondaryButton 
            @click="closeModal"
            class="border-white/10 text-slate-400 hover:text-slate-200 hover:bg-white/5"
          > 
            Cancelar 
          </SecondaryButton>

          <PrimaryButton
            class="bg-blue-600 hover:bg-blue-500 px-8"
            :class="{ 'opacity-25': form.processing }"
            :disabled="form.processing"
            @click="submit"
          >
            {{ isEditing ? "Actualizar Proyecto" : "Crear Proyecto" }}
          </PrimaryButton>
        </div>
      </div>
    </Modal>
  </Layout>
</template>
