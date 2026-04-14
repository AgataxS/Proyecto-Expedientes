<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm, router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import SelectInput from '@/Components/Form/SelectInput.vue'
import ExpedienteNav from '@/Components/Expedientes/ExpedienteNav.vue'

const props = defineProps({
  expediente: Object,
  evaluacion: Object,
  evaluaciones: { type: Array, default: () => [] },
})

const page = usePage()
const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const bloqueado = computed(() => !!props.expediente?.bloqueado)

const fmtDate = (d) => {
  if (!d) return '—'
  return new Date(d).toLocaleDateString('es-BO', { day: '2-digit', month: 'short', year: 'numeric' })
}

const iniciarForm = useForm({})
const iniciarEvaluacion = () => {
  if (bloqueado.value) return
  iniciarForm.post(route('expedientes.evaluaciones.store', props.expediente.id), { preserveScroll: true })
}

const evalDocs = computed(() => props.evaluacion?.documentos ?? [])
const evalDocByExpDocId = computed(() => {
  const m = new Map()
  for (const d of evalDocs.value) m.set(d.expediente_documento_id, d)
  return m
})

const resultadoVariant = (res) => {
  if (res === 'APROBADO') return 'success'
  if (res === 'OBSERVADO') return 'warning'
  if (res === 'RECHAZADO') return 'danger'
  return 'soft'
}

const obsVariant = (estado) => {
  if (estado === 'PENDIENTE') return 'warning'
  if (estado === 'SUBSANADA') return 'info'
  if (estado === 'CERRADA') return 'success'
  return 'soft'
}

const modal = ref({ open: false, expDocId: null, expDocName: '' })
const obsForm = useForm({ criterio: '', descripcion: '' })

const abrirObs = (expDocId, docName) => {
  if (bloqueado.value) return
  modal.value = { open: true, expDocId, expDocName: docName || 'Documento' }
  obsForm.reset()
}
const cerrarObsModal = () => (modal.value = { open: false, expDocId: null, expDocName: '' })

const guardarObs = () => {
  if (bloqueado.value) return
  obsForm.post(
    route('expedientes.observaciones.store', [props.expediente.id, props.evaluacion.id, modal.value.expDocId]),
    { preserveScroll: true, onSuccess: () => cerrarObsModal() }
  )
}

const subsanarDraft = ref({})

const subsanar = (obsId) => {
  if (bloqueado.value) return
  const respuesta = (subsanarDraft.value[obsId] ?? '').trim()
  if (!respuesta) return

  router.put(
    route('expedientes.observaciones.subsanar', [props.expediente.id, props.evaluacion.id, obsId]),
    { respuesta },
    { preserveScroll: true }
  )
}

const cerrarObservacion = (obsId) => {
  if (bloqueado.value) return
  router.put(
    route('expedientes.observaciones.cerrar', [props.expediente.id, props.evaluacion.id, obsId]),
    {},
    { preserveScroll: true }
  )
}

const cerrarForm = useForm({ comentario_general: '', forzar_resultado: '' })
const cerrarEvaluacion = () => {
  if (bloqueado.value) return
  cerrarForm.put(
    route('expedientes.evaluaciones.cerrar', [props.expediente.id, props.evaluacion.id]),
    { preserveScroll: true }
  )
}
</script>

