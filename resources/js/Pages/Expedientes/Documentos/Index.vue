<script setup>
import { computed, ref } from 'vue'
import { Head, router, useForm, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'
import SelectInput from '@/Components/Form/SelectInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import ExpedienteNav from '@/Components/Expedientes/ExpedienteNav.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'
import { fmtBytes } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: Object,
  tipos: Array,
  documentos: Array,
})

const page = usePage()
const permissions = computed(() => page.props?.auth?.user?.permissions ?? [])
const can = (p) => permissions.value.includes(p)

const bloqueado = computed(() => !!props.expediente?.bloqueado)

const docName = (doc) => doc?.tipo?.nombre ?? 'Documento'

const showUploadForm = ref(false)
const form = useForm({
  documento_tipo_id: '',
  requerido: false,
  archivo: null,
  comentario: '',
})
const onFile = (e) => { form.archivo = e.target.files?.[0] ?? null }

const submit = () => {
  if (bloqueado.value) return
  form.post(route('expedientes.documentos.store', props.expediente.id), {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      form.reset('archivo', 'comentario', 'documento_tipo_id')
      showUploadForm.value = false
      const input = document.getElementById('doc_file')
      if (input) input.value = ''
    },
  })
}

const versionDocId = ref(null)
const versionDocName = ref('')
const versionForm = useForm({ archivo: null, comentario: '' })
const onVersionFile = (e) => { versionForm.archivo = e.target.files?.[0] ?? null }

const openVersion = (doc) => {
  if (bloqueado.value) return
  versionDocId.value = doc.id
  versionDocName.value = docName(doc)
  versionForm.reset('archivo', 'comentario')
}

const closeVersion = () => {
  versionDocId.value = null
  versionDocName.value = ''
  versionForm.reset()
}

const submitVersion = () => {
  if (!versionDocId.value || bloqueado.value) return
  versionForm.post(
    route('expedientes.documentos.versiones.store', [props.expediente.id, versionDocId.value]),
    {
      forceFormData: true,
      preserveScroll: true,
      onSuccess: () => closeVersion(),
    }
  )
}

const downloadVersion = (versionId) => {
  window.location.href = route('documentos.versiones.download', versionId)
}

const confirmDeleteVer = ref({ show: false, id: null })
const openDeleteVer = (id) => {
  if (bloqueado.value) return
  confirmDeleteVer.value = { show: true, id }
}
const closeDeleteVer = () => { confirmDeleteVer.value = { show: false, id: null } }
const deleteVersion = () => {
  router.delete(route('documentos.versiones.destroy', confirmDeleteVer.value.id), {
    preserveScroll: true,
    onSuccess: closeDeleteVer,
  })
}

const fileInputClass =
  'w-full rounded-xl border border-slate-200 bg-white py-2.5 px-3 text-sm text-slate-900 shadow-sm ' +
  'file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white ' +
  'hover:file:bg-black focus:border-slate-300 focus:ring-2 focus:ring-slate-900/10'

const totalDocs = computed(() => (props.documentos ?? []).length)
const conVigente = computed(() => (props.documentos ?? []).filter(d => !!d.version_vigente).length)
const requeridos = computed(() => (props.documentos ?? []).filter(d => !!d.requerido).length)

const q = ref('')
const normalize = (s) =>
  String(s ?? '').toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '')

const docsFiltrados = computed(() => {
  const list = props.documentos ?? []
  const term = normalize(q.value).trim()
  if (!term) return list
  return list.filter((d) => {
    const blob = [d.estado, d.requerido ? 'requerido' : '', d?.tipo?.nombre, d?.version_vigente?.archivo_nombre].join(' ')
    return normalize(blob).includes(term)
  })
})
</script>

