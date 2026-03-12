<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <h1 class="page-title">Products</h1>
        <span class="text-sm bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-semibold px-2.5 py-0.5 rounded-full">{{ total }}</span>
      </div>
      <router-link to="/admin/products/import" class="btn-primary">
        <ArrowUpTrayIcon class="w-5 h-5" />
        Import Excel
      </router-link>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3">
      <div class="relative flex-1">
        <MagnifyingGlassIcon class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
        <input v-model="search" @input="debounceFetch" type="text" placeholder="Search D.Number, Vendor Code, Fabric..." class="input-field pl-9" />
      </div>
      <select v-model="categoryFilter" @change="currentPage = 1; fetchProducts()" class="input-field w-full sm:w-40">
        <option value="">All Categories</option>
        <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
      </select>
    </div>

    <!-- Table -->
    <DataTable
      :columns="columns"
      :rows="products"
      :loading="loading"
      :pagination="{ page: currentPage, perPage: perPage, total: total }"
      @page-change="currentPage = $event; fetchProducts()"
      @per-page-change="perPage = $event; currentPage = 1; fetchProducts()"
      @row-click="(row) => $router.push(`/admin/products/${row.id}`)"
    >
      <template #cell-d_number="{ row }">
        <span class="font-mono font-semibold text-indigo-600 dark:text-indigo-400">{{ row.d_number }}</span>
      </template>

      <template #cell-vendor_code="{ row }">
        <span class="text-slate-600 dark:text-slate-400 font-medium">{{ row.vendor_code }}</span>
      </template>

      <template #cell-fabric_name="{ row }">
        <span class="text-slate-600 dark:text-slate-400">{{ row.fabric_name }}</span>
      </template>

      <template #cell-category="{ row }">
        <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs rounded-full">{{ row.category }}</span>
      </template>

      <template #cell-sizes="{ row }">
        <div class="flex gap-1 flex-wrap">
          <span v-for="s in parseSizes(row.sizes)" :key="s" class="px-1.5 py-0.5 text-xs bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded font-medium">{{ s }}</span>
        </div>
      </template>

      <template #cell-fabric_colors="{ row }">
        <div class="flex gap-1 flex-wrap">
          <span v-for="c in parseColors(row.fabric_colors)" :key="c" class="w-5 h-5 rounded-full border-2 border-white dark:border-slate-800 shadow-sm" :style="{ backgroundColor: getColorHex(c) }" :title="c"></span>
        </div>
      </template>

      <template #cell-total_pieces="{ row }">
        <span class="font-semibold text-slate-700 dark:text-slate-300">{{ row.total_pieces?.toLocaleString('en-IN') }}</span>
      </template>

      <template #cell-created_at="{ row }">
        <span class="text-slate-600 dark:text-slate-400">{{ formatDate(row.created_at) }}</span>
      </template>

      <template #cell-workflow_status="{ row }">
        <div class="flex items-center gap-2">
          <div class="flex-1 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
            <div class="h-full bg-indigo-500 rounded-full transition-all" :style="{ width: (row.workflow_progress || 0) + '%' }"></div>
          </div>
          <span class="text-xs text-slate-500 font-medium whitespace-nowrap">{{ row.workflow_progress || 0 }}%</span>
        </div>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center gap-1" @click.stop>
          <router-link :to="`/admin/products/${row.id}`" class="p-1.5 text-slate-400 hover:text-indigo-500 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
            <EyeIcon class="w-4 h-4" />
          </router-link>
          <button @click="confirmDelete(row)" class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
            <TrashIcon class="w-4 h-4" />
          </button>
        </div>
      </template>

      <template #empty>
        <div class="flex flex-col items-center gap-3">
          <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
            <CubeIcon class="w-8 h-8 text-slate-400" />
          </div>
          <p class="text-slate-500 font-medium">No products yet</p>
          <p class="text-xs text-slate-400">Import your first Excel file</p>
          <router-link to="/admin/products/import" class="btn-primary text-sm mt-2">Import Excel</router-link>
        </div>
      </template>
    </DataTable>

    <!-- Delete Confirm -->
    <ConfirmDialog
      :show="showDeleteDialog"
      title="Delete Product"
      :message="`Are you sure you want to delete product ${deleteTarget?.d_number}? This action cannot be undone.`"
      confirmText="Delete"
      variant="danger"
      :loading="deleteLoading"
      @confirm="doDelete"
      @cancel="showDeleteDialog = false"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import dayjs from 'dayjs'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import DataTable from '@/components/DataTable.vue'
import ConfirmDialog from '@/components/ConfirmDialog.vue'
import { MagnifyingGlassIcon, ArrowUpTrayIcon, EyeIcon, TrashIcon, CubeIcon } from '@heroicons/vue/24/outline'

const loading = ref(true)
const products = ref([])
const search = ref('')
const categoryFilter = ref('')
const currentPage = ref(1)
const perPage = ref(15)
const total = ref(0)
const categories = ref(['T-Shirt', 'Polo', 'Hoodie', 'Jogger', 'Shorts', 'Jacket'])
const showDeleteDialog = ref(false)
const deleteTarget = ref(null)
const deleteLoading = ref(false)

let debounceTimer = null

const columns = [
  { key: 'd_number', label: 'D. Number', sortable: true },
  { key: 'vendor_code', label: 'Vendor Code', sortable: true },
  { key: 'fabric_name', label: 'Fabric Name', sortable: false },
  { key: 'category', label: 'Category', sortable: true },
  { key: 'sizes', label: 'Sizes' },
  { key: 'fabric_colors', label: 'Colors' },
  { key: 'total_pieces', label: 'Total Pcs', sortable: true },
  { key: 'created_at', label: 'Date', sortable: true },
  { key: 'workflow_status', label: 'Progress', width: '140px' },
  { key: 'actions', label: 'Actions', width: '80px' }
]

function formatDate(d) { return dayjs(d).format('DD MMM YYYY') }
function parseSizes(sizes) { return Array.isArray(sizes) ? sizes : (sizes ? sizes.split(',').map(s => s.trim()) : []) }
function parseColors(colors) { return Array.isArray(colors) ? colors : (colors ? colors.split(',').map(c => c.trim()) : []) }
function getColorHex(name) {
  const map = { white: '#ffffff', black: '#1a1a1a', red: '#ef4444', blue: '#3b82f6', green: '#22c55e', navy: '#1e3a5f', grey: '#9ca3af', gray: '#9ca3af', yellow: '#eab308', pink: '#ec4899', orange: '#f97316', brown: '#92400e', beige: '#d4c5a9', maroon: '#7f1d1d', cream: '#fefce8' }
  return map[name?.toLowerCase()] || '#94a3b8'
}

function debounceFetch() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => { currentPage.value = 1; fetchProducts() }, 400)
}

async function fetchProducts() {
  loading.value = true
  try {
    const params = { page: currentPage.value, per_page: perPage.value, search: search.value, category: categoryFilter.value }
    const res = await api.get('/admin/products', { params })
    const d = res.data
    products.value = d.data || []
    total.value = d.meta?.total || d.total || 0
  } catch (err) {
    toast.error('Failed to load products')
  } finally {
    loading.value = false
  }
}

function confirmDelete(product) {
  deleteTarget.value = product
  showDeleteDialog.value = true
}

async function doDelete() {
  deleteLoading.value = true
  try {
    await api.delete(`/admin/products/${deleteTarget.value.id}`)
    toast.success('Product deleted')
    showDeleteDialog.value = false
    fetchProducts()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to delete product')
  } finally {
    deleteLoading.value = false
  }
}

onMounted(fetchProducts)
</script>
