<template>
  <div class="space-y-6">
    <!-- Back Button -->
    <button @click="$router.push('/admin/users')" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 transition-colors">
      <ArrowLeftIcon class="w-4 h-4" />
      Back to Users
    </button>

    <!-- Loading State -->
    <div v-if="loading" class="space-y-6">
      <div class="shimmer h-24 rounded-2xl"></div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="shimmer h-64 rounded-2xl"></div>
        <div class="shimmer h-64 rounded-2xl"></div>
      </div>
    </div>

    <template v-else>
      <!-- Header Card -->
      <div class="card">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
          <div :class="['w-16 h-16 rounded-2xl flex items-center justify-center text-white text-xl font-bold', avatarColor]">
            {{ initials }}
          </div>
          <div class="flex-1">
            <div class="flex flex-wrap items-center gap-3">
              <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ user.name }}</h1>
              <span :class="['px-2.5 py-1 rounded-full text-xs font-medium', roleBadgeClass]">{{ roleLabel }}</span>
              <StatusBadge :status="user.status" />
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ user.email }} &bull; {{ user.mobile }}</p>
          </div>
        </div>
      </div>

      <!-- Two Column Layout -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Personal Information -->
        <div class="card">
          <h3 class="section-title mb-4">Personal Information</h3>
          <div class="space-y-4">
            <InfoRow label="Full Name" :value="user.name" />
            <InfoRow label="Email" :value="user.email" />
            <InfoRow label="Mobile" :value="user.mobile" />
            <InfoRow label="Registered" :value="formatDate(user.created_at)" />
            <InfoRow label="Last Updated" :value="formatDate(user.updated_at)" />

            <!-- Aadhar Photos -->
            <div class="pt-4 border-t border-slate-200 dark:border-slate-700">
              <p class="text-xs font-medium uppercase tracking-wide text-slate-500 mb-3">Aadhar Card Photos</p>
              <div class="grid grid-cols-2 gap-3">
                <div v-for="(photo, idx) in [user?.id_proof?.aadhar_front, user?.id_proof?.aadhar_back]" :key="idx"
                  class="aspect-[4/3] rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden cursor-pointer hover:border-indigo-400 transition-colors"
                  @click="photo?.url && openPhoto(photo.url)"
                >
                  <img v-if="photo?.url" :src="photo.url" :alt="`Aadhar Photo ${idx + 1}`" class="w-full h-full object-cover" />
                  <div v-else class="w-full h-full bg-slate-100 dark:bg-slate-700 flex flex-col items-center justify-center text-slate-400">
                    <PhotoIcon class="w-8 h-8 mb-1" />
                    <span class="text-xs">Not uploaded</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Bank Details -->
        <div class="card">
          <h3 class="section-title mb-4">Bank Details</h3>
          <div class="space-y-4">
            <InfoRow label="Account Holder" :value="user?.bank_details?.account_holder_name" />
            <InfoRow label="Account Number" :value="user?.bank_details?.account_number" />
            <InfoRow label="IFSC Code" :value="user?.bank_details?.ifsc_code" />
            <InfoRow label="IFSC Verified" :value="user?.bank_details?.ifsc_verified ? 'Yes' : 'No'" />

            <!-- Passbook Photos -->
            <div class="pt-4 border-t border-slate-200 dark:border-slate-700">
              <p class="text-xs font-medium uppercase tracking-wide text-slate-500 mb-3">Passbook / Cheque Photo</p>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="aspect-[4/3] rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden cursor-pointer hover:border-indigo-400 transition-colors"
                  @click="user?.bank_details?.passbook_images?.url && openPhoto(user.bank_details.passbook_images.url)"
                >
                  <img v-if="user?.bank_details?.passbook_images?.url" :src="user.bank_details.passbook_images.url" alt="Passbook Photo" class="w-full h-full object-cover" />
                  <div v-else class="w-full h-full bg-slate-100 dark:bg-slate-700 flex flex-col items-center justify-center text-slate-400">
                    <PhotoIcon class="w-8 h-8 mb-1" />
                    <span class="text-xs">Not uploaded</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Rejection Info (if rejected) -->
      <div v-if="user.status === 'rejected'" class="card border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/10">
        <div class="flex items-start gap-3">
          <XCircleIcon class="w-5 h-5 text-red-500 mt-0.5 shrink-0" />
          <div>
            <h4 class="font-semibold text-red-700 dark:text-red-400">{{ user.rejection_title || 'Profile Rejected' }}</h4>
            <p class="text-sm text-red-600 dark:text-red-300"><span class="font-medium">Reason:</span> {{ user.rejection_reason }}</p>
            <p class="text-xs text-red-500 mt-2">Rejected on {{ formatDate(user.reviewed_at) }}</p>
          </div>
        </div>
      </div>

      <!-- Approval Info (if approved) -->
      <div v-if="user.status === 'approved'" class="card border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/10">
        <div class="flex items-start gap-3">
          <CheckCircleIcon class="w-5 h-5 text-emerald-500 mt-0.5 shrink-0" />
          <div>
            <h4 class="font-semibold text-emerald-700 dark:text-emerald-400">Profile Approved</h4>
            <p class="text-sm text-emerald-600 dark:text-emerald-300 mt-1">Approved by {{ user.approved_by || 'Admin' }}</p>
            <p class="text-xs text-emerald-500 mt-2">Approved on {{ formatDate(user.approved_at) }}</p>
          </div>
        </div>
      </div>

      <!-- Action Buttons (if pending) -->
      <div v-if="user.status === 'pending'" class="card">
        <h3 class="section-title mb-4">Actions</h3>
        <div class="flex flex-col sm:flex-row gap-3">
          <button @click="openApproveModal" class="btn-success flex-1 justify-center" :disabled="actionLoading">
            <CheckIcon class="w-5 h-5" />
            Approve Profile
          </button>
          <button @click="showRejectModal = true" class="btn-danger flex-1 justify-center" :disabled="actionLoading">
            <XMarkIcon class="w-5 h-5" />
            Reject Profile
          </button>
        </div>
      </div>
    </template>

    <!-- Photo Viewer Modal -->
    <Modal :show="showPhotoModal" title="Document Photo" size="lg" @close="showPhotoModal = false">
      <img :src="selectedPhoto" class="w-full rounded-xl" alt="Document photo" />
    </Modal>

    <!-- Reject Modal -->
    <Modal :show="showRejectModal" title="Reject User Profile" size="md" @close="showRejectModal = false">
      <div class="space-y-4">
        <div>
          <label class="label">Which step to reject?</label>
          <div class="space-y-2 mt-2">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" v-model="rejectForm.step" value="personal_details" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
              <span class="text-sm text-slate-700 dark:text-slate-300">Personal Details</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" v-model="rejectForm.step" value="bank_details" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
              <span class="text-sm text-slate-700 dark:text-slate-300">Bank Details</span>
            </label>
          </div>
        </div>
        <div>
          <label class="label">Reason for rejection *</label>
          <textarea v-model="rejectForm.reason" rows="4" class="input-field" placeholder="Provide a detailed reason for rejection..."></textarea>
        </div>
      </div>
      <template #footer>
        <div class="flex justify-end gap-3">
          <button @click="showRejectModal = false" class="btn-secondary">Cancel</button>
          <button @click="rejectUser" class="btn-danger" :disabled="!rejectForm.reason || rejectForm.step.length === 0 || actionLoading">
            <svg v-if="actionLoading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            Confirm Reject
          </button>
        </div>
      </template>
    </Modal>

    <!-- Approve Modal -->
    <Modal :show="showApproveModal" title="Approve User Profile" size="md" @close="showApproveModal = false">
      <div class="space-y-4">
        <div>
          <label class="label">Final Role Assignment</label>
          <p class="text-xs text-slate-500 mb-2">Select the verified role for this user</p>
          <select v-model="approveForm.user_type" class="input-field">
            <option v-for="(label, role) in roleLabels" :key="role" :value="role">{{ label }}</option>
          </select>
        </div>
      </div>
      <template #footer>
        <div class="flex justify-end gap-3">
          <button @click="showApproveModal = false" class="btn-secondary">Cancel</button>
          <button @click="confirmApprove" class="btn-success" :disabled="actionLoading">
            <svg v-if="actionLoading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            Confirm Approve
          </button>
        </div>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import dayjs from 'dayjs'
