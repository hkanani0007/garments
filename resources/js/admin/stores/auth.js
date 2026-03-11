import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../axios'
import { toast } from 'vue3-toastify'
import router from '../router'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('admin_token') || null)
  const user = ref(JSON.parse(localStorage.getItem('admin_user') || 'null'))
  const loading = ref(false)

  async function login(email, password) {
    loading.value = true
    try {
      const res = await api.post('/auth/login', { email, password })
      const { data } = res.data

      if (data.user.user_type !== 'admin') {
        toast.error('Access Denied. Admin accounts only.')
        return false
      }

      token.value = data.access_token
      user.value = data.user
      localStorage.setItem('admin_token', data.access_token)
      localStorage.setItem('admin_user', JSON.stringify(data.user))
      toast.success(`Welcome back, ${data.user.full_name || 'Admin'}!`)
      router.push('/admin/dashboard')
      return { success: true }
    } catch (err) {
      let errorMessage = 'Login failed'
      
      // Handle network/connection errors specifically
      if (err.code === 'ERR_NETWORK' || !err.response) {
        errorMessage = 'Unable to connect to the server. Please ensure the backend is running.'
      } else if (err.response?.data?.message) {
        errorMessage = err.response.data.message
      }
      
      toast.error(errorMessage)
      return { success: false, message: errorMessage }
    } finally {
      loading.value = false
    }
  }

  function logout() {
    api.post('/auth/logout').catch(() => {})
    token.value = null
    user.value = null
    localStorage.removeItem('admin_token')
    localStorage.removeItem('admin_user')
    router.push('/admin/login')
  }

  return { token, user, loading, login, logout }
})
