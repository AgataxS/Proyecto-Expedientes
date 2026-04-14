<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'

import Button from '@/Components/UI/Button.vue'
import Icon from '@/Components/UI/Icon.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'
import AnalistaItem from '@/Components/Expedientes/AnalistaItem.vue'
import AnalistaAsignarForm from '@/Components/Expedientes/AnalistaAsignarForm.vue'
import { moduloColor, moduloIcon } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: { type: Object, required: true },
  usuariosDisponibles: { type: Array, default: () => [] },
  modulosAnalista: { type: Object, default: () => ({}) },
  bloqueado: { type: Boolean, default: false },
})

const page = usePage()
const can = (p) => (page.props?.auth?.user?.permissions ?? []).includes(p)

const analistas = computed(() => props.expediente?.analistas ?? [])
const total = computed(() => analistas.value.length)
const completados = computed(() => analistas.value.filter((a) => a.estado === 'COMPLETADO').length)
const percent = computed(() => total.value === 0 ? 0 : Math.round((completados.value / total.value) * 100))
const todosCompletos = computed(() => total.value > 0 && completados.value === total.value)

const analistasPorModulo = computed(() => {
  const g = {}
  for (const a of analistas.value) {
    const m = a.modulo || 'OTROS'
    if (!g[m]) g[m] = []
    g[m].push(a)
  }
  return g
})

const moduloLabel = (k) => (props.modulosAnalista ?? {})[k] ?? k

const formAnalista = useForm({ user_id: '', modulo: '', tarea: '', plazo_dias: '' })
const submitAnalista = () => {
  formAnalista.post(route('expedientes.analistas.asignar', props.expediente.id), {
    preserveScroll: true,
    onSuccess: () => formAnalista.reset(),
  })
}

const formCompletar = useForm({ comentario: '' })
const completandoId = ref(null)
const iniciarCompletar = (id) => {
  completandoId.value = id
  formCompletar.reset()
}
const cancelarCompletar = () => { completandoId.value = null }
const submitCompletar = (id) => {
  formCompletar.put(route('expedientes.analistas.completar', [props.expediente.id, id]), {
    preserveScroll: true,
    onSuccess: () => {
      completandoId.value = null
      formCompletar.reset()
    },
  })
}

const confirmRevocar = ref({ show: false, id: null, name: '' })
const openRevocar = (id, name) => { confirmRevocar.value = { show: true, id, name } }
const closeRevocar = () => { confirmRevocar.value = { show: false, id: null, name: '' } }
const revocarAnalista = () => {
  useForm({}).delete(route('expedientes.analistas.revocar', [props.expediente.id, confirmRevocar.value.id]), {
    preserveScroll: true,
    onSuccess: closeRevocar,
  })
}

const formDecision = useForm({ decision: '', comentario: '' })
const confirmDecision = ref({ show: false, tipo: '' })
const openDecision = (d) => { confirmDecision.value = { show: true, tipo: d } }
const closeDecision = () => { confirmDecision.value = { show: false, tipo: '' } }
const submitDecision = () => {
  formDecision.decision = confirmDecision.value.tipo
  formDecision.post(route('expedientes.analistas.decidir', props.expediente.id), {
    preserveScroll: true,
    onSuccess: () => {
      formDecision.reset()
      closeDecision()
    },
  })
}

defineExpose({ total, completados })
</script>

