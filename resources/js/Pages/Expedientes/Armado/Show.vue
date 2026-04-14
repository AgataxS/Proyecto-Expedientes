<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm, usePage, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import ExpedienteNav from '@/Components/Expedientes/ExpedienteNav.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'
import { fmtDate } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: Object,
  documentos: Array,
  armados: Array,
})

const page = usePage()
const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const bloqueado = computed(() => !!props.expediente?.bloqueado)

const form = useForm({
  documento_ids: [],
})

const docsConVigente = computed(() => (props.documentos ?? []).filter(d => !!d.version_vigente))
const seleccionados = computed(() => (form.documento_ids ?? []).length)

const soloVigentes = ref(true)
const docsVisibles = computed(() => (soloVigentes.value ? docsConVigente.value : (props.documentos ?? [])))

const generar = () => {
  if (bloqueado.value) return
  form.post(route('expedientes.armado.generar', props.expediente.id), { preserveScroll: true })
}

const descargar = (armadoId) => {
  window.location.href = route('expedientes.armado.download', [props.expediente.id, armadoId])
}

const confirmDeleteArmado = ref({ show: false, id: null })
const openDeleteArmado = (id) => {
  if (bloqueado.value) return
  confirmDeleteArmado.value = { show: true, id }
}
const closeDeleteArmado = () => { confirmDeleteArmado.value = { show: false, id: null } }
const eliminar = () => {
  router.delete(route('expedientes.armado.destroy', [props.expediente.id, confirmDeleteArmado.value.id]), {
    preserveScroll: true,
    onSuccess: closeDeleteArmado,
  })
}

const toggleDoc = (id) => {
  const s = new Set(form.documento_ids)
  if (s.has(id)) s.delete(id)
  else s.add(id)
  form.documento_ids = Array.from(s)
}

const selectAll = () => {
  form.documento_ids = docsConVigente.value.map(d => d.id)
}
const clearAll = () => { form.documento_ids = [] }
</script>

