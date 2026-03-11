<template>
  <div>
    <!-- Table Container -->
    <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
      <table class="w-full text-sm">
        <!-- Header -->
        <thead>
          <tr class="border-b" style="background-color: var(--bg-light); border-color: var(--border-light);">
            <th
              v-for="col in columns"
              :key="col.key"
              :style="col.width ? { width: col.width } : {}"
              :class="[
                'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider',
                col.sortable ? 'cursor-pointer select-none transition-colors hover:opacity-80' : ''
              ]"
              style="color: var(--text-secondary-light);"
              @click="col.sortable && handleSort(col.key)"
            >
              <div class="flex items-center gap-1.5">
                {{ col.label }}
                <span v-if="col.sortable && sortKey === col.key" class="text-indigo-500">
                  <svg v-if="sortOrder === 'asc'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                  <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
              </div>
            </th>
          </tr>
        </thead>

        <!-- Loading Skeleton -->
        <tbody v-if="loading">
          <tr v-for="r in 5" :key="r" class="border-b border-slate-100 dark:border-slate-700/50">
            <td v-for="col in columns" :key="col.key" class="px-4 py-3">
              <div class="shimmer h-4 rounded" :style="{ width: Math.random() * 40 + 60 + '%' }"></div>
            </td>
          </tr>
        </tbody>

        <!-- Data Rows -->
        <tbody v-else-if="rows.length">
          <tr
            v-for="(row, idx) in rows"
            :key="idx"
            class="theme-table-row transition-colors cursor-pointer"
            @click="$emit('row-click', row)"
          >
            <td v-for="col in columns" :key="col.key" class="px-4 py-3" style="color: var(--text-primary-light);">
              <slot :name="'cell-' + col.key" :row="row" :value="row[col.key]">
                {{ row[col.key] }}
              </slot>
            </td>
          </tr>
        </tbody>

        <!-- Empty State -->
        <tbody v-else>
          <tr>
            <td :colspan="columns.length" class="px-4 py-16 text-center">
              <slot name="empty">
                <div class="flex flex-col items-center gap-3">
                  <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                  </div>
                  <p class="text-slate-500 dark:text-slate-400 font-medium">No data found</p>
                </div>
              </slot>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && pagination.total > 0" class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-4">
      <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
        <span>Show</span>
        <select
          :value="pagination.perPage"
          @change="$emit('per-page-change', Number($event.target.value))"
          class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white px-2 py-1 text-sm focus:ring-2 focus:ring-indigo-500"
        >
          <option v-for="n in [10, 15, 25, 50]" :key="n" :value="n">{{ n }}</option>
        </select>
        <span>of {{ pagination.total }} entries</span>
      </div>

      <div class="flex items-center gap-1">
        <button
          :disabled="pagination.page <= 1"
          @click="$emit('page-change', pagination.page - 1)"
          class="px-3 py-1.5 text-sm rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        >
          Previous
        </button>
        <button
          v-for="p in visiblePages"
          :key="p"
          @click="p !== '...' && $emit('page-change', p)"
          :class="[
            'px-3 py-1.5 text-sm rounded-lg transition-colors',
            p === pagination.page
              ? 'bg-indigo-600 text-white font-medium'
              : p === '...'
                ? 'text-slate-400 cursor-default'
                : 'border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700'
          ]"
        >
          {{ p }}
        </button>
        <button
          :disabled="pagination.page >= totalPages"
          @click="$emit('page-change', pagination.page + 1)"
          class="px-3 py-1.5 text-sm rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  columns: { type: Array, required: true },
  rows: { type: Array, default: () => [] },
  loading: Boolean,
  pagination: { type: Object, default: null }
})

defineEmits(['sort', 'page-change', 'per-page-change', 'row-click'])

const sortKey = ref('')
const sortOrder = ref('asc')

const totalPages = computed(() => {
  if (!props.pagination) return 0
  return Math.ceil(props.pagination.total / props.pagination.perPage)
})

const visiblePages = computed(() => {
  const total = totalPages.value
  const current = props.pagination?.page || 1
  if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1)
  const pages = []
  if (current <= 3) {
    pages.push(1, 2, 3, 4, '...', total)
  } else if (current >= total - 2) {
    pages.push(1, '...', total - 3, total - 2, total - 1, total)
  } else {
    pages.push(1, '...', current - 1, current, current + 1, '...', total)
  }
  return pages
})

function handleSort(key) {
  if (sortKey.value === key) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortKey.value = key
    sortOrder.value = 'asc'
  }
}
</script>

<style scoped>
.theme-table-row {
  border-bottom: 1px solid var(--border-light);
  background-color: var(--card-light);
}
.theme-table-row:hover {
  background: linear-gradient(to right, rgba(200,123,99,0.05), transparent);
}
.dark .theme-table-row {
  border-bottom-color: var(--border-dark);
  background-color: var(--card-dark);
}
.dark .theme-table-row:hover {
  background: linear-gradient(to right, rgba(200,123,99,0.1), transparent);
}
.dark th {
  background-color: #202020 !important;
  color: var(--text-secondary-dark) !important;
  border-bottom-color: var(--border-dark) !important;
}
</style>
