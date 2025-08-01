import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useGlobalStore = defineStore('global', () => {
  // State
  const isLoading = ref(false)
  const notifications = ref([])
  
  // Private counter for notification IDs
  let notificationId = 0

  // Actions
  const setLoading = (loading) => {
    isLoading.value = loading
  }

  const showLoading = () => {
    isLoading.value = true
  }

  const hideLoading = () => {
    isLoading.value = false
  }

  const addNotification = (notification) => {
    const id = ++notificationId
    const newNotification = {
      id,
      title: notification.title,
      message: notification.message || '',
      type: notification.type || 'info',
      duration: notification.duration || 5000
    }

    notifications.value.push(newNotification)

    // Auto remove notification after duration
    if (newNotification.duration > 0) {
      setTimeout(() => {
        removeNotification(id)
      }, newNotification.duration)
    }

    return id
  }

  const removeNotification = (id) => {
    const index = notifications.value.findIndex(n => n.id === id)
    if (index > -1) {
      notifications.value.splice(index, 1)
    }
  }

  const clearNotifications = () => {
    notifications.value = []
  }

  // Convenience methods for different notification types
  const showSuccess = (title, message, duration) => {
    return addNotification({ title, message, type: 'success', duration })
  }

  const showError = (title, message, duration) => {
    return addNotification({ title, message, type: 'error', duration: duration || 8000 })
  }

  const showWarning = (title, message, duration) => {
    return addNotification({ title, message, type: 'warning', duration })
  }

  const showInfo = (title, message, duration) => {
    return addNotification({ title, message, type: 'info', duration })
  }

  return {
    // State
    isLoading,
    notifications,
    
    // Actions
    setLoading,
    showLoading,
    hideLoading,
    addNotification,
    removeNotification,
    clearNotifications,
    showSuccess,
    showError,
    showWarning,
    showInfo
  }
})
