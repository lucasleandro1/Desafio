import api from './api'

export const departmentService = {
  /**
   * Get all departments with pagination
   */
  async getAll(params = {}) {
    const response = await api.get('/departments', { params })
    return response.data
  },

  /**
   * Get department by ID
   */
  async getById(id) {
    const response = await api.get(`/departments/${id}`)
    return response.data
  },

  /**
   * Create new department
   */
  async create(data) {
    const response = await api.post('/departments', data)
    return response.data
  },

  /**
   * Update department
   */
  async update(id, data) {
    const response = await api.put(`/departments/${id}`, data)
    return response.data
  },

  /**
   * Delete department
   */
  async delete(id) {
    const response = await api.delete(`/departments/${id}`)
    return response.data
  },

  /**
   * Get department with items
   */
  async getWithItems(id) {
    const response = await api.get(`/departments/${id}/items`)
    return response.data
  },

  /**
   * Get department statistics
   */
  async getStatistics(id) {
    const response = await api.get(`/departments/${id}/statistics`)
    return response.data
  },

  /**
   * Get department options for select dropdown
   */
  async getOptions() {
    const response = await api.get('/departments-options')
    return response.data
  },

  /**
   * Search departments
   */
  async search(query, params = {}) {
    const response = await api.get('/departments', { 
      params: { search: query, ...params } 
    })
    return response.data
  }
}
