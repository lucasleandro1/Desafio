import api from './api'

export const itemService = {
  /**
   * Get all items with pagination
   */
  async getAll(params = {}) {
    const response = await api.get('/items', { params })
    return response.data
  },

  /**
   * Get item by ID
   */
  async getById(id) {
    const response = await api.get(`/items/${id}`)
    return response.data
  },

  /**
   * Create new item
   */
  async create(data) {
    const response = await api.post('/items', data)
    return response.data
  },

  /**
   * Update item
   */
  async update(id, data) {
    const response = await api.put(`/items/${id}`, data)
    return response.data
  },

  /**
   * Delete item
   */
  async delete(id) {
    const response = await api.delete(`/items/${id}`)
    return response.data
  },

  /**
   * Get items with low stock
   */
  async getLowStock(threshold = 10) {
    const response = await api.get('/items-low-stock', { 
      params: { threshold } 
    })
    return response.data
  },

  /**
   * Update item stock
   */
  async updateStock(id, quantity, operation = 'set') {
    const response = await api.patch(`/items/${id}/stock`, {
      quantity,
      operation
    })
    return response.data
  },

  /**
   * Get items by department
   */
  async getByDepartment(departmentId, params = {}) {
    const response = await api.get(`/departments/${departmentId}/items`, { params })
    return response.data
  },

  /**
   * Search items
   */
  async search(query, params = {}) {
    const response = await api.get('/items', { 
      params: { search: query, ...params } 
    })
    return response.data
  },

  /**
   * Filter items by department
   */
  async filterByDepartment(departmentId, params = {}) {
    const response = await api.get('/items', { 
      params: { department_id: departmentId, ...params } 
    })
    return response.data
  }
}
