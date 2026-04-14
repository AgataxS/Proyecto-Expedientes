<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

import AppSidebar from '@/Components/Layout/AppSidebar.vue'
import AppTopbar from '@/Components/Layout/AppTopbar.vue'
import Alert from '@/Components/UI/Alert.vue'
import { useSidebarState } from '@/composables/useSidebarState'
import { currentRoute } from '@/composables/useRouteHelpers'

const page = usePage()

const flashSuccess = computed(() => page.props?.flash?.success ?? null)
const flashError = computed(() => page.props?.flash?.error ?? null)

const { sidebarCollapsed, closeMobileSidebar, openGroup } = useSidebarState()

const mainPaddingClass = computed(() => (sidebarCollapsed.value ? 'sm:pl-20' : 'sm:pl-72'))

const isAdminArea = computed(() =>
  currentRoute('admin.*') || currentRoute('auditoria.*') || currentRoute('control.*')
)
const isExpedienteContext = computed(() => currentRoute('expedientes.*'))

const openContextualGroups = () => {
  if (sidebarCollapsed.value) return
  if (isAdminArea.value) openGroup('admin')
  if (isExpedienteContext.value) openGroup('expediente')
}

onMounted(openContextualGroups)

watch(() => page.url, () => {
  closeMobileSidebar()
  openContextualGroups()
})

const navigating = ref(false)
let offStart = null
let offFinish = null

onMounted(() => {
  offStart = router.on('start', () => (navigating.value = true))
  offFinish = router.on('finish', () => (navigating.value = false))
})

onBeforeUnmount(() => {
  if (typeof offStart === 'function') offStart()
  if (typeof offFinish === 'function') offFinish()
})
</script>

<template>
  <div class="min-h-screen" style="background-color: rgb(var(--surface))">
    <div class="fixed left-0 top-0 z-[60] h-1 w-full">
      <div
        v-show="navigating"
        class="h-full w-full bg-gradient-to-r from-[rgb(var(--brand))] via-[rgb(var(--accent))] to-[rgb(var(--brand))] animate-pulse"
      />
    </div>

    <AppSidebar />

    <div :class="mainPaddingClass">
      <AppTopbar />

      <div class="px-4 sm:px-6 lg:px-8 pt-6">
        <div class="mx-auto max-w-7xl">
          <slot name="header" />
        </div>
      </div>

      <div class="px-4 sm:px-6 lg:px-8 mt-4">
        <div class="mx-auto max-w-7xl space-y-3">
          <Alert type="success" :message="flashSuccess" :autoDismiss="5000" />
          <Alert type="error" :message="flashError" />
        </div>
      </div>

      <main class="px-4 sm:px-6 lg:px-8 py-6 pb-10">
        <div class="mx-auto max-w-7xl">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>
