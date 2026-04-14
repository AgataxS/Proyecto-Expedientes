<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'

import Button from '@/Components/UI/Button.vue'
import Icon from '@/Components/UI/Icon.vue'
import SelectInput from '@/Components/Form/SelectInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import ConfirmModal from '@/Components/UI/ConfirmModal.vue'

const props = defineProps({
  expediente: { type: Object, required: true },
  estados: { type: Array, default: () => [] },
  bloqueado: { type: Boolean, default: false },
})

const page = usePage()
const can = (p) => (page.props?.auth?.user?.permissions ?? []).includes(p)

const currentEstadoId = computed(() => String(props.expediente.estado_id ?? ''))
const form = useForm({
  estado_id: String(props.expediente.estado_id ?? ''),
  comentario: '',
})

const hasMoreThanOneEstado = computed(() => (props.estados?.length ?? 0) > 1)
const isSameEstado = computed(() => String(form.estado_id) === currentEstadoId.value)

const confirmEstado = ref(false)
const submitEstado = () => { confirmEstado.value = true }
const submitEstadoConfirmed = () => {
  form
    .transform((d) => ({ ...d, estado_id: parseInt(d.estado_id, 10) }))
    .put(route('expedientes.estado', props.expediente.id), {
      preserveScroll: true,
      onSuccess: () => {
        form.reset('comentario')
        confirmEstado.value = false
      },
    })
}
</script>

<template>
  <div class="card">
    <div class="card-header">
      <h3 class="section-title">Cambio de estado</h3>
    </div>
    <div class="card-body">
      <div v-if="bloqueado" class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3.5 ring-1 ring-slate-200 text-slate-400">
        <Icon name="lock" />
        <span class="text-sm text-slate-600">Bloqueado, no se puede cambiar el estado.</span>
      </div>
      <form
        v-else-if="can('expedientes.cambiar_estado')"
        class="grid grid-cols-1 sm:grid-cols-2 gap-4"
        @submit.prevent="submitEstado"
      >
        <SelectInput
          v-model="form.estado_id"
          label="Nuevo estado"
          required
          :error="form.errors.estado_id"
        >
          <option value="" disabled>Seleccione...</option>
          <option v-for="s in estados" :key="s.id" :value="String(s.id)">{{ s.nombre }}</option>
        </SelectInput>
        <TextareaInput
          v-model="form.comentario"
          label="Comentario (opcional)"
          :error="form.errors.comentario"
        />
        <div class="sm:col-span-2">
          <Button
            variant="primary"
            type="submit"
            :disabled="form.processing || isSameEstado || !hasMoreThanOneEstado"
            :loading="form.processing"
          >
            Actualizar estado
          </Button>
        </div>
      </form>
      <div v-else class="text-sm text-slate-500">
        No tienes permiso para cambiar el estado.
      </div>
    </div>

    <ConfirmModal
      :show="confirmEstado"
      title="Cambiar estado"
      message="¿Confirmar el cambio de estado del expediente? Esta acción quedará registrada en el historial."
      confirm-label="Cambiar estado"
      variant="warning"
      :processing="form.processing"
      @confirm="submitEstadoConfirmed"
      @cancel="confirmEstado = false"
    />
  </div>
</template>
