<script setup>
import { onMounted } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'

const logoSrc = '/brand/logo.png'
const year = new Date().getFullYear()

onMounted(() => {
  try {
    const dark = JSON.parse(localStorage.getItem('ui.darkMode') ?? 'false')
    if (dark) document.documentElement.classList.add('dark')
    else document.documentElement.classList.remove('dark')
  } catch {}
})
</script>

<template>
    <div class="min-h-screen" style="background: linear-gradient(135deg, rgb(var(--surface)) 0%, rgb(var(--surface-raised)) 50%, rgb(var(--brand) / 0.06) 100%)">
        <div class="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-4 py-10">
            <div class="w-full max-w-md">
                <div class="rounded-2xl shadow-lg overflow-hidden" style="background-color: rgb(var(--surface-card)); border: 1px solid rgb(var(--border) / 0.7);">
                    <!-- Brand accent strip -->
                    <div
                        class="h-1.5"
                        style="background: linear-gradient(90deg, rgb(var(--brand)) 0%, rgb(var(--accent)) 50%, rgb(var(--brand)) 100%)"
                    />

                    <!-- Header -->
                    <div class="px-7 pt-7 pb-5" style="border-bottom: 1px solid rgb(var(--border) / 0.5); background: linear-gradient(135deg, rgb(var(--brand) / 0.04) 0%, transparent 60%)">
                        <div class="flex items-center gap-3">
                            <div
                                class="grid h-12 w-12 place-items-center rounded-xl shadow-sm"
                                style="background: rgb(var(--brand) / 0.1); border: 1px solid rgb(var(--brand) / 0.15)"
                            >
                                <ApplicationLogo
                                    :src="logoSrc"
                                    class="h-8 w-8 object-contain"
                                    style="color: rgb(var(--brand))"
                                />
                            </div>

                            <div class="leading-tight">
                                <div class="text-lg font-bold" style="color: rgb(var(--text-primary))">
                                    VLPHARMA
                                </div>
                                <div class="text-xs font-medium" style="color: rgb(var(--brand))">
                                    Sistema de Expedientes Regulatorios
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div class="px-7 py-6">
                        <slot />
                    </div>
                </div>

                <p class="mt-6 text-center text-xs" style="color: rgb(var(--text-muted))">
                    &copy; {{ year }} &middot; VLPHARMA Consultora
                </p>
            </div>
        </div>
    </div>
</template>
