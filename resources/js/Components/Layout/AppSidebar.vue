<script setup>
import { computed } from 'vue'
import AppSidebarBrand from './AppSidebarBrand.vue'
import AppSidebarNav from './AppSidebarNav.vue'
import AppSidebarUserFooter from './AppSidebarUserFooter.vue'
import { useSidebarState } from '@/composables/useSidebarState'

const { sidebarCollapsed, mobileSidebarOpen, toggleCollapsed, closeMobileSidebar } = useSidebarState()

const widthClass = computed(() => (sidebarCollapsed.value ? 'w-20' : 'w-72'))
</script>

<template>
  <!-- Mobile overlay -->
  <div
    v-show="mobileSidebarOpen"
    class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm sm:hidden"
    @click="closeMobileSidebar"
  />

  <!-- Mobile sidebar -->
  <aside
    v-show="mobileSidebarOpen"
    class="fixed inset-y-0 left-0 z-50 w-72 sm:hidden flex flex-col"
    style="background-color: rgb(var(--surface-card)); border-right: 1px solid rgb(var(--border) / 0.7);"
  >
    <AppSidebarBrand action-icon="x" @action="closeMobileSidebar" @navigate="closeMobileSidebar" />
    <AppSidebarNav :collapsed="false" @navigate="closeMobileSidebar" />
    <AppSidebarUserFooter :collapsed="false" />
  </aside>

  <!-- Desktop sidebar -->
  <aside
    class="hidden sm:flex sm:fixed sm:inset-y-0 sm:z-30 sm:flex-col border-r transition-colors"
    :class="widthClass"
    style="background-color: rgb(var(--surface-card)); border-color: rgb(var(--border) / 0.7);"
  >
    <AppSidebarBrand
      :show-text="!sidebarCollapsed"
      :action-icon="sidebarCollapsed ? 'chevronRight' : 'chevronLeft'"
      @action="toggleCollapsed"
    />
    <AppSidebarNav :collapsed="sidebarCollapsed" />
    <AppSidebarUserFooter :collapsed="sidebarCollapsed" />
  </aside>
</template>
