<template>
  <div class="relative">
    <!-- Timeline Line -->
    <div class="absolute top-0 bottom-0 left-5 w-0.5 bg-slate-200 dark:bg-slate-700"></div>

    <!-- Stage Items -->
    <div v-for="(stage, idx) in stages" :key="idx" class="relative flex gap-4 pb-8 last:pb-0">
      <!-- Status Circle -->
      <div class="relative z-10 flex items-center justify-center w-10 h-10 rounded-full border-2 shrink-0"
        :class="stageCircleClass(stage.status)"
      >
        <CheckCircleIcon v-if="stage.status === 'completed'" class="w-5 h-5" />
        <ClockIcon v-else-if="stage.status === 'pending_approval'" class="w-5 h-5 animate-pulse" />
        <XCircleIcon v-else-if="stage.status === 'rejected'" class="w-5 h-5" />
        <div v-else class="w-3 h-3 rounded-full bg-slate-300 dark:bg-slate-600"></div>
      </div>

      <!-- Stage Card -->
      <div class="flex-1 min-w-0">
        <div
          @click="toggleExpand(idx)"
          :class="[
            'p-4 rounded-xl border transition-all duration-200 cursor-pointer',
            stage.status === 'completed' ? 'bg-emerald-50 dark:bg-emerald-900/10 border-emerald-200 dark:border-emerald-800' :
            stage.status === 'pending_approval' ? 'bg-amber-50 dark:bg-amber-900/10 border-amber-200 dark:border-amber-800' :
            stage.status === 'rejected' ? 'bg-red-50 dark:bg-red-900/10 border-red-200 dark:border-red-800' :
            'bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700'
          ]"
        >
          <div class="flex items-start justify-between">
            <div class="space-y-1">
              <h4 class="text-sm font-semibold text-slate-900 dark:text-white">{{ stage.name }}</h4>
              <p class="text-xs text-slate-500 dark:text-slate-400">{{ stage.role }}</p>
              <p v-if="stage.date" class="text-xs text-slate-400">{{ formatDate(stage.date) }}</p>
            </div>
            <div class="flex items-center gap-2">
              <StatusBadge :status="stage.status" />
              <ChevronDownIcon
                class="w-4 h-4 text-slate-400 transition-transform duration-200"
                :class="{ 'rotate-180': expanded[idx] }"
              />
            </div>
          </div>

          <!-- Expanded Details -->
          <transition
            enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="max-h-0 opacity-0"
            enter-to-class="max-h-96 opacity-100"
            leave-active-class="transition-all duration-150 ease-in"
            leave-from-class="max-h-96 opacity-100"
            leave-to-class="max-h-0 opacity-0"
          >
            <div v-if="expanded[idx] && stage.details" class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-700 overflow-hidden">
              <div class="text-xs text-slate-600 dark:text-slate-400 space-y-1">
                <p v-if="stage.submittedBy"><span class="font-medium">Submitted by:</span> {{ stage.submittedBy }}</p>
                <p v-if="stage.submittedAt"><span class="font-medium">Submitted:</span> {{ formatDate(stage.submittedAt) }}</p>
                <p v-if="stage.approvedAt"><span class="font-medium">Approved:</span> {{ formatDate(stage.approvedAt) }}</p>
                <p v-if="stage.rejectedAt"><span class="font-medium">Rejected:</span> {{ formatDate(stage.rejectedAt) }}</p>
                <p v-if="stage.rejectionReason"><span class="font-medium">Reason:</span> {{ stage.rejectionReason }}</p>
                <p v-if="stage.notes"><span class="font-medium">Notes:</span> {{ stage.notes }}</p>
              </div>
            </div>
          </transition>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import dayjs from 'dayjs'
import StatusBadge from './StatusBadge.vue'
import { CheckCircleIcon, ClockIcon, XCircleIcon, ChevronDownIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  productId: [String, Number],
  stages: { type: Array, default: () => [] }
})

const expanded = reactive({})

function toggleExpand(idx) {
  expanded[idx] = !expanded[idx]
}

function stageCircleClass(status) {
  return {
    completed: 'border-emerald-500 bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400',
    pending_approval: 'border-amber-500 bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400',
    rejected: 'border-red-500 bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400',
    not_started: 'border-slate-300 bg-white text-slate-400 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-500'
  }[status] || 'border-slate-300 bg-white text-slate-400 dark:border-slate-600 dark:bg-slate-800'
}

function formatDate(date) {
  return dayjs(date).format('DD MMM YYYY')
}
</script>
