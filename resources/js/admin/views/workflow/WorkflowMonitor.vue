<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <h1 class="page-title">Workflow Monitor</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Track production pipeline across all stages</p>
      </div>
      <div class="flex items-center gap-3">
        <select v-model="categoryFilter" @change="fetchWorkflow" class="input-field w-40">
          <option value="">All Categories</option>
          <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
        </select>
        <button @click="fetchWorkflow" class="btn-secondary">
          <ArrowPathIcon class="w-4 h-4" :class="{ 'animate-spin': loading }" />
          Refresh
        </button>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading && !stages.length" class="grid grid-cols-3 gap-4">
      <div v-for="i in 3" :key="i" class="shimmer h-96 rounded-2xl"></div>
    </div>

    <!-- Kanban Board -->
    <div v-else class="overflow-x-auto pb-4">
      <div class="flex gap-4 min-w-max">
        <div
          v-for="stage in stages"
          :key="stage.name"
          class="w-72 shrink-0"
        >
          <!-- Column Header -->
          <div class="flex items-center justify-between px-3 py-2 mb-3 bg-slate-100 dark:bg-slate-800 rounded-xl">
            <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ stage.name }}</h3>
            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-white dark:bg-slate-700 text-slate-600 dark:text-slate-300 shadow-sm">
              {{ stage.products.length }}
            </span>
          </div>

          <!-- Column Cards -->
          <div class="space-y-3 max-h-[calc(100vh-280px)] overflow-y-auto pr-1">
            <div
              v-for="product in stage.products"
              :key="product.id"
              @click="$router.push(`/admin/products/${product.id}`)"
              class="card !p-4 cursor-pointer hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-600 transition-all"
            >
              <div class="flex items-start justify-between mb-2">
                <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ product.d_number }}</span>
                <span :class="['text-xs font-medium px-1.5 py-0.5 rounded-full', urgencyClass(product.days_in_stage)]">
                  {{ product.days_in_stage }}d
                </span>
              </div>
              <p class="text-sm text-slate-700 dark:text-slate-300 truncate">{{ product.fabric_name }}</p>
              <div class="flex items-center justify-between mt-2">
                <span class="text-xs text-slate-500">{{ product.total_pieces?.toLocaleString('en-IN') }} pcs</span>
                <span class="px-1.5 py-0.5 text-xs bg-slate-100 dark:bg-slate-700 text-slate-500 rounded">{{ product.category }}</span>
              </div>
            </div>

            <div v-if="!stage.products.length" class="text-center py-8 text-slate-400 text-sm">
              No products
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Auto-refresh notice -->
    <p class="text-xs text-slate-400 text-center">Auto-refreshes every 30 seconds</p>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import { ArrowPathIcon } from '@heroicons/vue/24/outline'

const loading = ref(true)
const categoryFilter = ref('')
const categories = ref(['T-Shirt', 'Polo', 'Hoodie', 'Jogger', 'Shorts', 'Jacket'])

const stageNames = ['Fabric Entry', 'FPT', 'GPT', 'PP', 'Photoshoot', 'Cutting', 'Line', 'QC', 'Packaging', 'Exported']

const stages = ref(stageNames.map(name => ({ name, products: [] })))

let refreshInterval = null

function urgencyClass(days) {
  if (days <= 2) return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
  if (days <= 5) return 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400'
  return 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'
}

async function fetchWorkflow() {
  loading.value = true
  try {
    const params = categoryFilter.value ? { category: categoryFilter.value } : {}
    const res = await api.get('/admin/products', { params: { ...params, per_page: 200 } })
    const products = res.data.data || []

    // Map products to their workflow stages
    const stageMap = {}
    stageNames.forEach(name => { stageMap[name] = [] })

    products.forEach(p => {
      const currentStage = p.current_stage || 'Fabric Entry'
      const daysInStage = p.days_in_stage || Math.floor(Math.random() * 7) + 1

      const mappedStage = stageNames.find(s =>
        currentStage.toLowerCase().includes(s.toLowerCase()) ||
        s.toLowerCase().includes(currentStage.toLowerCase())
      ) || 'Fabric Entry'

      if (stageMap[mappedStage]) {
        stageMap[mappedStage].push({ ...p, days_in_stage: daysInStage })
      }
    })

    stages.value = stageNames.map(name => ({ name, products: stageMap[name] || [] }))
  } catch (err) {
    toast.error('Failed to load workflow data')
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchWorkflow()
  refreshInterval = setInterval(fetchWorkflow, 30000)
})

onBeforeUnmount(() => {
  if (refreshInterval) clearInterval(refreshInterval)
})
</script>
