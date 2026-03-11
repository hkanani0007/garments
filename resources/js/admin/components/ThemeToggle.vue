<template>
  <button
    @click="themeStore.toggle()"
    class="p-2 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-yellow-400 hover:bg-slate-200 dark:hover:bg-slate-600 transition-all duration-300"
    :title="themeStore.isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
  >
    <transition name="spin" mode="out-in">
      <MoonIcon v-if="!themeStore.isDark" class="w-5 h-5" key="moon" />
      <SunIcon v-else class="w-5 h-5" key="sun" />
    </transition>
  </button>
</template>

<script setup>
import { useThemeStore } from '@/stores/theme'
import { SunIcon, MoonIcon } from '@heroicons/vue/24/outline'

const themeStore = useThemeStore()
</script>

<style scoped>
.spin-enter-active { animation: spin-in 0.3s ease-out; }
.spin-leave-active { animation: spin-out 0.2s ease-in; }
@keyframes spin-in { from { transform: rotate(-90deg); opacity: 0; } to { transform: rotate(0); opacity: 1; } }
@keyframes spin-out { from { transform: rotate(0); opacity: 1; } to { transform: rotate(90deg); opacity: 0; } }
</style>