<template>
  <Head :title="`Evaluación - ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        :title="`Evaluación - ${expediente.codigo}`"
        :subtitle="`${expediente.solicitante}`"
      >
        <template #actions>
          <div class="flex items-center gap-2">
            <a
              v-if="evaluacion"
              :href="route('expedientes.evaluaciones.exportar', [expediente.id, evaluacion.id])"
              target="_blank"
            >
              <Button variant="secondary">Exportar PDF</Button>
            </a>
            <Link :href="route('expedientes.documentos.index', expediente.id)">
              <Button variant="secondary">Documentos</Button>
            </Link>
            <Link :href="route('expedientes.show', expediente.id)">
              <Button variant="secondary">Volver</Button>
            </Link>
          </div>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-4">
      <ExpedienteNav :expediente="expediente" />

      <div v-if="bloqueado" class="card">
        <div class="card-body flex items-center justify-between gap-3">
          <div>
            <div class="text-sm font-semibold text-slate-900">Acciones bloqueadas</div>
            <div class="text-sm text-slate-600">No se puede iniciar/cerrar evaluación ni gestionar observaciones.</div>
          </div>
          <Badge variant="dark">BLOQUEADO</Badge>
        </div>
      </div>

      <div v-if="!evaluacion" class="card">
        <div class="card-body">
          <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h3 class="text-sm font-semibold text-slate-900">Aún no se inició la evaluación</h3>
              <p class="text-sm text-slate-600">Cuando la inicies podrás registrar observaciones por documento.</p>
            </div>

            <Button
              v-if="can('evaluaciones.crear')"
              variant="primary"
              :disabled="bloqueado || iniciarForm.processing"
              @click="iniciarEvaluacion"
            >
              Iniciar evaluación
            </Button>
          </div>

          <p v-if="page.props?.errors?.evaluacion" class="mt-3 text-sm text-rose-600">
            {{ page.props.errors.evaluacion }}
          </p>
        </div>
      </div>

      <div v-else class="grid grid-cols-1 gap-4">
        <div class="card">
          <div class="card-body">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div class="flex items-center gap-2">
                <Badge variant="soft">{{ evaluacion.estado }}</Badge>
                <Badge
                  v-if="evaluacion.resultado_global"
                  :variant="resultadoVariant(evaluacion.resultado_global)"
                >
                  {{ evaluacion.resultado_global }}
                </Badge>
              </div>

              <button
                v-if="evaluacion.estado === 'ABIERTA' && can('evaluaciones.cerrar')"
                class="btn-amber"
                :disabled="bloqueado || cerrarForm.processing"
                @click="cerrarEvaluacion"
              >
                <Icon name="lock" size="16" :stroke-width="2" />
                Cerrar evaluación
              </button>
            </div>

            <div v-if="evaluacion.estado === 'ABIERTA'" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
              <TextareaInput
                v-model="cerrarForm.comentario_general"
                label="Comentario general (opcional)"
                :disabled="bloqueado"
                :error="cerrarForm.errors.comentario_general"
              />

              <SelectInput
                v-model="cerrarForm.forzar_resultado"
                label="Forzar resultado (opcional)"
                :disabled="bloqueado"
                hint="Si no eliges nada, se calcula según observaciones pendientes."
                :error="cerrarForm.errors.forzar_resultado"
              >
                <option value="">Automático</option>
                <option value="APROBADO">APROBADO</option>
                <option value="OBSERVADO">OBSERVADO</option>
                <option value="RECHAZADO">RECHAZADO</option>
              </SelectInput>
            </div>
          </div>
        </div>

        <div class="card overflow-hidden">
          <div class="card-header">
            <div>
              <h3 class="text-sm font-semibold text-slate-900">Documentos</h3>
              <div class="text-sm text-slate-600">Total: {{ expediente.documentos?.length ?? 0 }}</div>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="table-ui min-w-full">
              <thead>
                <tr>
                  <th>Documento</th>
                  <th>Vigente</th>
                  <th style="width: 170px;">Resultado</th>
                  <th class="text-right" style="width: 220px;">Acciones</th>
                </tr>
              </thead>

              <tbody>
                <tr v-for="d in (expediente.documentos ?? [])" :key="d.id" class="align-top">
                  <td>
                    <div class="flex items-center gap-2">
                      <span
                        class="h-2 w-2 rounded-full shrink-0"
                        :class="{
                          'bg-emerald-500': evalDocByExpDocId.get(d.id)?.resultado === 'APROBADO',
                          'bg-amber-500': evalDocByExpDocId.get(d.id)?.resultado === 'OBSERVADO',
                          'bg-rose-500': evalDocByExpDocId.get(d.id)?.resultado === 'RECHAZADO',
                          'bg-slate-300': !evalDocByExpDocId.get(d.id)?.resultado,
                        }"
                      />
                      <div class="font-medium text-slate-900">{{ d?.tipo?.nombre ?? 'Documento' }}</div>
                    </div>
                  </td>

                  <td class="text-slate-700">
                    <div v-if="d.version_vigente">
                      <div class="font-medium text-slate-900">v{{ d.version_vigente.version }}</div>
                      <div class="text-xs text-slate-500 truncate max-w-xs">{{ d.version_vigente.archivo_nombre }}</div>
                    </div>
                    <div v-else class="text-slate-400">—</div>
                  </td>

                  <td>
                    <Badge :variant="resultadoVariant(evalDocByExpDocId.get(d.id)?.resultado ?? '')">
                      {{ evalDocByExpDocId.get(d.id)?.resultado ?? 'SIN EVALUAR' }}
                    </Badge>
                  </td>

                  <td class="text-right">
                    <Button
                      v-if="evaluacion.estado === 'ABIERTA' && can('observaciones.crear')"
                      variant="secondary"
                      :disabled="bloqueado"
                      @click="abrirObs(d.id, d?.tipo?.nombre)"
                    >
                      Agregar observación
                    </Button>
                  </td>
                </tr>

                <tr v-if="(expediente.documentos ?? []).length === 0">
                  <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">
                    Este expediente aún no tiene documentos.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h3 class="text-sm font-semibold text-slate-900">Observaciones</h3>
            <p class="text-sm text-slate-600 mt-1">Pendiente → Subsanada → Cerrada</p>

            <div v-if="evalDocs.length === 0" class="mt-3 text-sm text-slate-600">
              Aún no hay registros de evaluación.
            </div>

            <div v-else class="mt-4 space-y-4">
              <div v-for="ed in evalDocs" :key="ed.id" class="rounded-xl border border-slate-200/70 p-4">
                <div class="flex items-center justify-between gap-2">
                  <div class="font-medium text-slate-900">
                    {{ ed?.expediente_documento?.tipo?.nombre ?? 'Documento' }}
                  </div>
                  <Badge :variant="resultadoVariant(ed.resultado)">{{ ed.resultado }}</Badge>
                </div>

                <div v-if="(ed.observaciones ?? []).length === 0" class="mt-2 text-sm text-slate-600">
                  Sin observaciones.
                </div>

                <div v-else class="mt-3 space-y-2">
                  <div v-for="o in ed.observaciones" :key="o.id" class="rounded-xl bg-slate-50 p-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <div class="text-sm text-slate-900">
                        <span class="font-semibold">{{ o.criterio || 'Observación' }}:</span>
                        <span class="ml-1">{{ o.descripcion }}</span>
                      </div>
                      <Badge :variant="obsVariant(o.estado)">{{ o.estado }}</Badge>
                    </div>

                    <div
                      v-if="evaluacion.estado === 'ABIERTA' && can('subsanaciones.crear') && (o.estado === 'PENDIENTE' || o.estado === 'SUBSANADA')"
                      class="mt-3"
                    >
                      <TextInput
                        v-model="subsanarDraft[o.id]"
                        label="Respuesta"
                        :disabled="bloqueado"
                        placeholder="Qué se corrigió y dónde."
                        hint="Describe la corrección realizada para esta observación."
                      />
                      <div class="mt-2">
                        <button :disabled="bloqueado" class="btn-brand text-xs px-3 py-1.5" @click="subsanar(o.id)">
                          <Icon name="check" size="14" :stroke-width="2" />
                          Marcar subsanada
                        </button>
                      </div>
                    </div>

                    <div
                      v-if="evaluacion.estado === 'ABIERTA' && can('observaciones.cerrar') && o.estado === 'SUBSANADA'"
                      class="mt-3"
                    >
                      <div class="text-sm text-slate-700">
                        <span class="font-semibold">Respuesta:</span> {{ o.respuesta }}
                      </div>
                      <button class="btn-emerald mt-2 text-xs px-3 py-1.5" :disabled="bloqueado" @click="cerrarObservacion(o.id)">
                        <Icon name="check" size="14" :stroke-width="2" />
                        Cerrar observación
                      </button>
                    </div>

                    <div v-if="o.estado === 'CERRADA' && o.respuesta" class="mt-3 text-sm text-slate-700">
                      <span class="font-semibold">Respuesta:</span> {{ o.respuesta }}
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <div v-if="evaluaciones.length > 0" class="card overflow-hidden">
        <div class="card-header">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Historial de evaluaciones</h3>
            <div class="text-sm text-slate-600">{{ evaluaciones.length }} evaluacion(es) registrada(s)</div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="table-ui min-w-full">
            <thead>
              <tr>
                <th style="width: 50px;">#</th>
                <th>Fecha</th>
                <th>Evaluador</th>
                <th>Estado</th>
                <th>Resultado</th>
                <th>Cierre</th>
                <th class="text-right" style="width: 140px;">Acciones</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="(ev, idx) in evaluaciones" :key="ev.id">
                <td class="text-slate-500 text-center">{{ evaluaciones.length - idx }}</td>
                <td class="text-slate-700">{{ fmtDate(ev.created_at) }}</td>
                <td class="text-slate-700">{{ ev.evaluador?.name ?? '—' }}</td>
                <td>
                  <Badge :variant="ev.estado === 'ABIERTA' ? 'info' : 'soft'">{{ ev.estado }}</Badge>
                </td>
                <td>
                  <Badge v-if="ev.resultado_global" :variant="resultadoVariant(ev.resultado_global)">
                    {{ ev.resultado_global }}
                  </Badge>
                  <span v-else class="text-slate-400">—</span>
                </td>
                <td class="text-slate-500">{{ ev.cerrado_en ? fmtDate(ev.cerrado_en) : '—' }}</td>
                <td class="text-right">
                  <a
                    :href="route('expedientes.evaluaciones.exportar', [expediente.id, ev.id])"
                    target="_blank"
                    class="text-sm font-medium transition-colors hover:opacity-80"
                    style="color: rgb(var(--brand))"
                  >
                    Exportar PDF
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="modal.open" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/30" @click="cerrarObsModal"></div>

        <div class="relative w-full max-w-xl rounded-2xl bg-white p-5 shadow-lg ring-1 ring-slate-200">
          <div class="flex items-start justify-between gap-3">
            <div>
              <h3 class="text-sm font-semibold text-slate-900">Nueva observación</h3>
              <p class="text-xs text-slate-500">{{ modal.expDocName }}</p>
            </div>
            <button class="text-sm text-slate-600 underline" @click="cerrarObsModal">Cerrar</button>
          </div>

          <div class="mt-4 space-y-3">
            <TextInput
              v-model="obsForm.criterio"
              label="Criterio (opcional)"
              placeholder="Ej. Formato, firmas, requisito X..."
              :error="obsForm.errors.criterio"
              :disabled="bloqueado"
            />

            <TextareaInput
              v-model="obsForm.descripcion"
              label="Descripción"
              :error="obsForm.errors.descripcion"
              :disabled="bloqueado"
              placeholder="Describe claramente lo observado."
              :rows="4"
            />
          </div>

          <div class="mt-4 flex justify-end gap-2">
            <Button variant="secondary" @click="cerrarObsModal">Cancelar</Button>
            <Button variant="primary" :disabled="bloqueado || obsForm.processing" @click="guardarObs">Guardar</Button>
          </div>
        </div>
      </div>

    </div>
  </AuthenticatedLayout>
</template>
