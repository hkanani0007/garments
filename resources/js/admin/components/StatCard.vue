<template>
  <div class="stat-card hover:scale-[1.01] transition-transform duration-200">
    <!-- Loading Skeleton -->
    <div v-if="loading" class="space-y-3">
      <div class="shimmer h-4 w-24"></div>
      <div class="shimmer h-8 w-32"></div>
      <div class="shimmer h-3 w-20"></div>
    </div>

    <!-- Content -->
    <div v-else class="flex items-start justify-between">
      <div class="space-y-2">
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ title }}</p>
        <p class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ formattedValue }}</p>
        <div v-if="trend" class="flex items-center gap-1">
          <span
            :class="[
              'inline-flex items-center gap-0.5 text-xs font-semibold px-1.5 py-0.5 rounded-full',
              trend === 'up' ? 'text-emerald-700 bg-emerald-100 dark:text-emerald-400 dark:bg-emerald-900/30' : 'text-red-700 bg-red-100 dark:text-red-400 dark:bg-red-900/30'
            ]"
          >
            <svg v-if="trend === 'up'" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17l9.2-9.2M17 17V7H7"/></svg>
            <svg v-else class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 7l-9.2 9.2M7 7v10h10"/></svg>
            {{ trendValue }}%
          </span>
          <span class="text-xs text-slate-400">vs last month</span>
        </div>
      </div>
      <div
        :class="[
          'flex items-center justify-center w-12 h-12 rounded-2xl',
          colorClasses
        ]"
      >
        <component :is="icon" class="w-6 h-6" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  title: String,
  value: [String, Number],
  icon: Object,
  color: { type: String, default: 'indigo' },
  trend: String,
  trendValue: [String, Number],
  loading: Boolean
})

const colorClasses = computed(() => {
  const map = {
    indigo: 'bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400',
    emerald: 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400',
    amber: 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400',
    rose: 'bg-rose-100 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400',
    blue: 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
  }
  return map[props.color] || map.indigo
})

const formattedValue = computed(() => {
  if (typeof props.value === 'number') {
    return props.value.toLocaleString('en-IN')
  }
  return props.value
})
</script>

<style scoped>
.stat-card {
  border-radius: 16px;
  background-color: var(--card-light);
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
  border: 1px solid var(--border-light);
  border-left: 4px solid #C87B63;
  padding: 24px;
}
.dark .stat-card {
  background-color: var(--card-dark);
  box-shadow: 0 8px 20px rgba(0,0,0,0.5);
  border-color: var(--border-dark);
  border-left-color: #C87B63;
}
</style>
