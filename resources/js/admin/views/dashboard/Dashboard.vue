<template>
  <div class="space-y-6">
    <!-- Page Title -->
    <div>
      <h1 class="page-title">Dashboard</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
        {{ greetingMessage }}! Here's your production overview.
      </p>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
      <StatCard
        title="Total Products"
        :value="stats.totalProducts"
        :icon="CubeIcon"
        color="indigo"
        :trend="stats.productsTrend"
        :trendValue="stats.productsTrendValue"
        :loading="loading"
      />
      <router-link to="/admin/users" class="block">
        <StatCard
          title="Pending Verifications"
          :value="stats.pendingVerifications"
          :icon="UserIcon"
          color="amber"
          :loading="loading"
        />
      </router-link>
      <StatCard
        title="Active Productions"
        :value="stats.activeProductions"
        :icon="ChartBarIcon"
        color="emerald"
        :trend="stats.productionTrend"
        :trendValue="stats.productionTrendValue"
        :loading="loading"
      />
      <StatCard
        title="Completed Today"
        :value="stats.completedToday"
        :icon="CheckCircleIcon"
        color="rose"
        :loading="loading"
      />
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Production by Stage (2 cols) -->
      <div class="card lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
          <h3 class="section-title">Production by Stage</h3>
        </div>
        <div v-if="loading" class="shimmer h-64 rounded-xl"></div>
        <div v-else class="h-64">
          <Bar :data="stageChartData" :options="barOptions" />
        </div>
      </div>

      <!-- Category Distribution (1 col) -->
      <div class="card">
        <h3 class="section-title mb-4">Product Categories</h3>
        <div v-if="loading" class="shimmer h-64 rounded-xl"></div>
        <div v-else class="h-64 flex items-center justify-center">
          <Doughnut :data="categoryChartData" :options="doughnutOptions" />
        </div>
      </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Recent Products -->
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h3 class="section-title">Recent Products</h3>
          <router-link to="/admin/products" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-medium">View All →</router-link>
        </div>
        <div v-if="loading" class="space-y-3">
          <div v-for="i in 5" :key="i" class="shimmer h-12 rounded-lg"></div>
        </div>
        <div v-else class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-slate-200 dark:border-slate-700">
                <th class="text-left py-2 text-xs font-semibold text-slate-500 uppercase">D.Number</th>
                <th class="text-left py-2 text-xs font-semibold text-slate-500 uppercase">Vendor</th>
                <th class="text-left py-2 text-xs font-semibold text-slate-500 uppercase">Category</th>
                <th class="text-right py-2 text-xs font-semibold text-slate-500 uppercase">Pieces</th>
                <th class="text-left py-2 text-xs font-semibold text-slate-500 uppercase">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="product in recentProducts" :key="product.id" class="border-b border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer" @click="$router.push(`/admin/products/${product.id}`)">
                <td class="py-2.5 font-mono text-indigo-600 dark:text-indigo-400 font-medium">{{ product.d_number }}</td>
                <td class="py-2.5 text-slate-700 dark:text-slate-300">{{ product.vendor_code }}</td>
                <td class="py-2.5">
                  <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs rounded-full">{{ product.category }}</span>
                </td>
                <td class="py-2.5 text-right text-slate-700 dark:text-slate-300">{{ product.total_pieces?.toLocaleString('en-IN') }}</td>
                <td class="py-2.5"><StatusBadge :status="product.status || 'active'" /></td>
              </tr>
            </tbody>
          </table>
          <div v-if="!recentProducts.length" class="py-8 text-center text-slate-400 text-sm">No products yet</div>
        </div>
      </div>

      <!-- Pending Verifications -->
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h3 class="section-title">Pending Verifications</h3>
          <router-link to="/admin/users" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-medium">View All →</router-link>
        </div>
        <div v-if="loading" class="space-y-3">
          <div v-for="i in 5" :key="i" class="shimmer h-14 rounded-lg"></div>
        </div>
        <div v-else>
          <div v-for="user in pendingUsers" :key="user.id" class="flex items-center justify-between py-3 border-b border-slate-100 dark:border-slate-700/50 last:border-0">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white text-xs font-bold">
                {{ user.name?.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2) }}
              </div>
              <div>
                <p class="text-sm font-medium text-slate-900 dark:text-white">{{ user.name }}</p>
                <p class="text-xs text-slate-500">{{ roleLabels[user.user_type] || user.user_type }} &bull; {{ formatDate(user.created_at) }}</p>
              </div>
            </div>
            <router-link :to="`/admin/users/${user.id}`" class="px-3 py-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/40 transition-colors">
              Review
            </router-link>
          </div>
          <div v-if="!pendingUsers.length" class="py-8 text-center text-slate-400 text-sm">No pending verifications</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { Bar, Doughnut } from 'vue-chartjs'
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, ArcElement } from 'chart.js'
import dayjs from 'dayjs'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import StatCard from '@/components/StatCard.vue'
import StatusBadge from '@/components/StatusBadge.vue'
import { CubeIcon, UserIcon, ChartBarIcon, CheckCircleIcon } from '@heroicons/vue/24/outline'

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, ArcElement)

