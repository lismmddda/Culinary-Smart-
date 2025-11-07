<template>
  <div
    class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition-all duration-300"
    @click="emit('click', receta)"
  >
    <!-- Imagen -->
    <div class="relative h-48">
      <img
        :src="receta.imagen || '/placeholder-receta.jpg'"
        :alt="receta.titulo"
        class="w-full h-full object-cover"
      />
      <div class="absolute top-2 right-2 flex space-x-2">
        <span 
          class="px-2 py-1 text-xs font-medium rounded-full"
          :class="getDificultadClass(receta.dificultad)"
        >
          {{ receta.dificultad }}
        </span>
      </div>
    </div>

    <!-- Contenido -->
    <div class="p-4">
      <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ receta.titulo }}</h3>
      <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ receta.descripcion }}</p>

      <!-- Ingredientes principales -->
      <div class="mb-4">
        <div class="flex flex-wrap gap-2">
          <span
            v-for="(ing, index) in receta.ingredientes.slice(0, 3)"
            :key="ing.ingrediente.id"
            class="bg-orange-50 text-orange-700 px-2 py-1 rounded-full text-xs font-medium"
          >
            {{ ing.ingrediente.nombre }}
          </span>
          <span
            v-if="receta.ingredientes.length > 3"
            class="text-gray-500 text-xs font-medium px-2 py-1"
          >
            +{{ receta.ingredientes.length - 3 }} más
          </span>
        </div>
      </div>

      <!-- Meta información -->
      <div class="flex justify-between items-center text-sm text-gray-500">
        <div class="flex items-center space-x-4">
          <span class="flex items-center">
            <ClockIcon class="w-4 h-4 mr-1" />
            {{ receta.tiempo_preparacion + receta.tiempo_coccion }} min
          </span>
          <span class="flex items-center">
            <FireIcon class="w-4 h-4 mr-1" />
            {{ receta.calorias_porcion }} kcal
          </span>
        </div>
        <span class="flex items-center">
          <UserGroupIcon class="w-4 h-4 mr-1" />
          {{ receta.porciones }}
        </span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ClockIcon, FireIcon, UserGroupIcon } from '@heroicons/vue/outline'

import type { Receta } from '@/types/Receta'

const props = defineProps<{
  receta: Receta
}>()

const emit = defineEmits<{
  (e: 'click', receta: Receta): void
}>()

const getDificultadClass = (dificultad: string) => {
  const classes = {
    'Fácil': 'bg-green-100 text-green-800',
    'Intermedio': 'bg-yellow-100 text-yellow-800',
    'Difícil': 'bg-red-100 text-red-800'
  }
  return classes[dificultad as keyof typeof classes] || ''
}
</script>
