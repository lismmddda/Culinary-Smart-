<template>
  <DefaultLayout>
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <RecetaCard
        v-for="receta in recetas"
        :key="receta.id"
        :receta="receta"
        @click="recetaSeleccionada = $event"
      />
    </section>

    <transition name="fade">
      <div
        v-if="recetaSeleccionada"
        class="fixed inset-0 bg-transparent bg-opacity-5 backdrop-blur-md flex items-center justify-center z-50 p-4"
      >
        <RecetaExpandida
          :receta="recetaSeleccionada"
          @cerrar="recetaSeleccionada = null"
        />
      </div>
    </transition>
  </DefaultLayout>
</template>

<script setup lang="ts">
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import RecetaCard from '@/components/RecetaCard.vue'
import RecetaExpandida from '@/components/RecetaExpandida.vue'
import { ref } from 'vue'

import type { Receta } from '@/types/Receta'
import { recetasEjemplo } from '@/data/recetasEjemplo'

const recetaSeleccionada = ref<Receta | null>(null)
const recetas = recetasEjemplo
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.4s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