<template>
  <Head :title="`Armado - ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        :title="`Armado - ${expediente.codigo}`"
        :subtitle="`${expediente.solicitante}`"
      >
        <template #actions>
          <div class="flex items-center gap-2">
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

      <div class="card">
        <div class="card-body">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
              <div class="text-sm font-semibold text-slate-900">Preparación de armado</div>
              <div class="mt-1 text-sm text-slate-600">
                Vigentes: <span class="font-semibold text-slate-900">{{ docsConVigente.length }}</span>
                <span class="text-slate-400">·</span>
                Seleccionados: <span class="font-semibold text-slate-900">{{ seleccionados }}</span>
                <span class="text-slate-400">·</span>
                Armados generados: <span class="font-semibold text-slate-900">{{ armados?.length ?? 0 }}</span>
              </div>
              <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="pill">
                  <span class="h-2 w-2 rounded-full" :class="bloqueado ? 'bg-rose-600' : 'bg-emerald-600'" />
                  {{ bloqueado ? 'Expediente bloqueado' : 'Listo para generar' }}
                </span>
                <span class="pill">
                  <input type="checkbox" class="ui-checkbox" v-model="soloVigentes" :disabled="form.processing" />
                  Mostrar solo vigentes
                </span>
                <span class="pill text-slate-500">
                  Si no seleccionas nada, se toman todos los vigentes.
                </span>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <Button variant="secondary" @click="selectAll" :disabled="bloqueado || form.processing">
                Seleccionar todo
              </Button>
              <Button variant="secondary" @click="clearAll" :disabled="bloqueado || form.processing">
                Limpiar
              </Button>

              <button
                v-if="can('armados.generar_pdf')"
                class="btn-brand"
                :disabled="bloqueado || form.processing"
                @click="generar"
              >
                <Icon name="download" size="16" :stroke-width="2" />
                Generar PDF
              </button>
            </div>
          </div>

          <p v-if="page.props?.errors?.armado" class="mt-3 text-sm text-rose-600">
            {{ page.props.errors.armado }}
          </p>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Documentos para el armado</h3>
            <div class="text-sm text-slate-600">
              {{ soloVigentes ? 'Mostrando solo documentos con versión vigente' : 'Mostrando todos los documentos' }}
            </div>
          </div>
        </div>

        <div class="card-body">
          <div class="space-y-3">
            <div
              v-for="d in docsVisibles"
              :key="d.id"
              class="rounded-2xl border border-slate-200/70 bg-white p-4 hover:bg-slate-50/60 transition"
            >
              <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                  <input
                    type="checkbox"
                    class="ui-checkbox mt-1"
                    :disabled="bloqueado || !d.version_vigente"
                    :checked="form.documento_ids.includes(d.id)"
                    @change="toggleDoc(d.id)"
                  />

                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                      <div class="text-sm font-semibold text-slate-900">
                        {{ d?.tipo?.nombre ?? 'Documento' }}
                      </div>
                      <Badge v-if="d.requerido" variant="dark">requerido</Badge>
                      <Badge v-if="!d.version_vigente" variant="soft">sin vigente</Badge>
                    </div>

                    <div class="mt-1 text-xs text-slate-500">
                      Estado: <span class="font-medium text-slate-700">{{ d.estado }}</span>
                    </div>

                    <div v-if="d.version_vigente" class="mt-2 rounded-xl bg-slate-50 ring-1 ring-slate-200/70 px-3 py-2">
                      <div class="flex items-center justify-between gap-2">
                        <div class="text-sm font-semibold text-slate-900">v{{ d.version_vigente.version }}</div>
                        <div class="text-xs text-slate-500">vigente</div>
                      </div>
                      <div class="mt-1 text-xs text-slate-600 truncate">
                        {{ d.version_vigente.archivo_nombre }}
                      </div>
                    </div>

                    <div v-else class="mt-2 text-sm text-slate-400">
                      Este documento no tiene versión vigente, no puede incluirse.
                    </div>
                  </div>
                </div>

                <div class="text-right">
                  <span v-if="form.documento_ids.includes(d.id)" class="pill">
                    seleccionado
                  </span>
                </div>
              </div>
            </div>

            <div v-if="docsVisibles.length === 0" class="py-10 text-center">
              <div class="text-sm font-semibold text-slate-900">Sin documentos para mostrar</div>
              <div class="text-sm text-slate-600">
                {{ soloVigentes ? 'No hay documentos con versión vigente.' : 'No hay documentos asociados.' }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card overflow-hidden">
        <div class="card-header">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Armados generados</h3>
            <div class="text-sm text-slate-600">Total: {{ armados?.length ?? 0 }}</div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="table-ui min-w-full">
            <thead>
              <tr>
                <th>Archivo</th>
                <th style="width: 160px;">Estado</th>
                <th style="width: 190px;">Fecha</th>
                <th class="text-right" style="width: 220px;">Acciones</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="a in (armados ?? [])" :key="a.id">
                <td>
                  <div class="flex items-center gap-2">
                    <div class="h-8 w-8 rounded-lg bg-rose-100 grid place-items-center shrink-0">
                      <Icon name="document" size="16" class="text-rose-600" />
                    </div>
                    <div class="min-w-0">
                      <div class="font-semibold text-slate-900 truncate">{{ a.archivo_nombre }}</div>
                      <div class="text-xs text-slate-500">PDF</div>
                    </div>
                  </div>
                </td>

                <td><Badge variant="soft">{{ a.estado }}</Badge></td>

                <td class="text-slate-700">{{ fmtDate(a.generado_en ?? a.created_at) }}</td>

                <td class="text-right">
                  <div class="inline-flex items-center gap-2 justify-end">
                    <Button v-if="can('armados.descargar_pdf')" variant="secondary" @click="descargar(a.id)">
                      Descargar
                    </Button>
                    <Button
                      v-if="can('armados.eliminar_pdf')"
                      variant="danger"
                      :disabled="bloqueado"
                      @click="openDeleteArmado(a.id)"
                    >
                      Eliminar
                    </Button>
                  </div>
                </td>
              </tr>

              <tr v-if="(armados ?? []).length === 0">
                <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">
                  Aún no se generaron armados.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <ConfirmModal
      :show="confirmDeleteArmado.show"
      title="Eliminar armado"
      message="¿Eliminar este paquete PDF? El archivo será eliminado permanentemente."
      confirmLabel="Eliminar"
      @confirm="eliminar"
      @cancel="closeDeleteArmado"
    />
  </AuthenticatedLayout>
</template>
