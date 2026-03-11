<template>
  <header class="h-16 topbar-container border-b border-color flex items-center justify-between px-4 md:px-6 shrink-0 z-30">
    <!-- Left -->
    <div class="flex items-center gap-3">
      <!-- Mobile Menu Toggle -->
      <button
        @click="$emit('toggleMobile')"
        class="lg:hidden p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
      >
        <Bars3Icon class="w-5 h-5" />
      </button>

      <!-- Desktop Collapse Toggle -->
      <button
        @click="$emit('toggleSidebar')"
        class="hidden lg:flex p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
      >
        <Bars3Icon class="w-5 h-5" />
      </button>

      <!-- Page Title -->
      <h2 class="text-lg font-semibold text-slate-800 dark:text-white hidden sm:block">{{ pageTitle }}</h2>
    </div>

    <!-- Right -->
    <div class="flex items-center gap-2 md:gap-3">
      <!-- Search Removed -->

      <!-- Notification Bell -->
      <button class="relative p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
        <BellIcon class="w-5 h-5" />
        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white dark:ring-slate-800"></span>
      </button>

      <!-- Theme Toggle -->
      <ThemeToggle />

      <!-- User Dropdown -->
      <div class="relative" ref="dropdownRef">
        <button
          @click="showDropdown = !showDropdown"
          class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
        >
          <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold">
            {{ userInitials }}
          </div>
          <ChevronDownIcon class="w-4 h-4 text-slate-400 hidden sm:block" />
        </button>

        <transition
          enter-active-class="transition ease-out duration-100"
          enter-from-class="transform opacity-0 scale-95"
          enter-to-class="transform opacity-100 scale-100"
          leave-active-class="transition ease-in duration-75"
          leave-from-class="transform opacity-100 scale-100"
          leave-to-class="transform opacity-0 scale-95"
        >
          <div
            v-if="showDropdown"
            class="absolute right-0 mt-2 w-48 topbar-container rounded-xl shadow-lg border border-color py-1 z-50"
          >
            <div class="px-4 py-2 border-b border-color">
              <p class="text-sm font-medium theme-text-primary">{{ authStore.user?.name }}</p>
              <p class="text-xs theme-text-secondary">{{ authStore.user?.email }}</p>
            </div>
            <button
              @click="$emit('openProfile'); showDropdown = false"
              class="w-full text-left px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 flex items-center gap-2 transition-colors border-b border-transparent"
            >
              <UserIcon class="w-4 h-4" />
              Profile Settings
            </button>
            <button
              @click="authStore.logout(); showDropdown = false"
              class="w-full text-left px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-slate-50 dark:hover:bg-slate-700 flex items-center gap-2 transition-colors"
            >
              <ArrowRightOnRectangleIcon class="w-4 h-4" />
              Logout
            </button>
          </div>
        </transition>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import ThemeToggle from './ThemeToggle.vue'
import {
  Bars3Icon,
  BellIcon,
  ChevronDownIcon,
  ArrowRightOnRectangleIcon,
  UserIcon
} from '@heroicons/vue/24/outline'

defineEmits(['toggleSidebar', 'toggleMobile', 'openProfile'])

const authStore = useAuthStore()
const route = useRoute()
const showDropdown = ref(false)
const dropdownRef = ref(null)

const pageTitle = computed(() => {
  const titles = {
    Dashboard: 'Dashboard',
    UserList: 'User Verification',
    UserDetail: 'User Details',
    ProductList: 'Products',
    ProductImport: 'Import Products',
    ProductDetail: 'Product Details',
    WorkflowMonitor: 'Workflow Monitor',
    RateSettings: 'Rate Settings',
    SystemSettings: 'System Settings'
  }
  return titles[route.name] || 'Admin Panel'
})

const userInitials = computed(() => {
  const name = authStore.user?.name || 'A'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
})

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    showDropdown.value = false
  }
}

onMounted(() => document.addEventListener('click', handleClickOutside))
onBeforeUnmount(() => document.removeEventListener('click', handleClickOutside))
</script>

<style scoped>
.topbar-container {
  background-color: var(--card-light);
}
.dark .topbar-container {
  background-color: var(--card-dark);
}

.border-color { border-color: var(--border-light); }
.dark .border-color { border-color: var(--border-dark); }

.theme-text-primary { color: var(--text-primary-light); }
.dark .theme-text-primary { color: var(--text-primary-dark); }

.theme-text-secondary { color: var(--text-secondary-light); }
.dark .theme-text-secondary { color: var(--text-secondary-dark); }
</style>
