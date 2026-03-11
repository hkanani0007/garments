<template>
  <aside
    :class="[
      'sidebar-container fixed lg:static inset-y-0 left-0 z-50 flex flex-col transition-all duration-300 ease-in-out border-r',
      collapsed ? 'w-[70px]' : 'w-[260px]',
      mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
    ]"
  >
    <!-- Logo Section -->
    <div class="flex items-center h-16 px-4 border-b border-color shrink-0">
      <div class="flex items-center gap-3 min-w-0">
        <div class="flex items-center justify-center shrink-0">
           <img :src="'/logo (3).png'" class="w-8 h-8 object-contain" alt="Logo" />
        </div>
        <transition name="fade">
          <span v-if="!collapsed" class="theme-text-primary font-semibold text-sm truncate" style="font-family: 'Playfair Display', serif; font-size: 16px;"></span>
        </transition>
      </div>
    </div>

    <!-- Collapse Toggle (Desktop) -->
    <button
      @click="$emit('toggleCollapse')"
      class="hidden lg:flex items-center justify-center w-6 h-6 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 theme-text-secondary hover:text-slate-900 dark:hover:text-white absolute -right-3 top-20 z-10 transition-colors border border-color"
    >
      <svg
        class="w-3 h-3 transition-transform duration-300"
        :class="{ 'rotate-180': collapsed }"
        fill="none" stroke="currentColor" viewBox="0 0 24 24"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </button>

    <!-- Close on Mobile -->
    <button
      @click="$emit('closeMobile')"
      class="lg:hidden absolute top-4 right-4 theme-text-secondary hover:text-slate-900 dark:hover:text-white"
    >
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 space-y-1">
      <router-link
        v-for="item in navItems"
        :key="item.path"
        :to="item.path"
        custom
        v-slot="{ href, navigate, isActive }"
      >
        <a
          :href="href"
          @click="navigate(); $emit('closeMobile')"
          :class="[
            'flex items-center gap-3 px-4 py-3 mx-2 rounded-xl transition-all duration-200 group relative nav-item',
            isActive
              ? 'active-nav-item text-white shadow-lg'
              : 'theme-text-secondary hover:bg-slate-100 dark:hover:bg-slate-800/50 hover-text-primary'
          ]"
        >
          <component :is="item.icon" class="w-5 h-5 shrink-0" />
          <transition name="fade">
            <span v-if="!collapsed" class="text-sm font-medium truncate">{{ item.label }}</span>
          </transition>
          <!-- Badge -->
          <transition name="fade">
            <span
              v-if="item.badge && item.badge.value > 0"
              :class="[
                'text-xs font-bold rounded-full px-1.5 py-0.5 shrink-0',
                collapsed ? 'absolute -top-1 -right-1 min-w-[18px] text-center' : 'ml-auto',
                isActive ? 'bg-white !text-[#C87B63]' : 'bg-[#C87B63] text-white'
              ]"
            >
              {{ item.badge.value }}
            </span>
          </transition>
          <!-- Tooltip (collapsed) -->
          <div
            v-if="collapsed"
            class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-800 text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 shadow-lg border border-slate-700"
          >
            {{ item.label }}
          </div>
        </a>
      </router-link>
    </nav>

    <!-- User Section -->
    <div class="border-t border-color p-4 shrink-0">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#E8B7A1] to-[#C87B63] flex items-center justify-center text-white text-sm font-bold shrink-0">
          {{ userInitials }}
        </div>
        <transition name="fade">
          <div v-if="!collapsed" class="min-w-0 flex-1">
            <p class="text-sm font-medium theme-text-primary truncate">{{ authStore.user?.name || 'Admin' }}</p>
            <p class="text-xs theme-text-secondary">Administrator</p>
          </div>
        </transition>
        <transition name="fade">
          <button
            v-if="!collapsed"
            @click="authStore.logout()"
            class="theme-text-secondary hover:text-red-500 transition-colors shrink-0"
            title="Logout"
          >
            <ArrowRightOnRectangleIcon class="w-5 h-5" />
          </button>
        </transition>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { ArrowRightOnRectangleIcon } from '@heroicons/vue/24/outline'
import {
  HomeIcon,
  UserGroupIcon,
  CubeIcon,
  ChartBarSquareIcon,
  BanknotesIcon,
  Cog6ToothIcon
} from '@heroicons/vue/24/outline'

const props = defineProps({
  collapsed: Boolean,
  mobileOpen: Boolean
})

defineEmits(['toggleCollapse', 'closeMobile'])

const authStore = useAuthStore()

const pendingCount = ref(0)

const navItems = [
  { label: 'Dashboard', path: '/admin/dashboard', icon: HomeIcon },
  { label: 'User Verification', path: '/admin/users', icon: UserGroupIcon, badge: pendingCount },
  { label: 'Products', path: '/admin/products', icon: CubeIcon },
  { label: 'Workflow Monitor', path: '/admin/workflow', icon: ChartBarSquareIcon },
  { label: 'Rate Settings', path: '/admin/rates', icon: BanknotesIcon },
  { label: 'System Settings', path: '/admin/settings', icon: Cog6ToothIcon }
]

const userInitials = computed(() => {
  const name = authStore.user?.name || 'A'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
})
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.sidebar-container {
  background-color: var(--sidebar-light);
}
.dark .sidebar-container {
  background-color: var(--sidebar-dark);
}

.theme-text-primary { color: var(--text-primary-light); }
.dark .theme-text-primary { color: var(--text-primary-dark); }

.theme-text-secondary { color: var(--text-secondary-light); }
.dark .theme-text-secondary { color: var(--text-secondary-dark); }

.hover-text-primary:hover { color: var(--text-primary-light); }
.dark .hover-text-primary:hover { color: var(--text-primary-dark); }

.active-nav-item {
  background: var(--primary-gradient);
  box-shadow: 0 4px 15px rgba(200, 123, 99, 0.3);
}

.border-color { border-color: var(--border-light); }
.dark .border-color { border-color: var(--border-dark); }
</style>
