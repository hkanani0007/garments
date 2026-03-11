<template>
  <Modal :show="show" :title="title" size="sm" @close="$emit('cancel')">
    <div class="flex flex-col items-center text-center gap-4">
      <div :class="['w-14 h-14 rounded-full flex items-center justify-center', iconBgClass]">
        <ExclamationTriangleIcon v-if="variant === 'danger'" class="w-7 h-7 text-red-600" />
        <QuestionMarkCircleIcon v-else class="w-7 h-7 text-amber-600" />
      </div>
      <div>
        <p class="text-sm text-slate-600 dark:text-slate-400">{{ message }}</p>
      </div>
    </div>

    <template #footer>
      <div class="flex justify-end gap-3">
        <button @click="$emit('cancel')" class="btn-secondary">Cancel</button>
        <button
          @click="$emit('confirm')"
          :class="variant === 'danger' ? 'btn-danger' : 'btn-primary'"
          :disabled="loading"
        >
          <svg v-if="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
          {{ confirmText }}
        </button>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { computed } from 'vue'
import Modal from './Modal.vue'
import { ExclamationTriangleIcon, QuestionMarkCircleIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  show: Boolean,
  title: { type: String, default: 'Confirm Action' },
  message: { type: String, default: 'Are you sure you want to proceed?' },
  confirmText: { type: String, default: 'Confirm' },
  variant: { type: String, default: 'danger' },
  loading: Boolean
})

defineEmits(['confirm', 'cancel'])

const iconBgClass = computed(() =>
  props.variant === 'danger' ? 'bg-red-100 dark:bg-red-900/30' : 'bg-amber-100 dark:bg-amber-900/30'
)
</script>
