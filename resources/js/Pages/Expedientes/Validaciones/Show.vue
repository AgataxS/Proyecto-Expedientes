<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import ExpedienteNav from '@/Components/Expedientes/ExpedienteNav.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'
import { fmtDate, validacionBadge } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: Object,
  historial: Array,
})

const page = usePage()
const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const aprobarForm = useForm({ comentario: '' })
const rechazarForm = useForm({ comentario: '' })
const revertirForm = useForm({ motivo: '' })

const bloqueado = computed(() => !!props.expediente?.bloqueado)
const estadoBadge = computed(() => validacionBadge(props.expediente?.validacion_estado))

const confirmAprobar = ref(false)
const confirmRechazar = ref(false)
const confirmRevertir = ref(false)

const aprobar = () => {
  aprobarForm.post(route('expedientes.validaciones.aprobar', props.expediente.id), {
    preserveScroll: true,
    onSuccess: () => { confirmAprobar.value = false },
  })
}
const rechazar = () => {
  rechazarForm.post(route('expedientes.validaciones.rechazar', props.expediente.id), {
    preserveScroll: true,
    onSuccess: () => { confirmRechazar.value = false },
  })
}
const revertir = () => {
  revertirForm.post(route('expedientes.validaciones.revertir', props.expediente.id), {
    preserveScroll: true,
    onSuccess: () => { confirmRevertir.value = false },
  })
}
</script>

<template>
  <Head :title="`Validación - ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        :title="`Validación - ${expediente.codigo}`"
        :subtitle="`${expediente.solicitante}`"
      >
        <template #actions>
          <Link :href="route('expedientes.show', expediente.id)">
            <Button variant="secondary">Volver</Button>
          </Link>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-4">
      <ExpedienteNav :expediente="expediente" />

      <div class="card">
        <div class="card-body flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Estado de validación</h3>
            <div class="mt-2 flex flex-wrap items-center gap-2">
              <Badge :variant="estadoBadge.variant">{{ estadoBadge.text }}</Badge>
              <Badge v-if="bloqueado" variant="dark">BLOQUEADO</Badge>
              <span v-else class="text-sm text-slate-500">Sin bloqueo</span>
            </div>
            <p class="mt-2 text-sm text-slate-600">
              Al aprobar o rechazar, el expediente queda bloqueado para evitar modificaciones en documentos/versiones.
            </p>
          </div>

          <div v-if="bloqueado && can('validaciones.revertir')" class="w-full sm:w-[420px]">
            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200/70">
              <div class="text-sm font-semibold text-slate-900">Revertir validación</div>
              <p class="text-sm text-slate-600 mt-1">Desbloquea el expediente y vuelve a PENDIENTE.</p>

              <div class="mt-3">
                <TextareaInput v-model="revertirForm.motivo" label="Motivo" :error="revertirForm.errors.motivo" />
              </div>

              <div class="mt-3">
                <button class="btn-amber" :disabled="revertirForm.processing" @click="confirmRevertir = true">
                  <Icon name="refresh" size="16" :stroke-width="2" />
                  Revertir
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="!bloqueado" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="card" style="border-top: 3px solid #10b981">
          <div class="card-body">
            <div class="flex items-center gap-2">
              <div class="h-8 w-8 rounded-lg bg-emerald-100 grid place-items-center">
                <Icon name="check" size="16" class="text-emerald-600" :stroke-width="2" />
              </div>
              <h3 class="text-sm font-semibold text-slate-900">Aprobar</h3>
            </div>
            <p class="text-sm text-slate-600 mt-1">Aprueba el expediente y bloquea cambios.</p>

            <div class="mt-3">
              <TextareaInput
                v-model="aprobarForm.comentario"
                label="Comentario (opcional)"
                :error="aprobarForm.errors.comentario"
              />
            </div>

            <div class="mt-3">
              <button v-if="can('validaciones.aprobar')" class="btn-emerald w-full justify-center" :disabled="aprobarForm.processing" @click="confirmAprobar = true">
                <Icon name="check" size="16" :stroke-width="2" />
                Aprobar expediente
              </button>
            </div>
          </div>
        </div>

        <div class="card" style="border-top: 3px solid #f43f5e">
          <div class="card-body">
            <div class="flex items-center gap-2">
              <div class="h-8 w-8 rounded-lg bg-rose-100 grid place-items-center">
                <Icon name="x" size="16" class="text-rose-600" :stroke-width="2" />
              </div>
              <h3 class="text-sm font-semibold text-slate-900">Rechazar</h3>
            </div>
            <p class="text-sm text-slate-600 mt-1">Rechaza el expediente y bloquea cambios. Requiere comentario.</p>

            <div class="mt-3">
              <TextareaInput
                v-model="rechazarForm.comentario"
                label="Motivo / Comentario"
                :error="rechazarForm.errors.comentario"
              />
            </div>

            <div class="mt-3">
              <button v-if="can('validaciones.rechazar')" class="btn-rose w-full justify-center" :disabled="rechazarForm.processing" @click="confirmRechazar = true">
                <Icon name="x" size="16" :stroke-width="2" />
                Rechazar expediente
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="card overflow-hidden">
        <div class="card-header">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Historial de validaciones</h3>
            <div class="text-sm text-slate-600">Total: {{ historial?.length ?? 0 }}</div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="table-ui min-w-full">
            <thead>
              <tr>
                <th style="width: 140px;">Decisión</th>
                <th>Validador</th>
                <th>Comentario</th>
                <th style="width: 220px;">Revertida</th>
                <th style="width: 180px;">Fecha</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="h in (historial ?? [])" :key="h.id">
                <td>
                  <Badge :variant="h.decision === 'APROBADO' ? 'success' : 'danger'">{{ h.decision }}</Badge>
                </td>
                <td class="text-slate-700">{{ h.validador?.name ?? '—' }}</td>
                <td class="text-slate-700">{{ h.comentario ?? '—' }}</td>
                <td class="text-slate-700">
                  <span v-if="h.revertida" class="font-medium text-amber-700">
                    Sí — {{ h.revertida_motivo ?? '—' }}
                  </span>
                  <span v-else class="text-slate-400">No</span>
                </td>
                <td class="text-slate-700">{{ fmtDate(h.created_at) }}</td>
              </tr>

              <tr v-if="(historial ?? []).length === 0">
                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                  Aún no hay validaciones registradas.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <ConfirmModal
      :show="confirmAprobar"
      title="Aprobar expediente"
      message="Al aprobar, el expediente quedará bloqueado y no se podrán realizar más cambios. ¿Desea continuar?"
      confirmLabel="Aprobar"
      variant="primary"
      :processing="aprobarForm.processing"
      @confirm="aprobar"
      @cancel="confirmAprobar = false"
    />

    <ConfirmModal
      :show="confirmRechazar"
      title="Rechazar expediente"
      message="Al rechazar, el expediente quedará bloqueado. Esta acción se registrará en el historial. ¿Desea continuar?"
      confirmLabel="Rechazar"
      variant="danger"
      :processing="rechazarForm.processing"
      @confirm="rechazar"
      @cancel="confirmRechazar = false"
    />

    <ConfirmModal
      :show="confirmRevertir"
      title="Revertir validación"
      message="Se desbloqueará el expediente y se revertirá la última validación. ¿Desea continuar?"
      confirmLabel="Revertir"
      variant="warning"
      :processing="revertirForm.processing"
      @confirm="revertir"
      @cancel="confirmRevertir = false"
    />
  </AuthenticatedLayout>
</template>
