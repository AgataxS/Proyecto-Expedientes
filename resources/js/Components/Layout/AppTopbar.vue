<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import Icon from '@/Components/UI/Icon.vue'
import { routeSafe, currentRoute } from '@/composables/useRouteHelpers'
import { useSidebarState } from '@/composables/useSidebarState'

const LOGO_SRC = '/brand/logo.png'

const page = usePage()
const user = computed(() => page.props?.auth?.user ?? null)
const initial = computed(() => (user.value?.name ?? 'U').slice(0, 1).toUpperCase())

const { darkMode, toggleDarkMode, toggleMobileSidebar } = useSidebarState()

const sectionTitle = computed(() => {
  if (currentRoute('control.*')) return 'Control'
  if (currentRoute('reportes.*')) return 'Reportes'
  if (currentRoute('auditoria.*')) return 'Registro de actividad'
  if (currentRoute('profile.*')) return 'Perfil'
  if (currentRoute('admin.*')) return 'Administración'
  if (currentRoute('expedientes.*')) return 'Expedientes'
  return 'Panel'
})
</script>

<template>
  <header
    class="sticky top-0 z-20 backdrop-blur"
    style="border-bottom: 1px solid rgb(var(--border) / 0.7); background-color: rgb(var(--surface-card) / 0.9);"
  >
    <div class="h-16 px-4 sm:px-6 lg:px-8">
      <div class="mx-auto max-w-7xl h-full flex items-center justify-between">
        <div class="flex items-center gap-3">
          <button
            type="button"
            class="sm:hidden p-2 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800"
            @click="toggleMobileSidebar"
          >
            <Icon name="menu" size="24" />
          </button>

          <img :src="LOGO_SRC" alt="Logo" class="h-7 w-auto object-contain hidden sm:block" />
          <div class="leading-tight">
            <div class="text-sm font-semibold" style="color: rgb(var(--text-primary))">{{ sectionTitle }}</div>
            <div class="text-xs" style="color: rgb(var(--text-muted))">VLPHARMA Consultora</div>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button
            type="button"
            class="p-2 rounded-xl transition-colors text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700"
            :title="darkMode ? 'Modo claro' : 'Modo oscuro'"
            @click="toggleDarkMode"
          >
            <Icon :name="darkMode ? 'sun' : 'moon'" />
          </button>

          <Dropdown align="right" width="48">
            <template #trigger>
              <button
                type="button"
                class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium transition text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700"
              >
                <span class="hidden sm:inline">{{ user?.name ?? '' }}</span>
                <span
                  class="h-9 w-9 rounded-full text-white grid place-items-center text-sm font-semibold"
                  style="background: rgb(var(--brand))"
                >
                  {{ initial }}
                </span>
              </button>
            </template>

            <template #content>
              <DropdownLink :href="routeSafe('profile.edit')">Perfil</DropdownLink>
              <DropdownLink :href="routeSafe('logout')" method="post" as="button">Cerrar sesión</DropdownLink>
            </template>
          </Dropdown>
        </div>
      </div>
    </div>
  </header>
</template>
