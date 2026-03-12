<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <h1 class="page-title">User Verification</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage and verify user registrations</p>
      </div>
    </div>

    <!-- Tabs -->
    <div class="flex gap-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl w-fit">
      <button
        v-for="tab in tabs"
        :key="tab.key"
        @click="activeTab = tab.key; currentPage = 1; fetchUsers()"
        :class="[
          'px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200',
          activeTab === tab.key
            ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm'
            : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'
        ]"
      >
        {{ tab.label }}
        <span v-if="tab.count > 0" :class="['ml-1.5 text-xs font-bold px-1.5 py-0.5 rounded-full', activeTab === tab.key ? 'bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400' : 'bg-slate-200 dark:bg-slate-600 text-slate-600 dark:text-slate-300']">
          {{ tab.count }}
        </span>
      </button>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3">
      <div class="relative flex-1">
        <MagnifyingGlassIcon class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
        <input
          v-model="search"
          @input="debounceFetch"
          type="text"
          placeholder="Search name, email, mobile..."
          class="input-field pl-9"
        />
      </div>
      <select v-model="userTypeFilter" @change="currentPage = 1; fetchUsers()" class="input-field w-full sm:w-40">
        <option value="">All Roles</option>
        <option v-for="(label, key) in userTypeLabels" :key="key" :value="key">{{ label }}</option>
      </select>
    </div>

    <!-- Table -->
    <DataTable
      :columns="columns"
      :rows="users"
      :loading="loading"
      :pagination="{ page: currentPage, perPage: perPage, total: total }"
      @page-change="currentPage = $event; fetchUsers()"
      @per-page-change="perPage = $event; currentPage = 1; fetchUsers()"
      @row-click="(row) => $router.push(`/admin/users/${row.id}`)"
    >
      <template #cell-name="{ row }">
        <div class="flex items-center gap-3">
          <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold', avatarColor(row.user_type)]">
            {{ row.name?.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2) }}
          </div>
          <div>
            <p class="font-medium text-slate-900 dark:text-white">{{ row.name }}</p>
            <p class="text-xs text-slate-500">{{ row.email }}</p>
          </div>
        </div>
      </template>

      <template #cell-user_type="{ row }">
        <span :class="['px-2 py-0.5 rounded-full text-xs font-medium', userTypeBadgeClass(row.user_type)]">
          {{ userTypeLabels[row.user_type] || row.user_type }}
        </span>
      </template>

      <template #cell-mobile="{ row }">
        <span class="text-slate-600 dark:text-slate-400 font-medium">{{ row.mobile || '-' }}</span>
      </template>

      <template #cell-status="{ row }">
        <StatusBadge :status="row.status" />
      </template>

      <template #cell-created_at="{ row }">
        <span class="text-slate-600 dark:text-slate-400 capitalize">{{ formatDate(row.created_at) }}</span>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center gap-1" @click.stop>
          <router-link :to="`/admin/users/${row.id}`" class="p-1.5 text-slate-400 hover:text-indigo-500 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
            <EyeIcon class="w-4 h-4" />
          </router-link>
          <button
            v-if="row.status === 'pending'"
            @click="quickApprove(row)"
            class="p-1.5 text-slate-400 hover:text-emerald-500 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors"
          >
            <CheckIcon class="w-4 h-4" />
          </button>
          <button
            v-if="row.status === 'pending'"
            @click="quickReject(row)"
            class="p-1.5 text-slate-400 hover:text-red-500 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
          >
            <XMarkIcon class="w-4 h-4" />
          </button>
        </div>
      </template>

      <template #empty>
        <div class="flex flex-col items-center gap-3">
          <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
            <UserGroupIcon class="w-8 h-8 text-slate-400" />
          </div>
          <p class="text-slate-500 font-medium">No users found</p>
          <p class="text-xs text-slate-400">Try adjusting your filters</p>
        </div>
      </template>
    </DataTable>

    <!-- Quick Reject Modal -->
    <Modal :show="showRejectModal" title="Reject User" size="sm" @close="showRejectModal = false">
      <div class="space-y-4">
        <div>
          <label class="label">Which step to reject?</label>
          <select v-model="rejectForm.step" class="input-field">
            <option value="personal_details">Personal Details</option>
            <option value="bank_details">Bank Details</option>
          </select>
        </div>
        <div>
          <label class="label">Reason for rejection</label>
          <textarea v-model="rejectForm.reason" rows="3" class="input-field" placeholder="Enter rejection reason..."></textarea>
        </div>
      </div>
      <template #footer>
        <div class="flex justify-end gap-3">
          <button @click="showRejectModal = false" class="btn-secondary">Cancel</button>
          <button @click="confirmReject" class="btn-danger" :disabled="!rejectForm.reason || rejectLoading">
            <svg v-if="rejectLoading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            Reject
          </button>
        </div>
      </template>
    </Modal>

    <!-- Approve Modal -->
    <Modal :show="showApproveModal" title="Approve User Profile" size="sm" @close="showApproveModal = false">
      <div class="space-y-4">
        <div>
          <label class="label text-slate-500 dark:text-slate-400 font-semibold mb-1">Final Role Assignment</label>
          <p class="text-xs text-slate-400 mb-3">Select the verified role for this user</p>
          <select v-model="approveForm.user_type" class="input-field">
            <option v-for="(label, key) in userTypeLabels" :key="key" :value="key">{{ label }}</option>
          </select>
        </div>
      </div>
      <template #footer>
        <div class="flex justify-end gap-3">
          <button @click="showApproveModal = false" class="btn-secondary px-6">Cancel</button>
          <button @click="confirmApprove" class="btn-primary flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 border-none px-6" :disabled="approveLoading">
            <svg v-if="approveLoading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            Confirm Approve
          </button>
        </div>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import dayjs from 'dayjs'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import DataTable from '@/components/DataTable.vue'
