<template>
  <div class="flex h-screen overflow-hidden">
    <!-- Mobile Overlay -->
    <transition name="fade">
      <div
        v-if="mobileOpen"
        class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden"
        @click="mobileOpen = false"
      ></div>
    </transition>

    <!-- Sidebar -->
    <Sidebar
      :collapsed="sidebarCollapsed"
      :mobileOpen="mobileOpen"
      @toggleCollapse="sidebarCollapsed = !sidebarCollapsed"
      @closeMobile="mobileOpen = false"
    />

    <!-- Main Content -->
    <div class="flex flex-col flex-1 overflow-hidden transition-all duration-300">
      <TopBar
        @toggleSidebar="sidebarCollapsed = !sidebarCollapsed"
        @toggleMobile="mobileOpen = !mobileOpen"
        @openProfile="isProfileModalOpen = true"
      />
      <main class="flex-1 overflow-y-auto p-4 md:p-6">
        <router-view v-slot="{ Component }">
          <transition name="fade" mode="out-in">
            <component :is="Component" />
          </transition>
        </router-view>
      </main>
    </div>

    <!-- Modals -->
    <ProfileSettingsModal
      :isOpen="isProfileModalOpen"
      @close="isProfileModalOpen = false"
    />
  </div>
</template>

<script setup>
import { ref } from 'vue'
import Sidebar from '@/components/Sidebar.vue'
import TopBar from '@/components/TopBar.vue'
import ProfileSettingsModal from '@/components/ProfileSettingsModal.vue'

const sidebarCollapsed = ref(false)
const mobileOpen = ref(false)
const isProfileModalOpen = ref(false)
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
