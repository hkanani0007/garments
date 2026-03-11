<template>
  <div class="space-y-6">
    <div>
      <h1 class="page-title">System Settings</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Configure system-wide parameters</p>
    </div>

    <!-- Alteration Settings -->
    <div class="card">
      <h3 class="section-title mb-2">Alteration Settings</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
        If a Line Master alteration is not resolved within the specified time limit, a debit of the specified amount per piece is automatically created for the Kariger.
      </p>

      <div v-if="loading" class="space-y-4">
        <div class="shimmer h-12 rounded-xl w-1/2"></div>
        <div class="shimmer h-12 rounded-xl w-1/2"></div>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-2xl">
        <div>
          <label class="label">Alteration Time Limit</label>
          <div class="relative">
            <input
              v-model="settings.alteration_time_limit"
              type="number"
              min="1"
              class="input-field pr-16"
              placeholder="24"
            />
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-slate-400 font-medium">hours</span>
          </div>
        </div>
        <div>
          <label class="label">Alteration Debit Price</label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
            <input
              v-model="settings.alteration_debit_price"
              type="number"
              step="0.01"
              min="0"
              class="input-field pl-7"
              placeholder="5.00"
            />
          </div>
        </div>
      </div>

      <button @click="saveSettings" class="btn-primary mt-6" :disabled="saving">
        <svg v-if="saving" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
        {{ saving ? 'Saving...' : 'Save Settings' }}
      </button>
    </div>

    <!-- System Info -->
    <div class="card">
      <h3 class="section-title mb-4">System Information</h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
          <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-1">API Version</p>
          <p class="text-lg font-bold text-slate-900 dark:text-white">v1</p>
        </div>
        <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
          <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-1">Panel Version</p>
          <p class="text-lg font-bold text-slate-900 dark:text-white">1.0.0</p>
        </div>
        <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
          <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-1">Last Updated</p>
          <p class="text-lg font-bold text-slate-900 dark:text-white">{{ formatDate(settings.updated_at) }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import dayjs from 'dayjs'
import api from '@/axios'
import { toast } from 'vue3-toastify'

const loading = ref(true)
const saving = ref(false)

const settings = reactive({
  alteration_time_limit: 24,
  alteration_debit_price: 5,
  updated_at: null
})

function formatDate(d) {
  return d ? dayjs(d).format('DD MMM YYYY, hh:mm A') : '-'
}

async function fetchSettings() {
  try {
    const res = await api.get('/admin/settings')
    const data = res.data.data || res.data
    Object.assign(settings, data)
  } catch (err) {
    toast.error('Failed to load settings')
  } finally {
    loading.value = false
  }
}

async function saveSettings() {
  saving.value = true
  try {
    await api.post('/admin/settings', {
      alteration_time_limit: settings.alteration_time_limit,
      alteration_debit_price: settings.alteration_debit_price
    })
    toast.success('Settings saved successfully')
    settings.updated_at = new Date().toISOString()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to save settings')
  } finally {
    saving.value = false
  }
}

onMounted(fetchSettings)
</script>