import StatusBadge from '@/components/StatusBadge.vue'
import Modal from '@/components/Modal.vue'
import { MagnifyingGlassIcon, EyeIcon, CheckIcon, XMarkIcon, UserGroupIcon } from '@heroicons/vue/24/outline'

const loading = ref(true)
const users = ref([])
const activeTab = ref('all')
const search = ref('')
const userTypeFilter = ref('')
const currentPage = ref(1)
const perPage = ref(15)
const total = ref(0)
const showRejectModal = ref(false)
const rejectLoading = ref(false)
const rejectUserId = ref(null)
const rejectForm = reactive({ step: 'personal_details', reason: '' })

const showApproveModal = ref(false)
const approveLoading = ref(false)
const approveUserId = ref(null)
const approveForm = reactive({ user_type: '' })

let debounceTimer = null

const tabs = reactive([
  { key: 'all', label: 'All', count: 0 },
  { key: 'pending', label: 'Pending', count: 0 },
  { key: 'approved', label: 'Approved', count: 0 },
  { key: 'rejected', label: 'Rejected', count: 0 }
])

const columns = [
  { key: 'name', label: 'User', sortable: true },
  { key: 'mobile', label: 'Mobile', sortable: false },
  { key: 'user_type', label: 'User Type', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
  { key: 'created_at', label: 'Submitted', sortable: true },
  { key: 'actions', label: 'Actions', width: '120px' }
]

const userTypeLabels = {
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

function avatarColor(user_type) {
  const map = { 
    manager: 'bg-blue-500', 
    main_master: 'bg-purple-500', 
    cutting_master: 'bg-orange-500', 
    line_master: 'bg-green-500', 
    qc_master: 'bg-pink-500', 
    thread_cutting: 'bg-amber-500',
    button: 'bg-indigo-500',
    hand_work: 'bg-rose-500',
    press: 'bg-teal-500',
    packaging: 'bg-violet-500',
    export: 'bg-cyan-500' 
  }
  return map[user_type] || 'bg-slate-500'
}

function userTypeBadgeClass(user_type) {
  const map = {
    manager: 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
    main_master: 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
    cutting_master: 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400',
    line_master: 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
    qc_master: 'bg-pink-100 text-pink-700 dark:bg-pink-900/30 dark:text-pink-400',
    thread_cutting: 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
    button: 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400',
    hand_work: 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
    press: 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-400',
    packaging: 'bg-violet-100 text-violet-700 dark:bg-violet-900/30 dark:text-violet-400',
    export: 'bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-400'
  }
  return map[user_type] || 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300'
}

function formatDate(date) { return dayjs(date).format('DD MMM YYYY') }

function debounceFetch() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => { currentPage.value = 1; fetchUsers() }, 400)
}

async function fetchUsers() {
  loading.value = true
  try {
    const params = { page: currentPage.value, per_page: perPage.value, search: search.value, user_type: userTypeFilter.value }
    if (activeTab.value !== 'all') params.status = activeTab.value
    const res = await api.get('/admin/users', { params })
    const d = res.data
    users.value = d.data || []
    total.value = d.meta?.total || d.total || 0
    if (d.counts) {
      tabs[0].count = d.counts.all || 0
      tabs[1].count = d.counts.pending || 0
      tabs[2].count = d.counts.approved || 0
      tabs[3].count = d.counts.rejected || 0
    }
  } catch (err) {
    toast.error('Failed to load users')
  } finally {
    loading.value = false
  }
}

async function quickApprove(user) {
  approveUserId.value = user.id
  approveForm.user_type = user.user_type || 'cutting_master'
  showApproveModal.value = true
}

async function confirmApprove() {
  approveLoading.value = true
  try {
    await api.post(`/admin/users/${approveUserId.value}/approve`, { user_type: approveForm.user_type })
    toast.success(`User approved successfully`)
    showApproveModal.value = false
    fetchUsers()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to approve user')
  } finally {
    approveLoading.value = false
  }
}

function quickReject(user) {
  rejectUserId.value = user.id
  rejectForm.step = 'personal_details'
  rejectForm.reason = ''
  showRejectModal.value = true
}

async function confirmReject() {
  rejectLoading.value = true
  try {
    await api.post(`/admin/users/${rejectUserId.value}/reject`, { step: rejectForm.step, reason: rejectForm.reason })
    toast.success('User rejected')
    showRejectModal.value = false
    fetchUsers()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to reject user')
  } finally {
    rejectLoading.value = false
  }
}

onMounted(fetchUsers)
</script>