<template>
  <Head :title="`Documentos - ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        :title="`Documentos - ${expediente.codigo}`"
        :subtitle="expediente.solicitante"
        :backHref="route('expedientes.show', expediente.id)"
        backLabel="Resumen"
      >
        <template #actions>
          <Button
            v-if="can('documentos.subir') && !bloqueado"
            variant="primary"
            @click="showUploadForm = !showUploadForm"
          >
            <Icon name="plus" size="16" :stroke-width="2" />
            Subir documento
          </Button>
        </template>
      </PageHeader>
    </template>

    <div class="space-y-5">
      <ExpedienteNav :expediente="expediente" />

      <div v-if="bloqueado" class="rounded-2xl bg-rose-50 ring-1 ring-rose-200 px-5 py-3.5">
        <div class="flex items-center gap-3">
          <Icon name="lock" size="20" class="text-rose-600 shrink-0" />
          <span class="text-sm font-semibold text-rose-800">Expediente bloqueado — no se permiten cambios en documentos.</span>
        </div>
      </div>

      <div class="grid grid-cols-3 gap-3">
        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm p-4 text-center">
          <div class="text-2xl font-bold text-slate-900">{{ totalDocs }}</div>
          <div class="text-xs text-slate-500 mt-1">Documentos</div>
        </div>
        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm p-4 text-center">
          <div class="text-2xl font-bold text-emerald-600">{{ conVigente }}</div>
          <div class="text-xs text-slate-500 mt-1">Con versión vigente</div>
        </div>
        <div class="rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm p-4 text-center">
          <div class="text-2xl font-bold text-amber-600">{{ requeridos }}</div>
          <div class="text-xs text-slate-500 mt-1">Requeridos</div>
        </div>
      </div>

      <div v-if="showUploadForm && can('documentos.subir')" class="card">
        <div class="card-header">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-sm font-bold text-slate-900">Subir nuevo documento</h3>
              <p class="text-xs text-slate-500 mt-0.5">Seleccione el tipo, adjunte el archivo y registre el documento.</p>
            </div>
            <button type="button" class="rounded-lg p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition" @click="showUploadForm = false">
              <Icon name="x" size="20" :stroke-width="2" />
            </button>
          </div>
        </div>
        <div class="card-body">
          <form @submit.prevent="submit" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <SelectInput v-model="form.documento_tipo_id" label="Tipo de documento" required :disabled="bloqueado" :error="form.errors.documento_tipo_id">
                <option value="" disabled>Seleccione...</option>
                <option v-for="t in tipos" :key="t.id" :value="String(t.id)">{{ t.nombre }}</option>
              </SelectInput>

              <div class="space-y-1.5">
                <label class="block text-sm font-medium text-slate-700">Archivo</label>
                <input id="doc_file" type="file" :disabled="bloqueado" @change="onFile" :class="fileInputClass" />
                <p v-if="form.errors.archivo" class="text-sm text-rose-600">{{ form.errors.archivo }}</p>
              </div>
            </div>

            <TextareaInput v-model="form.comentario" label="Comentario (opcional)" :disabled="bloqueado" :error="form.errors.comentario" />

            <div class="flex items-center justify-between">
              <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" v-model="form.requerido" class="ui-checkbox" :disabled="bloqueado" />
                Marcar como requerido
              </label>

              <div class="flex items-center gap-2">
                <Button variant="secondary" type="button" @click="showUploadForm = false">Cancelar</Button>
                <Button variant="primary" type="submit" :disabled="bloqueado || form.processing" :loading="form.processing">Subir documento</Button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div v-if="totalDocs > 0" class="flex items-center gap-3">
        <div class="relative flex-1 max-w-md">
          <Icon name="search" size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
          <input v-model="q" class="ui-input pl-9" placeholder="Buscar por tipo, archivo, estado..." />
        </div>
        <span class="text-xs text-slate-500">{{ docsFiltrados.length }} de {{ totalDocs }}</span>
      </div>

      <div class="space-y-3">
        <div
          v-for="d in docsFiltrados"
          :key="d.id"
          class="rounded-2xl bg-white ring-1 shadow-sm overflow-hidden transition-all duration-200 hover:shadow-md"
          :class="d.estado === 'RECIBIDO' ? 'ring-emerald-200/80' : 'ring-amber-200/80'"
        >
          <div class="px-5 py-4">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
              <div class="flex items-start gap-3 min-w-0">
                <div
                  class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                  :class="d.estado === 'RECIBIDO' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600'"
                >
                  <Icon name="document" size="20" />
                </div>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-bold text-slate-900">{{ docName(d) }}</span>
                    <Badge :variant="d.estado === 'RECIBIDO' ? 'success' : 'warning'">{{ d.estado }}</Badge>
                    <Badge v-if="d.requerido" variant="dark">Requerido</Badge>
                  </div>

                  <div v-if="d.version_vigente" class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1">
                      <Icon name="download" size="14" class="text-slate-400" />
                      <span class="font-semibold text-slate-700">v{{ d.version_vigente.version }}</span> vigente
                    </span>
                    <span class="truncate max-w-[200px]">{{ d.version_vigente.archivo_nombre }}</span>
                    <span v-if="d.version_vigente.tamano">{{ fmtBytes(d.version_vigente.tamano) }}</span>
                  </div>
                  <div v-else class="mt-1.5 text-xs text-slate-400">Sin versión cargada</div>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button
                  v-if="can('documentos.descargar') && d.version_vigente"
                  type="button"
                  class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold
                         text-slate-700 bg-slate-50 ring-1 ring-slate-200 hover:bg-slate-100 transition"
                  @click="downloadVersion(d.version_vigente.id)"
                >
                  <Icon name="download" size="14" :stroke-width="2" />
                  Descargar
                </button>

                <button
                  v-if="can('documentos.versionar') && !bloqueado"
                  type="button"
                  class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold
                         text-white bg-slate-900 hover:bg-black transition shadow-sm"
                  @click="openVersion(d)"
                >
                  <Icon name="plus" size="14" :stroke-width="2" />
                  Nueva versión
                </button>
              </div>
            </div>
          </div>

          <div v-if="versionDocId === d.id" class="border-t border-slate-200 bg-slate-50/80 px-5 py-4">
            <div class="flex items-center justify-between mb-3">
              <div>
                <div class="text-sm font-bold text-slate-900">Nueva versión para "{{ versionDocName }}"</div>
                <div class="text-xs text-slate-500">La versión anterior dejará de ser vigente.</div>
              </div>
              <button type="button" class="rounded-lg p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-200 transition" @click="closeVersion">
                <Icon name="x" size="16" :stroke-width="2" />
              </button>
            </div>

            <form @submit.prevent="submitVersion" class="space-y-3">
              <div class="space-y-1.5">
                <label class="block text-sm font-medium text-slate-700">Archivo</label>
                <input type="file" :disabled="bloqueado" @change="onVersionFile" :class="fileInputClass" />
                <p v-if="versionForm.errors.archivo" class="text-sm text-rose-600">{{ versionForm.errors.archivo }}</p>
              </div>

              <TextareaInput v-model="versionForm.comentario" label="Comentario (opcional)" :disabled="bloqueado" :error="versionForm.errors.comentario" />

              <div class="flex items-center gap-2 justify-end">
                <Button variant="secondary" type="button" @click="closeVersion">Cancelar</Button>
                <Button variant="primary" type="submit" :disabled="bloqueado || versionForm.processing" :loading="versionForm.processing">Subir versión</Button>
              </div>
            </form>
          </div>

          <details v-if="d.versiones?.length" class="border-t border-slate-100">
            <summary class="cursor-pointer px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors select-none flex items-center justify-between">
              <div class="flex items-center gap-2">
                <Icon name="clock" size="16" class="text-slate-400" />
                Historial de versiones ({{ d.versiones.length }})
              </div>
            </summary>

            <div class="divide-y divide-slate-100 bg-slate-50/50">
              <div v-for="v in d.versiones" :key="v.id" class="px-5 py-3 flex items-center gap-4">
                <div class="flex items-center gap-2 min-w-0 flex-1">
                  <span
                    class="inline-flex h-7 min-w-[28px] items-center justify-center rounded-lg text-[10px] font-bold"
                    :class="v.vigente ? 'bg-slate-900 text-white' : 'bg-slate-200 text-slate-600'"
                  >
                    v{{ v.version }}
                  </span>

                  <div class="min-w-0 flex-1">
                    <div class="text-sm text-slate-900 truncate">{{ v.archivo_nombre }}</div>
                    <div class="flex items-center gap-2 text-[11px] text-slate-400">
                      <span v-if="v.tamano">{{ fmtBytes(v.tamano) }}</span>
                      <span v-if="v.comentario" class="truncate max-w-[200px]">{{ v.comentario }}</span>
                    </div>
                  </div>
                </div>

                <!-- Badge vigente -->
                <Badge v-if="v.vigente" variant="dark" class="shrink-0">Vigente</Badge>

                <div class="flex items-center gap-1 shrink-0">
                  <button
                    v-if="can('documentos.descargar')"
                    type="button"
                    class="rounded-lg p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition"
                    title="Descargar"
                    @click="downloadVersion(v.id)"
                  >
                    <Icon name="download" size="16" />
                  </button>

                  <button
                    v-if="can('documentos.eliminar') && !bloqueado"
                    type="button"
                    class="rounded-lg p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
                    title="Eliminar versión"
                    @click="openDeleteVer(v.id)"
                  >
                    <Icon name="trash" size="16" />
                  </button>
                </div>
              </div>
            </div>
          </details>
        </div>

        <div v-if="docsFiltrados.length === 0" class="rounded-2xl bg-white ring-1 ring-slate-200 px-5 py-16 text-center shadow-sm">
          <div class="mx-auto max-w-sm">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
              <Icon name="document" size="32" />
            </div>
            <div class="text-base font-semibold text-slate-900">
              {{ q ? 'Sin resultados' : 'Sin documentos' }}
            </div>
            <p class="mt-1 text-sm text-slate-500">
              {{ q ? 'No se encontraron documentos con esa búsqueda.' : 'Este expediente aún no tiene documentos registrados.' }}
            </p>
            <Button
              v-if="!q && can('documentos.subir') && !bloqueado"
              variant="primary"
              class="mt-4"
              @click="showUploadForm = true"
            >
              Subir primer documento
            </Button>
          </div>
        </div>
      </div>
    </div>

    <ConfirmModal
      :show="confirmDeleteVer.show"
      title="Eliminar versión"
      message="¿Eliminar esta versión del documento? El archivo será eliminado permanentemente."
      confirmLabel="Eliminar"
      @confirm="deleteVersion"
      @cancel="closeDeleteVer"
    />
  </AuthenticatedLayout>
</template>
