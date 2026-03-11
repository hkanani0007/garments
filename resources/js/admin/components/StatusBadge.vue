<template>
  <span
    :class="[
      'inline-flex items-center gap-1.5 rounded-full text-xs font-medium px-2.5 py-1',
      statusClasses
    ]"
  >
    <span :class="['w-1.5 h-1.5 rounded-full', dotClass]"></span>
    {{ label }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: { type: String, required: true }
})

const statusMap = {
  pending: { label: 'Pending', classes: 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400', dot: 'bg-amber-500' },
  approved: { label: 'Approved', classes: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400', dot: 'bg-emerald-500' },
  rejected: { label: 'Rejected', classes: 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400', dot: 'bg-red-500' },
  active: { label: 'Active', classes: 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400', dot: 'bg-blue-500' },
  completed: { label: 'Completed', classes: 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400', dot: 'bg-green-500' },
  not_started: { label: 'Not Started', classes: 'bg-slate-100 text-slate-500 dark:bg-slate-700/50 dark:text-slate-400', dot: 'bg-slate-400' },
  pending_approval: { label: 'Pending Approval', classes: 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400', dot: 'bg-amber-500 animate-pulse' }
}

const config = computed(() => statusMap[props.status] || statusMap.not_started)
const label = computed(() => config.value.label)
const statusClasses = computed(() => config.value.classes)
const dotClass = computed(() => config.value.dot)
</script>
