<script setup>
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import ExpedienteNav from '@/Components/Expedientes/ExpedienteNav.vue'
import Icon from '@/Components/UI/Icon.vue'
import {
  actionColor, estadoBadgeClass, estadoDotColor,
  fmtDate, getActionLabel, initials, timeAgo,
} from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: Object,
  historial: Array,
  actividad: Object,
})

const total = computed(() => props.historial?.length ?? 0)
const actividadItems = computed(() => props.actividad?.data ?? [])
const actividadTotal = computed(() => props.actividad?.total ?? 0)
</script>

<template>
  <Head :title="`Historial - ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        :title="`Historial de estados`"
        :subtitle="expediente.codigo + ' · ' + expediente.solicitante"
        :backHref="route('expedientes.show', expediente.id)"
        backLabel="Volver al expediente"
      />
    </template>

    <div class="space-y-4">
      <ExpedienteNav :expediente="expediente" />

      <div class="card">
        <div class="card-header">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="section-title">Linea de tiempo</h3>
              <p class="section-subtitle">Cronologia de cambios de estado del expediente</p>
            </div>
            <div class="flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-1.5 ring-1 ring-slate-200">
              <Icon name="clock" size="16" class="text-slate-400" />
              <span class="text-xs text-slate-600">Total: <span class="font-semibold text-slate-900">{{ total }}</span></span>
            </div>
          </div>
        </div>

        <div class="card-body">
          <div v-if="total === 0" class="py-10 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
              <Icon name="clock" size="28" class="text-slate-400" />
            </div>
            <div class="text-sm font-semibold text-slate-900">Sin registros</div>
            <p class="mt-1 text-sm text-slate-500">Aun no hay cambios de estado registrados para este expediente.</p>
          </div>

          <div v-else class="relative max-w-2xl mx-auto">
            <div class="absolute left-[19px] top-3 bottom-3 w-0.5" style="background: linear-gradient(180deg, rgb(var(--brand)) 0%, rgb(var(--brand) / 0.3) 30%, rgb(var(--border)) 100%)" />

            <ol class="space-y-0">
              <li v-for="(h, idx) in historial" :key="h.id" class="relative flex gap-5 pb-6 last:pb-0">
                <!-- Dot con anillo -->
                <div class="relative z-10 flex h-[38px] w-[38px] shrink-0 items-center justify-center">
                  <span
                    :class="[
                      estadoDotColor(h.estado?.color),
                      idx === 0 ? 'timeline-dot-pulse' : 'timeline-dot'
                    ]"
                  />
                </div>

                <!-- Content card -->
                <div
                  class="flex-1 rounded-xl border border-slate-200/70 bg-white p-4 shadow-sm transition-all duration-200 hover:shadow-md"
                  :class="idx === 0 ? 'ring-1' : ''"
                  :style="idx === 0 ? '--tw-ring-color: rgb(var(--brand) / 0.2)' : ''"
                >
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                      <Icon name="tag" size="16" class="shrink-0 text-slate-400" />
                      <span
                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                        :class="estadoBadgeClass(h.estado?.color)"
                      >
                        {{ h.estado?.nombre ?? '---' }}
                      </span>
                      <span v-if="idx === 0" class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold text-white" style="background: rgb(var(--brand))">
                        Actual
                      </span>
                    </div>
                    <div class="text-right">
                      <div class="text-xs text-slate-500">{{ fmtDate(h.created_at) }}</div>
                      <div v-if="timeAgo(h.created_at) !== '—'" class="text-[11px] text-slate-400">{{ timeAgo(h.created_at) }}</div>
                    </div>
                  </div>

                  <div class="mt-3 flex items-center gap-2">
                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-semibold text-white" style="background: rgb(var(--brand))">
                      {{ initials(h.user?.name) }}
                    </span>
                    <div class="min-w-0">
                      <div class="text-sm font-medium text-slate-900 truncate">{{ h.user?.name ?? '—' }}</div>
                      <div v-if="h.user?.email" class="text-xs text-slate-500 truncate">{{ h.user.email }}</div>
                    </div>
                  </div>

                  <div v-if="h.comentario" class="mt-3 rounded-lg bg-slate-50 px-3 py-2 ring-1 ring-slate-200/70">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-1">Comentario</div>
                    <p class="text-sm text-slate-700 whitespace-pre-wrap">{{ h.comentario }}</p>
                  </div>
                </div>
              </li>
            </ol>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="section-title">Registro de actividad</h3>
              <p class="section-subtitle">Todas las acciones realizadas sobre este expediente</p>
            </div>
            <div class="flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-1.5 ring-1 ring-slate-200">
              <Icon name="sliders" size="16" class="text-slate-400" />
              <span class="text-xs text-slate-600">Total: <span class="font-semibold text-slate-900">{{ actividadTotal }}</span></span>
            </div>
          </div>
        </div>

        <div class="card-body">
          <div v-if="actividadItems.length === 0" class="py-10 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
              <Icon name="sliders" size="28" class="text-slate-400" />
            </div>
            <div class="text-sm font-semibold text-slate-900">Sin actividad</div>
            <p class="mt-1 text-sm text-slate-500">Aun no hay acciones registradas para este expediente.</p>
          </div>

          <div v-else class="relative max-w-2xl mx-auto">
            <div class="absolute left-[19px] top-3 bottom-3 w-0.5" style="background: linear-gradient(180deg, rgb(var(--brand)) 0%, rgb(var(--brand) / 0.3) 30%, rgb(var(--border)) 100%)" />

            <ol class="space-y-0">
              <li v-for="a in actividadItems" :key="a.id" class="relative flex gap-5 pb-6 last:pb-0">
                <div class="relative z-10 flex h-[38px] w-[38px] shrink-0 items-center justify-center">
                  <span
                    class="h-3.5 w-3.5 rounded-full ring-[3px] ring-white shadow-sm"
                    :class="actionColor(a.accion)"
                  />
                </div>

                <div class="flex-1 rounded-xl border border-slate-200/70 bg-white p-4 shadow-sm transition-colors hover:bg-slate-50/50">
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-800 ring-1 ring-inset ring-slate-200">
                      {{ getActionLabel(a.accion) }}
                    </span>
                    <div class="text-right">
                      <div class="text-xs text-slate-500">{{ fmtDate(a.created_at) }}</div>
                      <div v-if="timeAgo(a.created_at) !== '—'" class="text-[11px] text-slate-400">{{ timeAgo(a.created_at) }}</div>
                    </div>
                  </div>

                  <div class="mt-3 flex items-center gap-2">
                    <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-semibold text-white" style="background: rgb(var(--brand))">
                      {{ initials(a.actor?.name) }}
                    </span>
                    <div class="min-w-0">
                      <div class="text-sm font-medium text-slate-900 truncate">{{ a.actor?.name ?? 'Sistema' }}</div>
                      <div v-if="a.actor?.email" class="text-xs text-slate-500 truncate">{{ a.actor.email }}</div>
                    </div>
                  </div>

                  <div v-if="a.data && Object.keys(a.data).length > 0" class="mt-3 rounded-lg bg-slate-50 px-3 py-2 ring-1 ring-slate-200/70">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-1">Detalles</div>
                    <dl class="grid grid-cols-2 gap-x-4 gap-y-1">
                      <template v-for="(val, key) in a.data" :key="key">
                        <dt class="text-xs text-slate-500 truncate">{{ key }}</dt>
                        <dd class="text-xs text-slate-700 truncate">{{ typeof val === 'object' ? JSON.stringify(val) : val }}</dd>
                      </template>
                    </dl>
                  </div>
                </div>
              </li>
            </ol>

            <div v-if="actividad?.last_page > 1" class="mt-6 flex items-center justify-center gap-2">
              <Link
                v-if="actividad.prev_page_url"
                :href="actividad.prev_page_url"
                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                preserve-scroll
              >
                Anterior
              </Link>
              <span class="text-xs text-slate-500">Pagina {{ actividad.current_page }} de {{ actividad.last_page }}</span>
              <Link
                v-if="actividad.next_page_url"
                :href="actividad.next_page_url"
                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                preserve-scroll
              >
                Siguiente
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
