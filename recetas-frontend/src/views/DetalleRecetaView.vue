<template>
  <DefaultLayout>
    <section class="max-w-2xl mx-auto px-4 py-8">
      <h2 class="text-2xl font-bold text-[#A97C50] mb-6 text-center">🍽️ Detalle de la receta</h2>

      <article class="bg-white shadow rounded-xl p-6 space-y-4">
        <h3 class="text-xl font-bold text-gray-800">{{ receta.nombre }}</h3>
        <p class="text-gray-700">{{ receta.descripcion }}</p>

        <!-- Selector de porciones -->
        <div class="mt-4">
          <label for="porciones" class="block text-sm font-medium text-gray-700 mb-1">¿Para cuántas personas?</label>
          <input
            id="porciones"
            type="number"
            v-model="personas"
            min="1"
            class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#A97C50]"
          />
        </div>

        <!-- Ingredientes con cantidades escaladas -->
        <div>
          <h4 class="text-lg font-semibold mt-6 text-gray-800">🧂 Ingredientes</h4>
          <ul class="list-disc list-inside text-gray-700 mt-2">
            <li v-for="ing in receta.ingredientes" :key="ing.nombre">
              {{ ing.nombre }}: {{ ing.cantidad * personas }} {{ ing.unidad }}
            </li>
          </ul>
        </div>

        <!-- Info adicional -->
        <p><strong>Calorías por porción:</strong> {{ receta.calorias }} kcal</p>
        <p><strong>Tiempo de preparación:</strong> 45 minutos</p>
        <p><strong>Autor:</strong> Chef Misterioso</p>

        <!-- Simulación de instrucciones paso a paso -->
        <div class="mt-6">
          <h4 class="text-lg font-semibold text-gray-800">📋 Pasos de preparación</h4>
          <ol class="list-decimal list-inside text-gray-700 space-y-2 mt-2">
            <li>Preparar todos los ingredientes.</li>
            <li>Calentar el sartén y cocinar según receta.</li>
            <li>Servir con acompañamiento al gusto.</li>
          </ol>
        </div>
      </article>
    </section>
  </DefaultLayout>
</template>

<script setup lang="ts">
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import { ref } from 'vue'

type Ingrediente = {
  nombre: string
  cantidad: number
  unidad: string
}

type Receta = {
  nombre: string
  descripcion: string
  imagen: string
  calorias: number
  ingredientes: Ingrediente[]
  tipo: string
}

// Receta simulada (puedes pasarla por props en producción)
const receta: Receta = {
  nombre: 'Tacos de pollo',
  descripcion: 'Tortillas rellenas con pollo marinado y guarnición fresca.',
  imagen: '/imagenes/tacos-pollo.png',
  calorias: 520,
  tipo: 'Alta proteína',
  ingredientes: [
    { nombre: 'Pollo', cantidad: 200, unidad: 'g' },
    { nombre: 'Tortilla', cantidad: 2, unidad: 'unidad' },
    { nombre: 'Aguacate', cantidad: 0.5, unidad: 'unidad' }
  ]
}

const personas = ref(1)
</script>
