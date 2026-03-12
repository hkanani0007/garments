<template>
  <div class="space-y-6">
    <!-- Back & Header -->
    <button @click="$router.push('/admin/products')" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 transition-colors">
      <ArrowLeftIcon class="w-4 h-4" />
      Back to Products
    </button>

    <!-- Loading -->
    <div v-if="loading" class="space-y-6">
      <div class="shimmer h-20 rounded-2xl"></div>
      <div class="shimmer h-64 rounded-2xl"></div>
    </div>

    <template v-else>
      <!-- Product Header -->
      <div class="card">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div class="space-y-1">
            <h1 class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 font-mono">{{ product.d_number }}</h1>
            <div class="flex flex-wrap items-center gap-3 text-sm text-slate-500 dark:text-slate-400">
              <span>Vendor: <span class="font-medium text-slate-700 dark:text-slate-300">{{ product.vendor_code }}</span></span>
              <span>•</span>
              <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-700 rounded-full text-xs font-medium">{{ product.category }}</span>
              <span>•</span>
              <span>{{ formatDate(product.created_at) }}</span>
            </div>
          </div>
          <div class="px-4 py-2 bg-indigo-50 dark:bg-indigo-900/20 rounded-xl">
            <p class="text-xs text-indigo-500 font-medium">Total Pieces</p>
            <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ product.total_pieces?.toLocaleString('en-IN') }}</p>
          </div>
        </div>
      </div>

      <!-- Product Details Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <InfoCard label="Fabric Name" :value="product.fabric_name" />
        <InfoCard label="Fabric GSM" :value="product.fabric_gsm" />
        <InfoCard label="Fabric Content" :value="product.fabric_content" />
        <InfoCard label="Matte Size" :value="product.matte_size" />
        <InfoCard label="Per Color Pcs" :value="product.per_color_pieces" />
        <div class="card col-span-2 md:col-span-1">
          <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-2">Sizes</p>
          <div class="flex flex-wrap gap-1">
            <span v-for="s in parseSizes(product.sizes)" :key="s" class="px-2 py-0.5 text-xs bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-md font-medium">{{ s }}</span>
          </div>
        </div>
        <div class="card col-span-2 md:col-span-1">
          <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-2">Colors</p>
          <div class="flex flex-wrap gap-2">
            <div v-for="c in parseColors(product.fabric_colors)" :key="c" class="flex items-center gap-1.5">
              <span class="w-4 h-4 rounded-full border border-slate-200 dark:border-slate-600" :style="{ backgroundColor: getColorHex(c) }"></span>
              <span class="text-xs text-slate-600 dark:text-slate-400 capitalize">{{ c }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Workflow Timeline -->
      <div class="card">
        <h3 class="section-title mb-6">Workflow Progress</h3>
        <WorkflowTimeline :productId="product.id" :stages="workflowStages" />
      </div>

      <!-- Bottom Tabs -->
      <div class="card">
        <div class="flex gap-1 border-b border-slate-200 dark:border-slate-700 mb-4">
          <button
            v-for="tab in bottomTabs"
            :key="tab.key"
            @click="activeTab = tab.key"
            :class="[
              'px-4 py-2.5 text-sm font-medium border-b-2 -mb-px transition-colors',
              activeTab === tab.key
                ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400'
                : 'border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'
            ]"
          >
            {{ tab.label }}
          </button>
        </div>

        <!-- Rate Settings Tab -->
        <div v-if="activeTab === 'rates'" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-for="rate in rateFields" :key="rate.key">
              <label class="label">{{ rate.label }}</label>
              <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
                <input v-model="rates[rate.key]" type="number" step="0.01" class="input-field pl-7" />
              </div>
            </div>
          </div>
          <button @click="saveRates" class="btn-primary" :disabled="savingRates">
            {{ savingRates ? 'Saving...' : 'Save Rates' }}
          </button>
        </div>

        <!-- Activity Log Tab -->
        <div v-if="activeTab === 'logs'">
          <div v-if="activityLogs.length" class="space-y-3">
            <div v-for="log in activityLogs" :key="log.id" class="flex gap-3 py-2 border-b border-slate-100 dark:border-slate-700/50 last:border-0">
              <div class="w-2 h-2 rounded-full bg-indigo-400 mt-2 shrink-0"></div>
              <div>
                <p class="text-sm text-slate-700 dark:text-slate-300">{{ log.message }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ formatDate(log.created_at) }} • {{ log.user_name }}</p>
              </div>
            </div>
          </div>
          <p v-else class="text-sm text-slate-400 text-center py-8">No activity recorded yet</p>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import dayjs from 'dayjs'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import WorkflowTimeline from '@/components/WorkflowTimeline.vue'
