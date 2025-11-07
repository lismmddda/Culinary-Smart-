// src/services/recetasService.ts
import axios from 'axios'
import type { Receta } from '@/types/Receta'

const api = axios.create({
  baseURL: 'http://localhost:8000/api', // ajusta según tu entorno
})

export const getRecetas = () => api.get<Receta[]>('/recetas')
export const getRecetaById = (id: number) => api.get<Receta>(`/recetas/${id}`)
export const createReceta = (data: Partial<Receta>) => api.post('/recetas', data)
