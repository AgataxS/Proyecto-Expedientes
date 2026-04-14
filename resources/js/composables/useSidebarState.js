import { ref, watch } from 'vue'

const DARK_MODE_KEY = 'ui.darkMode'
const SIDEBAR_COLLAPSED_KEY = 'ui.sidebarCollapsed'
const SIDEBAR_GROUPS_KEY = 'ui.sidebarGroups'

const readJSON = (key, fallback) => {
  try { return JSON.parse(localStorage.getItem(key) ?? JSON.stringify(fallback)) }
  catch { return fallback }
}

const writeJSON = (key, value) => {
  try { localStorage.setItem(key, JSON.stringify(value)) } catch {}
}

const applyDarkClass = (enabled) => {
  const root = document.documentElement
  enabled ? root.classList.add('dark') : root.classList.remove('dark')
}

const darkMode = ref(false)
const sidebarCollapsed = ref(false)
const mobileSidebarOpen = ref(false)
const groups = ref({ admin: false, expediente: true })

let initialized = false

function initialize() {
  if (initialized || typeof window === 'undefined') return
  darkMode.value = readJSON(DARK_MODE_KEY, false) === true
  applyDarkClass(darkMode.value)
  sidebarCollapsed.value = readJSON(SIDEBAR_COLLAPSED_KEY, false) === true
  groups.value = { ...groups.value, ...readJSON(SIDEBAR_GROUPS_KEY, {}) }
  initialized = true
}

watch(darkMode, (v) => {
  writeJSON(DARK_MODE_KEY, v)
  applyDarkClass(v)
})

watch(sidebarCollapsed, (v) => {
  writeJSON(SIDEBAR_COLLAPSED_KEY, v)
  if (v) mobileSidebarOpen.value = false
})

watch(groups, (v) => writeJSON(SIDEBAR_GROUPS_KEY, v), { deep: true })

export function useSidebarState() {
  initialize()

  return {
    darkMode,
    sidebarCollapsed,
    mobileSidebarOpen,
    groups,
    toggleDarkMode: () => { darkMode.value = !darkMode.value },
    toggleCollapsed: () => { sidebarCollapsed.value = !sidebarCollapsed.value },
    toggleMobileSidebar: () => { mobileSidebarOpen.value = !mobileSidebarOpen.value },
    closeMobileSidebar: () => { mobileSidebarOpen.value = false },
    toggleGroup: (key) => { groups.value[key] = !groups.value[key] },
    openGroup: (key) => { groups.value[key] = true },
  }
}