<template>
  <div class="card">
    <div class="card-header">
      <div class="flex items-center justify-between">
        <h3 class="section-title">Asignaciones por módulo</h3>
        <div v-if="total > 0" class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500">{{ completados }}/{{ total }}</span>
          <div class="h-2 w-16 rounded-full bg-slate-100">
            <div
              class="h-2 rounded-full transition-all"
              :class="percent === 100 ? 'bg-emerald-500' : 'bg-violet-500'"
              :style="{ width: percent + '%' }"
            />
          </div>
        </div>
      </div>
    </div>

    <div class="card-body space-y-4">
      <div v-if="total > 0" class="space-y-3">
        <div
          v-for="(items, modKey) in analistasPorModulo"
          :key="modKey"
          class="rounded-2xl ring-1 overflow-hidden"
          :class="moduloColor(modKey).ring"
        >
          <div class="flex items-center gap-3 px-4 py-3" :class="moduloColor(modKey).bg">
            <Icon :name="moduloIcon(modKey)" size="16" :class="moduloColor(modKey).icon" />
            <span class="text-sm font-bold" :class="moduloColor(modKey).text">{{ moduloLabel(modKey) }}</span>
            <span class="ml-auto text-xs font-semibold" :class="moduloColor(modKey).text">
              {{ items.filter((a) => a.estado === 'COMPLETADO').length }}/{{ items.length }}
            </span>
          </div>
          <div class="divide-y divide-slate-100 bg-white">
            <AnalistaItem
              v-for="a in items"
              :key="a.id"
              :analista="a"
              :completando-id="completandoId"
              :form-completar="formCompletar"
              :can-completar="can('analistas.completar')"
              :can-revocar="can('analistas.revocar')"
              :bloqueado="bloqueado"
              @iniciar-completar="iniciarCompletar"
              @cancelar-completar="cancelarCompletar"
              @submit-completar="submitCompletar"
              @revocar="openRevocar"
            />
          </div>
        </div>
      </div>

      <div v-if="total === 0" class="py-8 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
          <Icon name="users" size="24" />
        </div>
        <div class="text-sm font-semibold text-slate-700">Sin asignaciones</div>
        <p class="mt-0.5 text-xs text-slate-500">Asigne analistas a los módulos del expediente.</p>
      </div>

      <div
        v-if="todosCompletos && can('analistas.asignar') && !bloqueado"
        class="rounded-2xl bg-gradient-to-r from-emerald-50 to-emerald-100/50 ring-1 ring-emerald-200 p-5 space-y-3"
      >
        <div class="flex items-center gap-2 text-emerald-700">
          <Icon name="check" />
          <span class="text-sm font-bold text-emerald-900">Todos completaron. Tome la decisión final.</span>
        </div>
        <TextareaInput
          v-model="formDecision.comentario"
          label="Comentario (opcional)"
          :error="formDecision.errors.comentario"
        />
        <div class="flex gap-3">
          <Button variant="primary" :disabled="formDecision.processing" @click="openDecision('APROBADO')">
            Aprobar
          </Button>
          <Button variant="danger" :disabled="formDecision.processing" @click="openDecision('RECHAZADO')">
            Rechazar
          </Button>
        </div>
      </div>

      <AnalistaAsignarForm
        v-if="can('analistas.asignar') && !bloqueado"
        :form="formAnalista"
        :usuarios-disponibles="usuariosDisponibles"
        :modulos-analista="modulosAnalista"
        @submit="submitAnalista"
      />
    </div>

    <ConfirmModal
      :show="confirmRevocar.show"
      title="Revocar asignación"
      :message="`¿Revocar la asignación de ${confirmRevocar.name ?? 'este analista'}? Se eliminará la tarea asignada.`"
      confirm-label="Revocar"
      @confirm="revocarAnalista"
      @cancel="closeRevocar"
    />

    <ConfirmModal
      :show="confirmDecision.show"
      :title="confirmDecision.tipo === 'APROBADO' ? 'Aprobar expediente' : 'Rechazar expediente'"
      :message="confirmDecision.tipo === 'APROBADO'
        ? 'Se aprobará el expediente basado en las tareas completadas. ¿Desea continuar?'
        : 'Se rechazará el expediente. ¿Está seguro de que desea continuar?'"
      :confirm-label="confirmDecision.tipo === 'APROBADO' ? 'Aprobar' : 'Rechazar'"
      :variant="confirmDecision.tipo === 'APROBADO' ? 'primary' : 'danger'"
      :processing="formDecision.processing"
      @confirm="submitDecision"
      @cancel="closeDecision"
    />
  </div>
</template>