import { ArrowLeftIcon } from '@heroicons/vue/24/outline'

const route = useRoute()
const router = useRouter()
const loading = ref(true)
const product = ref({})
const workflowStages = ref([])
const activeTab = ref('rates')
const rates = reactive({ 
  kariger_rate: '', 
  thread_cutting_rate: '', 
  button_rate: '', 
  handwork_rate: '', 
  press_rate: '' 
})
const savingRates = ref(false)
const activityLogs = ref([])

const bottomTabs = [
  { key: 'rates', label: 'Rate Settings' },
  { key: 'logs', label: 'Activity Log' }
]

const rateFields = [
  { key: 'kariger_rate', label: 'Kariger Rate (per piece)' },
  { key: 'thread_cutting_rate', label: 'Thread Cutting Rate' },
  { key: 'button_rate', label: 'Button (Gaj) Rate' },
  { key: 'handwork_rate', label: 'Hand Work Rate' },
  { key: 'press_rate', label: 'Press Rate' }
]

const defaultWorkflowStages = [
  { name: 'Fabric In-House Entry', role: 'Manager', status: 'not_started', details: true },
  { name: 'FPT Entry', role: 'Main Master', status: 'not_started', details: true },
  { name: 'GPT Entry', role: 'Main Master', status: 'not_started', details: true },
  { name: 'PP Entry', role: 'Main Master', status: 'not_started', details: true },
  { name: 'Photoshoot Entry', role: 'Main Master', status: 'not_started', details: true },
  { name: 'Size Grading', role: 'Main Master', status: 'not_started', details: true },
  { name: 'Cutting Details', role: 'Cutting Master', status: 'not_started', details: true },
  { name: 'Line Assignment', role: 'Line Master', status: 'not_started', details: true },
  { name: 'QC Process', role: 'QC Master', status: 'not_started', details: true },
  { name: 'Packaging', role: 'Admin', status: 'not_started', details: true },
  { name: 'Export & Invoice', role: 'Export', status: 'not_started', details: true }
]

const InfoCard = { props: ['label', 'value'], template: `<div class="card"><p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-1">{{ label }}</p><p class="text-sm font-semibold text-slate-900 dark:text-white">{{ value || '-' }}</p></div>` }

function formatDate(d) { return d ? dayjs(d).format('DD MMM YYYY') : '-' }
function parseSizes(s) { return Array.isArray(s) ? s : (s ? s.split(',').map(x => x.trim()) : []) }
function parseColors(c) { return Array.isArray(c) ? c : (c ? c.split(',').map(x => x.trim()) : []) }
function getColorHex(name) {
  const map = { white: '#ffffff', black: '#1a1a1a', red: '#ef4444', blue: '#3b82f6', green: '#22c55e', navy: '#1e3a5f', grey: '#9ca3af', gray: '#9ca3af', yellow: '#eab308', pink: '#ec4899', orange: '#f97316' }
  return map[name?.toLowerCase()] || '#94a3b8'
}

async function saveRates() {
  savingRates.value = true
  try {
    await api.post('/admin/rates', { product_id: product.value.id, ...rates })
    toast.success('Rates saved successfully')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to save rates')
  } finally {
    savingRates.value = false
  }
}

onMounted(async () => {
  try {
    const [prodRes, workflowRes] = await Promise.all([
      api.get(`/admin/products/${route.params.id}`),
      api.get(`/admin/products/${route.params.id}/workflow`).catch(() => ({ data: {} }))
    ])

    product.value = prodRes.data.data || prodRes.data
    const wfData = workflowRes.data.data || workflowRes.data

    workflowStages.value = wfData.stages || defaultWorkflowStages
    activityLogs.value = wfData.logs || []

    if (product.value.rates) {
      Object.assign(rates, product.value.rates)
    }
  } catch (err) {
    toast.error('Failed to load product details')
    router.push('/admin/products')
  } finally {
    loading.value = false
  }
})
</script>
