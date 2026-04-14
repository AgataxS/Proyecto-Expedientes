<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import Badge from '@/Components/UI/Badge.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import SelectInput from '@/Components/Form/SelectInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const props = defineProps({
  expediente: Object,
  tipos: Array,
  analistas: Array,
})

const bloqueado = computed(() => !!props.expediente?.bloqueado)

const tiposTramite = [
  { value: 'inscripcion', label: 'Inscripcion' },
  { value: 'renovacion', label: 'Renovacion' },
  { value: 'modificacion', label: 'Modificacion' },
]

const form = useForm({
  expediente_tipo_id: String(props.expediente.expediente_tipo_id ?? ''),
  nombre_comercial: props.expediente.nombre_comercial ?? '',
  nombre_generico: props.expediente.nombre_generico ?? '',
  concentracion: props.expediente.concentracion ?? '',
  forma_farmaceutica: props.expediente.forma_farmaceutica ?? '',
  tipo_tramite: props.expediente.tipo_tramite ?? 'inscripcion',
  cliente: props.expediente.cliente ?? '',
  proveedor: props.expediente.proveedor ?? '',
  solicitante: props.expediente.solicitante ?? '',
  entidad: props.expediente.entidad ?? '',
  referencia: props.expediente.referencia ?? '',
  descripcion: props.expediente.descripcion ?? '',
  responsable_user_id: String(props.expediente.responsable_user_id ?? ''),
})

const clientErrors = ref({})

const validateClient = () => {
  const e = {}
  if (!form.expediente_tipo_id) e.expediente_tipo_id = 'Seleccione un tipo.'
  if (!form.nombre_comercial.trim()) e.nombre_comercial = 'El nombre comercial es obligatorio.'
  if (!form.nombre_generico.trim()) e.nombre_generico = 'El nombre generico es obligatorio.'
  if (!form.concentracion.trim()) e.concentracion = 'La concentracion es obligatoria.'
  if (!form.forma_farmaceutica.trim()) e.forma_farmaceutica = 'La forma farmaceutica es obligatoria.'
  if (!form.cliente.trim()) e.cliente = 'El cliente es obligatorio.'
  if (!form.proveedor.trim()) e.proveedor = 'El proveedor es obligatorio.'
  if (!form.solicitante.trim()) e.solicitante = 'El solicitante es obligatorio.'
  clientErrors.value = e
  return Object.keys(e).length === 0
}

const submit = () => {
  if (!validateClient()) return
  form.put(route('expedientes.update', props.expediente.id), { preserveScroll: true })
}
</script>

