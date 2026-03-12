<template>
  <div class="space-y-6">
    <div>
      <h1 class="page-title">Rate Settings</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage global and product-specific production rates</p>
    </div>

    <!-- Global Rates -->
    <div class="card">
      <h3 class="section-title mb-4">Global Rates</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">These rates apply to all products unless overridden per product.</p>

      <div v-if="loading" class="space-y-4">
        <div v-for="i in 5" :key="i" class="shimmer h-12 rounded-xl"></div>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div v-for="field in rateFields" :key="field.key">
          <label class="label">{{ field.label }}</label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
            <input
              v-model="globalRates[field.key]"
              type="number"
              step="0.01"
              min="0"
              class="input-field pl-7"
              placeholder="0.00"
            />
          </div>
        </div>
      </div>

      <button @click="saveGlobalRates" class="btn-primary mt-6" :disabled="savingGlobal">
        <svg v-if="savingGlobal" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
        {{ savingGlobal ? 'Saving...' : 'Save Global Rates' }}
      </button>
    </div>

    <!-- Product-wise Rate Override -->
    <div class="card">
      <h3 class="section-title mb-4">Product-wise Rate Override</h3>

      <!-- Product Search -->
      <div class="mb-6">
        <label class="label">Search & Select Product</label>
        <div class="relative">
          <MagnifyingGlassIcon class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
          <input
            v-model="productSearch"
            @input="searchProducts"
            type="text"
            placeholder="Search by D.Number or Fabric Name..."
            class="input-field pl-9"
          />
        </div>
        <!-- Search Results Dropdown -->
        <div v-if="searchResults.length" class="mt-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg max-h-48 overflow-y-auto z-20 relative">
          <button
            v-for="p in searchResults"
            :key="p.id"
            @click="selectProduct(p)"
            class="w-full text-left px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors flex justify-between items-center"
          >
            <span class="text-sm">
              <span class="font-mono font-medium text-indigo-600 dark:text-indigo-400">{{ p.d_number }}</span>
              <span class="text-slate-500 ml-2">{{ p.fabric_name }}</span>
            </span>
            <span class="text-xs text-slate-400">{{ p.category }}</span>
          </button>
        </div>
      </div>

      <!-- Selected Product Rates -->
      <div v-if="selectedProduct" class="border border-indigo-200 dark:border-indigo-800 rounded-xl p-4 bg-indigo-50/50 dark:bg-indigo-900/10 mb-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <span class="font-mono font-semibold text-indigo-600 dark:text-indigo-400">{{ selectedProduct.d_number }}</span>
            <span class="text-sm text-slate-500 ml-2">{{ selectedProduct.fabric_name }}</span>
          </div>
          <button @click="selectedProduct = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
            <XMarkIcon class="w-4 h-4" />
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="field in rateFields" :key="field.key">
            <label class="label">{{ field.label }}</label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">₹</span>
              <input v-model="productRates[field.key]" type="number" step="0.01" min="0" class="input-field pl-7" placeholder="0.00" />
            </div>
          </div>
        </div>

        <button @click="saveProductRates" class="btn-primary mt-4" :disabled="savingProduct">
          {{ savingProduct ? 'Saving...' : 'Save Product Rate' }}
        </button>
      </div>

      <!-- Existing Overrides Table -->
      <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Existing Overrides</h4>
      <DataTable
        :columns="overrideColumns"
        :rows="overrides"
        :loading="loadingOverrides"
        @row-click="(row) => selectOverride(row)"
      >
        <template #cell-d_number="{ row }">
          <span class="font-mono font-medium text-indigo-600 dark:text-indigo-400">{{ row.d_number }}</span>
        </template>
        <template #cell-fabric_name="{ row }">
          <span class="text-slate-600 dark:text-slate-400">{{ row.fabric_name }}</span>
        </template>
        <template #cell-kariger_rate="{ row }">
          <span class="text-slate-700 dark:text-slate-300">₹{{ row.kariger_rate || '-' }}</span>
        </template>
        <template #cell-thread_cutting_rate="{ row }">
          <span class="text-slate-700 dark:text-slate-300">₹{{ row.thread_cutting_rate || '-' }}</span>
        </template>
        <template #cell-button_rate="{ row }">
          <span class="text-slate-700 dark:text-slate-300">₹{{ row.button_rate || '-' }}</span>
        </template>
        <template #cell-handwork_rate="{ row }">
          <span class="text-slate-700 dark:text-slate-300">₹{{ row.handwork_rate || '-' }}</span>
        </template>
        <template #cell-press_rate="{ row }">
          <span class="text-slate-700 dark:text-slate-300">₹{{ row.press_rate || '-' }}</span>
        </template>
        <template #cell-actions="{ row }">
          <button @click.stop="deleteOverride(row)" class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
            <TrashIcon class="w-4 h-4" />
          </button>
        </template>
        <template #empty>
          <p class="text-slate-400 text-sm">No product-specific rate overrides set</p>
        </template>
      </DataTable>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import DataTable from '@/components/DataTable.vue'
