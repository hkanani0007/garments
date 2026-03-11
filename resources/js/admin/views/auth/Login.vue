<template>
  <div>
    <!-- Title -->
    <div class="text-center mb-10">
      <h2 class="heading-text">Admin Login</h2>
      <p class="subheading-text">Welcome back. Please enter your credentials.</p>
    </div>

    <!-- Form -->
    <form @submit.prevent="handleLogin" class="space-y-6">
      <!-- Email Field -->
      <div>
        <label>Email Address</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <EnvelopeIcon class="w-5 h-5 text-[#8A8A8A]" />
          </div>
          <input
            v-model="form.email"
            type="email"
            placeholder="admin@nikhiltrading.com"
            class="pl-11"
          />
        </div>
        <p v-if="errors.email" class="text-xs error-text mt-2">{{ errors.email }}</p>
      </div>

      <!-- Password Field -->
      <div>
        <label>Password</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <LockClosedIcon class="w-5 h-5 text-[#8A8A8A]" />
          </div>
          <input
            v-model="form.password"
            :type="showPassword ? 'text' : 'password'"
            placeholder="Enter your password"
            class="pl-11 pr-11"
          />
          <button
            type="button"
            @click="showPassword = !showPassword"
            class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#8A8A8A] hover:text-[#C87B63] transition-colors"
          >
            <EyeIcon v-if="!showPassword" class="w-5 h-5" />
            <EyeSlashIcon v-else class="w-5 h-5" />
          </button>
        </div>
        <p v-if="errors.password" class="text-xs error-text mt-2">{{ errors.password }}</p>
      </div>

      <!-- General Server Error Display -->
      <div v-if="serverError" class="p-3 bg-red-500/10 border border-red-500/20 rounded-xl flex items-start gap-2">
        <svg class="w-5 h-5 text-[#E6A97A] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <p class="text-sm text-[#E6A97A]">{{ serverError }}</p>
      </div>

      <!-- Submit Button -->
      <button
        type="submit"
        :disabled="authStore.loading"
      >
        <svg v-if="authStore.loading" class="animate-spin w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
        </svg>
        {{ authStore.loading ? 'Signing in...' : 'Sign In' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import {
  EnvelopeIcon,
  LockClosedIcon,
  EyeIcon,
  EyeSlashIcon
} from '@heroicons/vue/24/outline'

const authStore = useAuthStore()
const showPassword = ref(false)
const serverError = ref('')

const form = reactive({ email: '', password: '' })
const errors = reactive({ email: '', password: '' })

function validate() {
  errors.email = ''
  errors.password = ''
  let valid = true

  if (!form.email) {
    errors.email = 'Email Address is required'
    valid = false
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
    errors.email = 'Please enter a valid email'
    valid = false
  }

  if (!form.password) {
    errors.password = 'Password is required'
    valid = false
  }

  return valid
}

async function handleLogin() {
  if (!validate()) return
  
  serverError.value = ''
  const result = await authStore.login(form.email, form.password)
  
  if (!result.success) {
    serverError.value = result.message
  }
}
</script>