<template>
  <Head title="Editar expediente" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        title="Editar expediente"
        :subtitle="props.expediente.codigo"
        :backHref="route('expedientes.show', props.expediente.id)"
      />
    </template>

    <div class="max-w-3xl space-y-6">
      <!-- Banner de bloqueo -->
      <div v-if="bloqueado" class="rounded-2xl bg-rose-50 ring-1 ring-rose-200 p-4">
        <div class="flex items-start gap-3">
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100">
            <svg class="h-5 w-5 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
          </div>
          <div>
            <div class="text-sm font-semibold text-rose-900">Expediente bloqueado</div>
            <div class="text-sm text-rose-800/90">
              Este expediente esta bloqueado por validacion. No se permiten modificaciones hasta que sea desbloqueado.
            </div>
          </div>
        </div>
      </div>

      <!-- Info del estado actual -->
      <div class="card">
        <div class="card-body">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
              <div class="text-sm text-slate-600">Estado actual:</div>
              <Badge variant="soft">{{ props.expediente.estado?.nombre ?? '--' }}</Badge>
            </div>
            <div v-if="props.expediente.responsable" class="flex items-center gap-2">
              <span class="text-sm text-slate-600">Responsable:</span>
              <div class="flex items-center gap-2">
                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-900 text-[10px] font-semibold text-white">
                  {{ (props.expediente.responsable?.name ?? '?').slice(0, 1).toUpperCase() }}
                </span>
                <span class="text-sm font-medium text-slate-900">{{ props.expediente.responsable?.name }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <form @submit.prevent="submit" class="space-y-6">

        <!-- Seccion 1: Datos del producto -->
        <div class="card">
          <div class="card-header">
            <h3 class="section-title">Datos del producto</h3>
            <p class="section-subtitle mt-1">Informacion del medicamento o producto farmaceutico.</p>
          </div>
          <div class="card-body space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <TextInput
                  v-model="form.nombre_comercial"
                  label="Nombre comercial *"
                  required
                  placeholder="Ej: Amoxil"
                  :error="form.errors.nombre_comercial || clientErrors.nombre_comercial"
                  :disabled="bloqueado"
                />
              </div>
              <div>
                <TextInput
                  v-model="form.nombre_generico"
                  label="Nombre generico *"
                  required
                  placeholder="Ej: Amoxicilina"
                  :error="form.errors.nombre_generico || clientErrors.nombre_generico"
                  :disabled="bloqueado"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <TextInput
                  v-model="form.concentracion"
                  label="Concentracion *"
                  required
                  placeholder="Ej: 500 mg"
                  :error="form.errors.concentracion || clientErrors.concentracion"
                  :disabled="bloqueado"
                />
              </div>
              <div>
                <TextInput
                  v-model="form.forma_farmaceutica"
                  label="Forma farmaceutica *"
                  required
                  placeholder="Ej: Comprimido recubierto"
                  :error="form.errors.forma_farmaceutica || clientErrors.forma_farmaceutica"
                  :disabled="bloqueado"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <SelectInput
                  v-model="form.tipo_tramite"
                  label="Tipo de tramite *"
                  required
                  :error="form.errors.tipo_tramite"
                  :disabled="bloqueado"
                >
                  <option v-for="tt in tiposTramite" :key="tt.value" :value="tt.value">{{ tt.label }}</option>
                </SelectInput>
              </div>
              <div>
                <SelectInput
                  v-model="form.expediente_tipo_id"
                  label="Categoria regulatoria *"
                  required
                  :error="form.errors.expediente_tipo_id || clientErrors.expediente_tipo_id"
                  :disabled="bloqueado"
                >
                  <option value="" disabled>Seleccione...</option>
                  <option v-for="t in tipos" :key="t.id" :value="String(t.id)">{{ t.nombre }}</option>
                </SelectInput>
              </div>
            </div>
          </div>
        </div>

        <!-- Seccion 2: Datos operativos -->
        <div class="card">
          <div class="card-header">
            <h3 class="section-title">Datos operativos</h3>
            <p class="section-subtitle mt-1">Informacion del cliente, fabricante y asignacion.</p>
          </div>
          <div class="card-body space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <TextInput
                  v-model="form.cliente"
                  label="Cliente (laboratorio titular) *"
                  required
                  placeholder="Ej: Laboratorios INTI S.A."
                  :error="form.errors.cliente || clientErrors.cliente"
                  :disabled="bloqueado"
                />
              </div>
              <div>
                <TextInput
                  v-model="form.proveedor"
                  label="Proveedor (fabricante) *"
                  required
                  placeholder="Ej: Pharma Labs Inc."
                  :error="form.errors.proveedor || clientErrors.proveedor"
                  :disabled="bloqueado"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <TextInput
                  v-model="form.solicitante"
                  label="Solicitante *"
                  required
                  placeholder="Nombre del solicitante"
                  :error="form.errors.solicitante || clientErrors.solicitante"
                  :disabled="bloqueado"
                />
              </div>
              <div>
                <TextInput
                  v-model="form.entidad"
                  label="Entidad reguladora (opcional)"
                  placeholder="Ej: AGEMED, SENASAG"
                  :error="form.errors.entidad"
                  :disabled="bloqueado"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <SelectInput
                  v-model="form.responsable_user_id"
                  label="Analista responsable"
                  :error="form.errors.responsable_user_id"
                  :disabled="bloqueado"
                >
                  <option value="" disabled>Seleccione un analista...</option>
                  <option v-for="a in analistas" :key="a.id" :value="String(a.id)">{{ a.name }}</option>
                </SelectInput>
              </div>
              <div>
                <div class="space-y-1">
                  <label class="block text-sm font-medium text-slate-700">Fecha de ingreso</label>
                  <input
                    type="date"
                    :value="props.expediente.fecha_ingreso"
                    disabled
                    class="ui-input disabled:opacity-60 disabled:bg-slate-50"
                  />
                </div>
                <p class="mt-1 text-xs text-slate-500">Registrada al momento de la creacion.</p>
              </div>
            </div>

            <div>
              <TextInput
                v-model="form.referencia"
                label="Referencia (opcional)"
                placeholder="Codigo o numero de referencia externo"
                :error="form.errors.referencia"
                :disabled="bloqueado"
              />
            </div>

            <div>
              <TextareaInput
                v-model="form.descripcion"
                label="Descripcion (opcional)"
                placeholder="Detalle adicional sobre el expediente..."
                :error="form.errors.descripcion"
                :disabled="bloqueado"
              />
            </div>
          </div>
        </div>

        <!-- Botones -->
        <div class="flex items-center gap-3">
          <Button variant="primary" :disabled="form.processing || bloqueado" :loading="form.processing">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
            Actualizar expediente
          </Button>
          <Link :href="route('expedientes.show', props.expediente.id)">
            <Button variant="secondary" type="button">Cancelar</Button>
          </Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
