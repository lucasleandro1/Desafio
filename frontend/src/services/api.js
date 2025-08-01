import axios from 'axios'
import { useGlobalStore } from '@/stores/global'

// Create axios instance
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  }
})

// Request interceptor
api.interceptors.request.use(
  (config) => {
    // You could add auth token here if needed
    // const token = localStorage.getItem('auth_token')
    // if (token) {
    //   config.headers.Authorization = `Bearer ${token}`
    // }
    
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor
api.interceptors.response.use(
  (response) => {
    return response
  },
  (error) => {
    const globalStore = useGlobalStore()
    
    // Handle different error types
    if (error.response) {
      // Server responded with error status
      const { status, data } = error.response
      
      switch (status) {
        case 401:
          // Unauthorized - redirect to login or show message
          globalStore.showError('Não autorizado', 'Sua sessão expirou. Faça login novamente.')
          break
        case 403:
          // Forbidden
          globalStore.showError('Acesso negado', 'Você não tem permissão para realizar esta ação.')
          break
        case 404:
          // Not found
          globalStore.showError('Não encontrado', 'O recurso solicitado não foi encontrado.')
          break
        case 422:
          // Validation error - don't show global error, let component handle it
          break
        case 500:
          // Server error
          globalStore.showError('Erro do servidor', 'Ocorreu um erro interno. Tente novamente mais tarde.')
          break
        default:
          // Other errors
          globalStore.showError('Erro', data?.message || 'Ocorreu um erro inesperado.')
      }
    } else if (error.request) {
      // Network error
      globalStore.showError('Erro de conexão', 'Não foi possível conectar ao servidor. Verifique sua conexão.')
    } else {
      // Other errors
      globalStore.showError('Erro', 'Ocorreu um erro inesperado.')
    }
    
    return Promise.reject(error)
  }
)

export default api
