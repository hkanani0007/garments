<template>
  <div
    @dragover.prevent="isDragging = true"
    @dragleave.prevent="isDragging = false"
    @drop.prevent="handleDrop"
    :class="[
      'border-2 border-dashed rounded-2xl p-8 text-center transition-all duration-200 cursor-pointer',
      isDragging
        ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/10'
        : 'border-slate-300 dark:border-slate-600 hover:border-indigo-400 dark:hover:border-indigo-500 hover:bg-slate-50 dark:hover:bg-slate-800/50'
    ]"
    @click="fileInput?.click()"
  >
    <input
      ref="fileInput"
      type="file"
      :accept="accept"
      class="hidden"
      @change="handleFileSelect"
    />

    <!-- No file selected -->
    <div v-if="!selectedFile" class="space-y-3">
      <div class="flex justify-center">
        <div class="w-14 h-14 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
          <CloudArrowUpIcon class="w-7 h-7 text-indigo-500" />
        </div>
      </div>
      <div>
        <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Drag & drop your file here</p>
        <p class="text-xs text-slate-400 mt-1">or click to browse</p>
      </div>
      <p class="text-xs text-slate-400">Accepted: {{ accept }} &bull; Max {{ maxSizeMB }}MB</p>
    </div>

    <!-- File selected -->
    <div v-else class="flex items-center justify-center gap-3" @click.stop>
      <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
        <DocumentIcon class="w-5 h-5 text-emerald-600" />
      </div>
      <div class="text-left">
        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 truncate max-w-[200px]">{{ selectedFile.name }}</p>
        <p class="text-xs text-slate-400">{{ formatSize(selectedFile.size) }}</p>
      </div>
      <button
        @click.stop="removeFile"
        class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
      >
        <XMarkIcon class="w-4 h-4" />
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { toast } from 'vue3-toastify'
import { CloudArrowUpIcon, DocumentIcon, XMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  accept: { type: String, default: '.xlsx,.xls' },
  maxSizeMB: { type: Number, default: 10 }
})

const emit = defineEmits(['file-selected', 'file-removed'])

const fileInput = ref(null)
const selectedFile = ref(null)
const isDragging = ref(false)

function validateFile(file) {
  const maxBytes = props.maxSizeMB * 1024 * 1024
  if (file.size > maxBytes) {
    toast.error(`File size exceeds ${props.maxSizeMB}MB limit`)
    return false
  }
  const exts = props.accept.split(',').map(e => e.trim().toLowerCase())
  const fileExt = '.' + file.name.split('.').pop().toLowerCase()
  if (!exts.includes(fileExt)) {
    toast.error(`Invalid file type. Accepted: ${props.accept}`)
    return false
  }
  return true
}

function handleFileSelect(e) {
  const file = e.target.files[0]
  if (file && validateFile(file)) {
    selectedFile.value = file
    emit('file-selected', file)
  }
}

function handleDrop(e) {
  isDragging.value = false
  const file = e.dataTransfer.files[0]
  if (file && validateFile(file)) {
    selectedFile.value = file
    emit('file-selected', file)
  }
}

function removeFile() {
  selectedFile.value = null
  if (fileInput.value) fileInput.value.value = ''
  emit('file-removed')
}

function formatSize(bytes) {
  if (bytes < 1024) return bytes + ' B'
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB'
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB'
}
</script>
