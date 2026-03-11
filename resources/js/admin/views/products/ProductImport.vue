<template>
  <div class="space-y-6">
    <div>
      <h1 class="page-title">Import Products</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Upload an Excel file to bulk import products</p>
    </div>

    <!-- Steps Indicator -->
    <div class="flex items-center justify-center gap-2">
      <div v-for="(s, idx) in steps" :key="idx" class="flex items-center gap-2">
        <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold transition-all', currentStep > idx ? 'bg-emerald-500 text-white' : currentStep === idx ? 'bg-indigo-600 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-500']">
          <CheckIcon v-if="currentStep > idx" class="w-4 h-4" />
          <span v-else>{{ idx + 1 }}</span>
        </div>
        <span :class="['text-sm font-medium hidden sm:inline', currentStep >= idx ? 'text-slate-900 dark:text-white' : 'text-slate-400']">{{ s }}</span>
        <div v-if="idx < steps.length - 1" class="w-8 sm:w-16 h-0.5 bg-slate-200 dark:bg-slate-700">
          <div class="h-full bg-indigo-600 transition-all" :style="{ width: currentStep > idx ? '100%' : '0%' }"></div>
        </div>
      </div>
    </div>

    <!-- Step 1: Upload -->
    <div v-if="currentStep === 0" class="card max-w-2xl mx-auto">
      <FileUpload accept=".xlsx,.xls" :maxSizeMB="10" @file-selected="onFileSelected" @file-removed="file = null" />

      <div class="mt-4 flex items-center justify-between">
        <button @click="downloadTemplate" class="btn-secondary text-sm">
          <ArrowDownTrayIcon class="w-4 h-4" />
          Download Template
        </button>
        <button @click="parseFile" class="btn-primary" :disabled="!file || parsing">
          <svg v-if="parsing" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
          {{ parsing ? 'Parsing...' : 'Next' }}
        </button>
      </div>
    </div>

    <!-- Step 2: Preview -->
    <div v-if="currentStep === 1" class="card">
      <div class="flex items-center justify-between mb-4">
        <h3 class="section-title">Preview Data</h3>
        <span class="text-sm text-slate-500">{{ parsedData.length }} rows found</span>
      </div>

      <div class="overflow-x-auto max-h-96 border border-slate-200 dark:border-slate-700 rounded-xl">
        <table class="w-full text-sm">
          <thead class="sticky top-0 bg-slate-50 dark:bg-slate-800">
            <tr>
              <th v-for="col in previewColumns" :key="col" class="px-3 py-2 text-left text-xs font-semibold text-slate-500 uppercase whitespace-nowrap">{{ col }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, idx) in parsedData" :key="idx"
              :class="[
                'border-b border-slate-100 dark:border-slate-700/50',
                row._hasError ? 'bg-red-50 dark:bg-red-900/10' : ''
              ]"
            >
              <td v-for="col in previewColumns" :key="col" class="px-3 py-2 text-slate-700 dark:text-slate-300 whitespace-nowrap">
                <span :class="{ 'text-red-500 font-medium': row._errors?.[col] }" :title="row._errors?.[col]">
                  {{ row[col] || '-' }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="errorCount > 0" class="mt-3 p-3 bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-xl">
        <p class="text-sm text-red-600 dark:text-red-400">{{ errorCount }} row(s) have validation errors. They will be skipped during import.</p>
      </div>

      <div class="mt-4 flex justify-between">
        <button @click="currentStep = 0" class="btn-secondary">Back</button>
        <button @click="importProducts" class="btn-primary" :disabled="importing">
          <svg v-if="importing" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
          {{ importing ? 'Importing...' : `Import ${parsedData.length - errorCount} Products` }}
        </button>
      </div>
    </div>

    <!-- Step 3: Result -->
    <div v-if="currentStep === 2" class="card max-w-lg mx-auto text-center py-12">
      <template v-if="importSuccess">
        <div class="w-20 h-20 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center mx-auto mb-4">
          <CheckCircleIcon class="w-10 h-10 text-emerald-500" />
        </div>
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Import Successful!</h3>
        <p class="text-slate-500 dark:text-slate-400">{{ importedCount }} products imported successfully.</p>
      </template>
      <template v-else>
        <div class="w-20 h-20 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center mx-auto mb-4">
          <XCircleIcon class="w-10 h-10 text-red-500" />
        </div>
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Import Failed</h3>
        <p class="text-slate-500 dark:text-slate-400">{{ importError }}</p>
      </template>

      <div class="flex justify-center gap-3 mt-6">
        <router-link to="/admin/products" class="btn-primary">View Products</router-link>
        <button @click="resetWizard" class="btn-secondary">Import Another</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import * as XLSX from 'xlsx'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import FileUpload from '@/components/FileUpload.vue'
import { ArrowDownTrayIcon, CheckIcon, CheckCircleIcon, XCircleIcon } from '@heroicons/vue/24/outline'

const steps = ['Upload', 'Preview', 'Result']
const currentStep = ref(0)
const file = ref(null)
const parsing = ref(false)
const importing = ref(false)
const parsedData = ref([])
const previewColumns = ref([])
const errorCount = ref(0)
const importSuccess = ref(false)
const importedCount = ref(0)
const importError = ref('')

const expectedColumns = ['Vendor Code', 'Fabric Content', 'Date', 'Per Color Pieces', 'D.Number', 'Fabric GSM', 'Category', 'Fabric Colors', 'Sizes', 'Matte Size', 'Fabric Name', 'Total Pieces']

function onFileSelected(f) { file.value = f }

function downloadTemplate() {
  const ws = XLSX.utils.aoa_to_sheet([expectedColumns])
  const wb = XLSX.utils.book_new()
  XLSX.utils.book_append_sheet(wb, ws, 'Products')
  XLSX.writeFile(wb, 'product_import_template.xlsx')
  toast.success('Template downloaded')
}

async function parseFile() {
  if (!file.value) return
  parsing.value = true

  try {
    const data = await file.value.arrayBuffer()
    const wb = XLSX.read(data, { type: 'array' })
    const ws = wb.Sheets[wb.SheetNames[0]]
    const rows = XLSX.utils.sheet_to_json(ws, { defval: '' })

    if (!rows.length) {
      toast.error('File is empty')
      parsing.value = false
      return
    }

    previewColumns.value = Object.keys(rows[0]).filter(k => !k.startsWith('_'))
    let errCount = 0

    parsedData.value = rows.map(row => {
      const errors = {}
      if (!row['D.Number'] && !row['d_number']) errors['D.Number'] = 'Required'
      if (!row['Vendor Code'] && !row['vendor_code']) errors['Vendor Code'] = 'Required'

      const hasError = Object.keys(errors).length > 0
      if (hasError) errCount++

      return { ...row, _hasError: hasError, _errors: errors }
    })

    errorCount.value = errCount
    currentStep.value = 1
  } catch (err) {
    toast.error('Failed to parse file. Please check the format.')
  } finally {
    parsing.value = false
  }
}

async function importProducts() {
  importing.value = true
  try {
    const formData = new FormData()
    formData.append('file', file.value)

    const res = await api.post('/admin/products/import', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })

    importSuccess.value = true
    importedCount.value = res.data.imported || res.data.count || parsedData.value.length
    currentStep.value = 2
    toast.success(`${importedCount.value} products imported!`)
  } catch (err) {
    importSuccess.value = false
    importError.value = err.response?.data?.message || 'Import failed. Please try again.'
    currentStep.value = 2
  } finally {
    importing.value = false
  }
}

function resetWizard() {
  currentStep.value = 0
  file.value = null
  parsedData.value = []
  previewColumns.value = []
  errorCount.value = 0
  importSuccess.value = false
  importedCount.value = 0
  importError.value = ''
}
</script>