import { MagnifyingGlassIcon, XMarkIcon, TrashIcon } from '@heroicons/vue/24/outline'

const loading = ref(true)
const savingGlobal = ref(false)
const savingProduct = ref(false)
const loadingOverrides = ref(true)
const productSearch = ref('')
const searchResults = ref([])
const selectedProduct = ref(null)

const rateFields = [
  { key: 'kariger_rate', label: 'Kariger Rate (per piece)' },
  { key: 'thread_cutting_rate', label: 'Thread Cutting Rate' },
  { key: 'button_rate', label: 'Button (Gaj) Rate' },
  { key: 'handwork_rate', label: 'Hand Work Rate' },
  { key: 'press_rate', label: 'Press Rate' }
]

const overrideColumns = [
  { key: 'd_number', label: 'D. Number' },
  { key: 'fabric_name', label: 'Fabric Name' },
  { key: 'kariger_rate', label: 'Kariger' },
  { key: 'thread_cutting_rate', label: 'Thread' },
  { key: 'button_rate', label: 'Button' },
  { key: 'handwork_rate', label: 'Handwork' },
  { key: 'press_rate', label: 'Press' },
  { key: 'actions', label: '', width: '50px' }
]

const globalRates = reactive({ kariger_rate: '', thread_cutting_rate: '', button_rate: '', handwork_rate: '', press_rate: '' })
const productRates = reactive({ kariger_rate: '', thread_cutting_rate: '', button_rate: '', handwork_rate: '', press_rate: '' })
const overrides = ref([])

let searchTimer = null

async function fetchRates() {
  try {
    const res = await api.get('/admin/rates')
    const data = res.data.data || res.data
    if (data.global) Object.assign(globalRates, data.global)
    overrides.value = data.overrides || []
  } catch (err) {
    toast.error('Failed to load rates')
  } finally {
    loading.value = false
    loadingOverrides.value = false
  }
}

async function saveGlobalRates() {
  savingGlobal.value = true
  try {
    await api.post('/admin/rates', { type: 'global', ...globalRates })
    toast.success('Global rates saved')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to save')
  } finally {
    savingGlobal.value = false
  }
}

function searchProducts() {
  clearTimeout(searchTimer)
  if (!productSearch.value.trim()) { searchResults.value = []; return }
  searchTimer = setTimeout(async () => {
    try {
      const res = await api.get('/admin/products', { params: { search: productSearch.value, per_page: 10 } })
      searchResults.value = res.data.data || []
    } catch { searchResults.value = [] }
  }, 300)
}

function selectProduct(product) {
  selectedProduct.value = product
  searchResults.value = []
  productSearch.value = ''
  Object.assign(productRates, { kariger_rate: '', thread_cutting_rate: '', button_rate: '', handwork_rate: '', press_rate: '' })
  if (product.rates) Object.assign(productRates, product.rates)
}

function selectOverride(row) {
  selectedProduct.value = row
  Object.assign(productRates, { 
    kariger_rate: row.kariger_rate, 
    thread_cutting_rate: row.thread_cutting_rate, 
    button_rate: row.button_rate, 
    handwork_rate: row.handwork_rate, 
    press_rate: row.press_rate 
  })
}

async function saveProductRates() {
  savingProduct.value = true
  try {
    await api.post('/admin/rates', { type: 'product', product_id: selectedProduct.value.id, ...productRates })
    toast.success('Product rates saved')
    selectedProduct.value = null
    fetchRates()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to save')
  } finally {
    savingProduct.value = false
  }
}

async function deleteOverride(row) {
  try {
    await api.delete(`/admin/rates/${row.id}`)
    toast.success('Override removed')
    fetchRates()
  } catch (err) {
    toast.error('Failed to delete override')
  }
}

onMounted(fetchRates)
</script>
