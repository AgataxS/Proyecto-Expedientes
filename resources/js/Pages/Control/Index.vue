<script setup>
import { onBeforeUnmount, ref, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import SearchInput from '@/Components/UI/SearchInput.vue'
import Pagination from '@/Components/Pagination.vue'
import { estadoBadgeClass, fmtDate } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expedientes: Object,
  filters: Object,
})

const q = ref(props.filters?.q ?? '')

let t = null
watch(q, (val) => {
  clearTimeout(t)
  t = setTimeout(() => {
    router.get(route('control.index'), { q: val || undefined }, { preserveState: true, replace: true, preserveScroll: true })
  }, 350)
})

onBeforeUnmount(() => clearTimeout(t))
</script>

<template>
  <Head title="Control de expedientes" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Administración"
        title="Control de expedientes"
        subtitle="Seguimiento, trazabilidad y auditoría por expediente."
      />
    </template>

    <div class="space-y-4">
      <!-- Buscador -->
      <div class="card">
        <div class="card-body">
          <SearchInput v-model="q" placeholder="Buscar por código, solicitante, estado..." />
        </div>
      </div>

      <!-- Tabla -->
      <div class="card overflow-hidden">
        <div class="overflow-x-auto">
          <table class="table-ui table-zebra min-w-full">
            <thead>
              <tr>
                <th>Código</th>
                <th>Solicitante</th>
                <th>Estado</th>
                <th>Validación</th>
                <th>Responsable</th>
                <th>Última actividad</th>
                <th class="text-right">Acción</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="exp in (expedientes?.data ?? [])" :key="exp.id" class="align-top">
                <td>
                  <div class="font-semibold text-slate-900">{{ exp.codigo }}</div>
                  <div class="text-xs text-slate-500">{{ exp.tipo?.nombre ?? '—' }}</div>
                </td>

                <td>
                  <div class="text-sm text-slate-900">{{ exp.solicitante }}</div>
                  <div v-if="exp.entidad" class="text-xs text-slate-500">{{ exp.entidad }}</div>
                </td>

                <td>
                  <span
                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                    :class="estadoBadgeClass(exp.estado?.color)"
                  >
                    {{ exp.estado?.nombre ?? '—' }}
                  </span>
                </td>

                <td>
                  <Badge
                    :variant="exp.validacion_estado === 'APROBADO' ? 'success' : exp.validacion_estado === 'RECHAZADO' ? 'danger' : 'soft'"
                  >
                    {{ exp.validacion_estado ?? 'PENDIENTE' }}
                  </Badge>
                  <Badge v-if="exp.bloqueado" variant="dark" class="ml-1">BLOQUEADO</Badge>
                </td>

                <td class="text-sm text-slate-700">
                  {{ exp.responsable?.name ?? 'Sin asignar' }}
                </td>

                <td class="text-xs text-slate-500">
                  {{ fmtDate(exp.ultima_actividad_at) }}
                </td>

                <td class="text-right">
                  <Link
                    :href="route('control.show', exp.id)"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold
                           bg-slate-900 text-white hover:bg-black transition shadow-sm"
                  >
                    <Icon name="eye" size="14" :stroke-width="2" />
                    Ver control
                  </Link>
                </td>
              </tr>

              <tr v-if="(expedientes?.data ?? []).length === 0">
                <td colspan="7" class="px-5 py-16 text-center">
                  <div class="mx-auto max-w-sm">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                      <Icon name="document" size="28" />
                    </div>
                    <div class="text-sm font-semibold text-slate-900">Sin expedientes</div>
                    <p class="mt-1 text-sm text-slate-500">No se encontraron expedientes.</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-3">
          <Pagination :links="expedientes.links ?? []" :meta="{ from: expedientes?.from, to: expedientes?.to, total: expedientes?.total, last_page: expedientes?.last_page }" />
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
