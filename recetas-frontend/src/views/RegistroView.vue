<template>
  <DefaultLayout>
    <!-- Fondo con gradiente y patrón -->
    <div class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50 relative overflow-hidden">
      <!-- Elementos decorativos de fondo -->
      <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-10 w-32 h-32 bg-orange-300 rounded-full blur-3xl"></div>
        <div class="absolute top-40 right-20 w-24 h-24 bg-amber-300 rounded-full blur-2xl"></div>
        <div class="absolute bottom-20 left-1/4 w-40 h-40 bg-yellow-300 rounded-full blur-3xl"></div>
      </div>

      <!-- Contenedor principal -->
      <div class="flex justify-center items-center min-h-screen px-4 py-8 relative z-10">
        <div class="bg-white/90 backdrop-blur-sm shadow-2xl rounded-3xl p-8 w-full max-w-md border border-white/20">
          <!-- Header con icono -->
          <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-[#A97C50] to-[#D4AF37] rounded-full mb-4">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
              </svg>
            </div>
            <h2 class="text-3xl font-bold bg-gradient-to-r from-[#A97C50] to-[#D4AF37] bg-clip-text text-transparent">
              Crear cuenta
            </h2>
            <p class="text-gray-600 mt-2">Únete a nuestra comunidad culinaria</p>
          </div>

          <form @submit.prevent="registrar" class="space-y-6">
            <!-- Nombre -->
            <div class="group">
              <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                <span class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-[#A97C50]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  Nombre completo
                </span>
              </label>
              <input
                id="nombre"
                v-model="nombre"
                type="text"
                placeholder="Ingresa tu nombre completo"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#A97C50] focus:ring-4 focus:ring-[#A97C50]/20 transition-all duration-300 group-hover:border-gray-300"
                required
              />
            </div>

            <!-- Email -->
            <div class="group">
              <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                <span class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-[#A97C50]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  Correo electrónico
                </span>
              </label>
              <input
                id="email"
                v-model="email"
                type="email"
                placeholder="tucorreo@ejemplo.com"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#A97C50] focus:ring-4 focus:ring-[#A97C50]/20 transition-all duration-300 group-hover:border-gray-300"
                required
              />
            </div>

            <!-- Contraseña -->
            <div class="group">
              <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                <span class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-[#A97C50]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  Contraseña
                </span>
              </label>
              <input
                id="password"
                v-model="password"
                type="password"
                autocomplete="new-password"
                placeholder="Mínimo 8 caracteres"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#A97C50] focus:ring-4 focus:ring-[#A97C50]/20 transition-all duration-300 group-hover:border-gray-300"
                required
              />
            </div>

            <!-- Confirmación -->
            <div class="group">
              <label for="confirmacion" class="block text-sm font-semibold text-gray-700 mb-2">
                <span class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-[#A97C50]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  Confirmar contraseña
                </span>
              </label>
              <input
                id="confirmacion"
                v-model="confirmacion"
                type="password"
                autocomplete="new-password"
                placeholder="Repite tu contraseña"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-[#A97C50] focus:ring-4 focus:ring-[#A97C50]/20 transition-all duration-300 group-hover:border-gray-300"
                required
              />
            </div>

            <!-- Botón -->
            <button
              type="submit"
              class="w-full bg-gradient-to-r from-[#A97C50] to-[#D4AF37] text-white py-3 px-6 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transform transition-all duration-300 flex items-center justify-center gap-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
              </svg>
              Crear mi cuenta
            </button>
          </form>

          <!-- Divider -->
          <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
              <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center text-sm">
              <span class="px-4 bg-white text-gray-500">o</span>
            </div>
          </div>

          <!-- Enlace de login -->
          <div class="text-center">
            <p class="text-gray-600">
              ¿Ya tienes cuenta?
              <router-link 
                to="/login" 
                class="font-semibold text-[#A97C50] hover:text-[#D4AF37] transition-colors duration-300 hover:underline decoration-2 underline-offset-2"
              >
                Inicia sesión aquí
              </router-link>
            </p>
          </div>
        </div>
      </div>
    </div>
  </DefaultLayout>
</template>

<script setup lang="ts">
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import { ref } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

const nombre = ref('')
const email = ref('')
const password = ref('')
const confirmacion = ref('')

async function registrar() {
  if (password.value !== confirmacion.value) {
    alert('Las contraseñas no coinciden')
    return
  }

  try {
    const response = await axios.post('http://localhost:8000/api/register', {
      nombre: nombre.value,
      email: email.value,
      password: password.value,
      password_confirmation: confirmacion.value
    })

    const token = response.data.access_token
    localStorage.setItem('token', token)

    // Redirigir a completar perfil
router.push('/completar-perfil')
  } catch (error: any) {
    if (error.response?.data?.detalles) {
      const errores = error.response.data.detalles
      alert(Object.values(errores).flat().join('\n'))
    } else {
      alert('Error al registrar usuario')
    }
  }
}
</script>
