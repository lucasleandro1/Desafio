import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { departmentService } from '@/services/departmentService'
import { useGlobalStore } from './global'

export const useDepartmentStore = defineStore('department', () => {
  const globalStore = useGlobalStore()
  
  // State
  const departments = ref([])
  const currentDepartment = ref(null)
  const departmentOptions = ref([])
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
  })
  const loading = ref(false)
  const searchQuery = ref('')

  // Getters
  const getDepartmentById = computed(() => {
    return (id) => departments.value.find(dept => dept.id === parseInt(id))
  })

  const totalDepartments = computed(() => pagination.value.total)

  const hasNextPage = computed(() => 
    pagination.value.current_page < pagination.value.last_page
  )

  const hasPreviousPage = computed(() => 
    pagination.value.current_page > 1
  )

  // Actions
  const fetchDepartments = async (params = {}) => {
    loading.value = true
    try {
      const response = await departmentService.getAll(params)
      
      departments.value = response.data
      pagination.value = {
        current_page: response.meta.current_page,
        last_page: response.meta.last_page,
        per_page: response.meta.per_page,
        total: response.meta.total
      }
      
      return response
    } catch (error) {
      console.error('Error fetching departments:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  const fetchDepartmentById = async (id) => {
    loading.value = true
    try {
      const response = await departmentService.getById(id)
      currentDepartment.value = response.data
      return response
    } catch (error) {
      console.error('Error fetching department:', error)
      currentDepartment.value = null
      throw error
    } finally {
      loading.value = false
    }
  }

  const createDepartment = async (data) => {
    loading.value = true
    try {
      const response = await departmentService.create(data)
      
      // Add to local state if we're on first page
      if (pagination.value.current_page === 1) {
        departments.value.unshift(response.data)
        // Remove last item if we exceed per_page limit
        if (departments.value.length > pagination.value.per_page) {
          departments.value.pop()
        }
      }
      
      pagination.value.total++
      
      globalStore.showSuccess('Sucesso', 'Departamento criado com sucesso!')
      return response
    } catch (error) {
      console.error('Error creating department:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  const updateDepartment = async (id, data) => {
    loading.value = true
    try {
      const response = await departmentService.update(id, data)
      
      // Update in local state
      const index = departments.value.findIndex(dept => dept.id === parseInt(id))
      if (index !== -1) {
        departments.value[index] = response.data
      }
      
      // Update current department if it's the same
      if (currentDepartment.value && currentDepartment.value.id === parseInt(id)) {
        currentDepartment.value = response.data
      }
      
      globalStore.showSuccess('Sucesso', 'Departamento atualizado com sucesso!')
      return response
    } catch (error) {
      console.error('Error updating department:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  const deleteDepartment = async (id) => {
    loading.value = true
    try {
      const response = await departmentService.delete(id)
      
      // Remove from local state
      const index = departments.value.findIndex(dept => dept.id === parseInt(id))
      if (index !== -1) {
        departments.value.splice(index, 1)
        pagination.value.total--
      }
      
      // Clear current department if it's the same
      if (currentDepartment.value && currentDepartment.value.id === parseInt(id)) {
        currentDepartment.value = null
      }
      
      globalStore.showSuccess('Sucesso', 'Departamento excluído com sucesso!')
      return response
    } catch (error) {
      console.error('Error deleting department:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  const fetchDepartmentOptions = async () => {
    try {
      const response = await departmentService.getOptions()
      departmentOptions.value = response.data
      return response
    } catch (error) {
      console.error('Error fetching department options:', error)
      throw error
    }
  }

  const searchDepartments = async (query, params = {}) => {
    searchQuery.value = query
    return await fetchDepartments({ search: query, ...params })
  }

  const clearSearch = async () => {
    searchQuery.value = ''
    return await fetchDepartments()
  }

  const fetchDepartmentStatistics = async (id) => {
    try {
      const response = await departmentService.getStatistics(id)
      return response.data
    } catch (error) {
      console.error('Error fetching department statistics:', error)
      throw error
    }
  }

  const goToPage = async (page) => {
    const params = { page, per_page: pagination.value.per_page }
    if (searchQuery.value) {
      params.search = searchQuery.value
    }
    return await fetchDepartments(params)
  }

  const nextPage = async () => {
    if (hasNextPage.value) {
      return await goToPage(pagination.value.current_page + 1)
    }
  }

  const previousPage = async () => {
    if (hasPreviousPage.value) {
      return await goToPage(pagination.value.current_page - 1)
    }
  }

  const clearCurrentDepartment = () => {
    currentDepartment.value = null
  }

  return {
    // State
    departments,
    currentDepartment,
    departmentOptions,
    pagination,
    loading,
    searchQuery,
    
    // Getters
    getDepartmentById,
    totalDepartments,
    hasNextPage,
    hasPreviousPage,
    
    // Actions
    fetchDepartments,
    fetchDepartmentById,
    createDepartment,
    updateDepartment,
    deleteDepartment,
    fetchDepartmentOptions,
    searchDepartments,
    clearSearch,
    fetchDepartmentStatistics,
    goToPage,
    nextPage,
    previousPage,
    clearCurrentDepartment
  }
})