const loading = ref(true)
const stats = reactive({
  totalProducts: 0,
  pendingVerifications: 0,
  activeProductions: 0,
  completedToday: 0,
  productsTrend: 'up',
  productsTrendValue: 12,
  productionTrend: 'up',
  productionTrendValue: 8
})
const recentProducts = ref([])
const pendingUsers = ref([])

const greetingMessage = computed(() => {
  const hour = new Date().getHours()
  if (hour < 12) return 'Good Morning'
  if (hour < 17) return 'Good Afternoon'
  return 'Good Evening'
})

const roleLabels = {
  manager: 'Manager',
  main_master: 'Main Master',
  cutting_master: 'Cutting Master',
  line_master: 'Line Master',
  qc_master: 'QC Master',
  thread_cutting: 'Thread Cutting',
  button: 'Button',
  hand_work: 'Hand Work',
  press: 'Press',
  packaging: 'Packaging',
  export: 'Export'
}

const stageChartData = reactive({
  labels: ['Fabric Entry', 'FPT', 'GPT', 'Cutting', 'Line', 'QC', 'Packaging', 'Exported'],
  datasets: [{
    label: 'Products',
    data: [0, 0, 0, 0, 0, 0, 0, 0],
    backgroundColor: [
      'rgba(99,102,241,0.8)', 'rgba(139,92,246,0.8)', 'rgba(168,85,247,0.8)', 'rgba(236,72,153,0.8)',
      'rgba(16,185,129,0.8)', 'rgba(59,130,246,0.8)', 'rgba(245,158,11,0.8)', 'rgba(34,197,94,0.8)'
    ],
    borderRadius: 8,
    borderSkipped: false
  }]
})

const categoryChartData = reactive({
  labels: ['T-Shirt', 'Polo', 'Hoodie', 'Jogger', 'Shorts'],
  datasets: [{
    data: [30, 25, 20, 15, 10],
    backgroundColor: [
      'rgba(99,102,241,0.8)', 'rgba(168,85,247,0.8)', 'rgba(236,72,153,0.8)',
      'rgba(16,185,129,0.8)', 'rgba(245,158,11,0.8)'
    ],
    borderWidth: 0
  }]
})

const barOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: { backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#cbd5e1', borderColor: '#334155', borderWidth: 1, cornerRadius: 8, padding: 12 }
  },
  scales: {
    x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
    y: { grid: { color: 'rgba(148,163,184,0.1)' }, ticks: { color: '#94a3b8', font: { size: 11 } }, beginAtZero: true }
  }
}

const doughnutOptions = {
  responsive: true,
  maintainAspectRatio: false,
  cutout: '65%',
  plugins: {
    legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 16, usePointStyle: true, pointStyleWidth: 8, font: { size: 11 } } },
    tooltip: { backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#cbd5e1', borderColor: '#334155', borderWidth: 1, cornerRadius: 8, padding: 12 }
  }
}

function formatDate(date) {
  return dayjs(date).format('DD MMM YYYY')
}

onMounted(async () => {
  try {
    const res = await api.get('/admin/dashboard')
    const data = res.data.data || res.data

    if (data.stats) {
      Object.assign(stats, data.stats)
    }
    if (data.chartData?.stages) {
      stageChartData.datasets[0].data = data.chartData.stages
    }
    if (data.chartData?.categories) {
      categoryChartData.labels = data.chartData.categories.labels || categoryChartData.labels
      categoryChartData.datasets[0].data = data.chartData.categories.data || categoryChartData.datasets[0].data
    }
    recentProducts.value = data.recentProducts || []
    pendingUsers.value = data.pendingUsers || []
  } catch (err) {
    toast.error('Failed to load dashboard data')
  } finally {
    loading.value = false
  }
})
</script>