import api from '@/axios'
import { toast } from 'vue3-toastify'
import StatusBadge from '@/components/StatusBadge.vue'
import Modal from '@/components/Modal.vue'
import { ArrowLeftIcon, CheckIcon, XMarkIcon, PhotoIcon, XCircleIcon, CheckCircleIcon } from '@heroicons/vue/24/outline'

const route = useRoute()
const router = useRouter()
const loading = ref(true)
const actionLoading = ref(false)
const user = ref({})
const showPhotoModal = ref(false)
const selectedPhoto = ref('')
const showRejectModal = ref(false)
const showApproveModal = ref(false)
const rejectForm = reactive({ step: ['personal_details', 'bank_details'], reason: '' })
const approveForm = reactive({ user_type: '' })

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
const roleLabel = computed(() => roleLabels[user.value.user_type] || user.value.user_type)

const initials = computed(() => {
  const name = user.value.name || 'U'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
})

const avatarColor = computed(() => {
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
  return map[user.value.user_type] || 'bg-slate-500'
})

const roleBadgeClass = computed(() => {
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
  return map[user.value.user_type] || 'bg-slate-100 text-slate-700'
})

function formatDate(date) { return date ? dayjs(date).format('DD MMM YYYY') : '-' }
function photoUrl(path) { return (import.meta.env.VITE_API_URL || 'http://localhost:8000').replace('/api/v1', '') + '/storage/' + path }
function openPhoto(photo) { selectedPhoto.value = photoUrl(photo); showPhotoModal.value = true }

const InfoRow = { props: ['label', 'value'], template: `<div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-700/50 last:border-0"><span class="text-sm text-slate-500 dark:text-slate-400">{{ label }}</span><span class="text-sm font-medium text-slate-900 dark:text-white">{{ value || '-' }}</span></div>` }

async function fetchUser() {
  loading.value = true
  try {
    const res = await api.get(`/admin/users/${route.params.id}`)
    user.value = res.data.data || res.data
  } catch (err) {
    toast.error('Failed to load user details')
    router.push('/admin/users')
  } finally {
    loading.value = false
  }
}

async function openApproveModal() {
  approveForm.user_type = user.value.user_type
  showApproveModal.value = true
}

async function confirmApprove() {
  actionLoading.value = true
  try {
    await api.post(`/admin/users/${route.params.id}/approve`, { user_type: approveForm.user_type })
    toast.success('User approved successfully')
    showApproveModal.value = false
    fetchUser()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to approve')
  } finally {
    actionLoading.value = false
  }
}

async function rejectUser() {
  actionLoading.value = true
  try {
    await api.post(`/admin/users/${route.params.id}/reject`, { step: rejectForm.step, reason: rejectForm.reason })
    toast.success('User rejected')
    showRejectModal.value = false
    fetchUser()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to reject')
  } finally {
    actionLoading.value = false
  }
}

onMounted(fetchUser)
</script>
