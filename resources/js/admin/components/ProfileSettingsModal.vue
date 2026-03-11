<template>
  <transition name="fade">
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
      <!-- Backdrop -->
      <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="$emit('close')"></div>

      <!-- Modal Content -->
      <div class="relative w-full max-w-lg bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden flex flex-col max-h-[90vh]">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center bg-slate-50 dark:bg-slate-800/50">
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
            <UserCircleIcon class="w-5 h-5 text-indigo-500" />
            Profile Settings
          </h3>
          <button @click="$emit('close')" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors p-1 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700">
            <XMarkIcon class="w-5 h-5" />
          </button>
        </div>

        <!-- Body -->
        <div class="p-6 overflow-y-auto">
          <form @submit.prevent="updateProfile" class="space-y-5">
            <div>
              <label class="label">Full Name</label>
              <input type="text" v-model="form.name" class="input-field" required />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="label">Email Address</label>
                <input type="email" v-model="form.email" class="input-field" required />
              </div>
              <div>
                <label class="label">Mobile Number</label>
                <input type="text" v-model="form.mobile" class="input-field" required />
              </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
              <h4 class="text-sm font-medium text-slate-800 dark:text-slate-200 mb-4">Change Password</h4>
              <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Leave blank if you don't want to change your password.</p>
              
              <div class="space-y-4">
                <div>
                  <label class="label">Current Password</label>
                  <input type="password" v-model="form.current_password" class="input-field" placeholder="Enter current password" />
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="label">New Password</label>
                    <input type="password" v-model="form.new_password" class="input-field" placeholder="Min 8 characters" />
                  </div>
                  <div>
                    <label class="label">Confirm New Password</label>
                    <input type="password" v-model="form.new_password_confirmation" class="input-field" placeholder="Repeat new password" />
                  </div>
                </div>
              </div>
            </div>

            <!-- Error Message -->
            <div v-if="errorMessage" class="p-3 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-lg text-sm border border-red-100 dark:border-red-900/30 flex items-start gap-2">
              <ExclamationCircleIcon class="w-5 h-5 shrink-0" />
              <span>{{ errorMessage }}</span>
            </div>
          </form>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 flex justify-end gap-3 shrink-0">
          <button @click="$emit('close')" type="button" class="btn-secondary" :disabled="loading">
            Cancel
          </button>
          <button @click="updateProfile" type="button" class="btn-primary" :disabled="loading">
            <template v-if="loading">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
              Updating...
            </template>
            <template v-else>
              Save Changes
            </template>
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { UserCircleIcon, XMarkIcon, ExclamationCircleIcon } from '@heroicons/vue/24/outline'
import { useAuthStore } from '@/stores/auth'
import api from '@/axios'
import { toast } from 'vue3-toastify'

const props = defineProps({
  isOpen: Boolean
})

const emit = defineEmits(['close'])

const authStore = useAuthStore()
const loading = ref(false)
const errorMessage = ref('')

const form = reactive({
  name: '',
  email: '',
  mobile: '',
  current_password: '',
  new_password: '',
  new_password_confirmation: ''
})

watch(() => props.isOpen, (isOpen) => {
  if (isOpen && authStore.user) {
    form.name = authStore.user.name
    form.email = authStore.user.email
    form.mobile = authStore.user.mobile
    form.current_password = ''
    form.new_password = ''
    form.new_password_confirmation = ''
    errorMessage.value = ''
  }
})

async function updateProfile() {
  if (form.new_password && form.new_password !== form.new_password_confirmation) {
    errorMessage.value = 'New passwords do not match'
    return
  }
  
  loading.value = true
  errorMessage.value = ''

  try {
    const res = await api.post('/auth/profile/update', form)
    if (res.data.success) {
      authStore.user = res.data.data
      toast.success('Profile updated successfully')
      emit('close')
    }
  } catch (err) {
    if (err.response?.status === 422) {
      const errors = err.response.data.errors
      errorMessage.value = Object.values(errors).flat()[0] || err.response.data.message
    } else {
      errorMessage.value = err.response?.data?.message || 'Failed to update profile'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
