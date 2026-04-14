<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import PageHeader from '@/Components/UI/PageHeader.vue'
import Button from '@/Components/UI/Button.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import SelectInput from '@/Components/Form/SelectInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  tipos: Array,
  analistas: Array,
})

const today = new Date().toISOString().slice(0, 10)

const form = useForm({
  expediente_tipo_id: '',
  nombre_comercial: '',
  nombre_generico: '',
  concentracion: '',
  forma_farmaceutica: '',
  tipo_tramite: 'inscripcion',
  cliente: '',
  proveedor: '',
  solicitante: '',
  entidad: '',
  fecha_ingreso: today,
  referencia: '',
  descripcion: '',
  responsable_user_id: '',
})

const clientErrors = ref({})

const tiposTramite = [
  { value: 'inscripcion', label: 'Inscripcion' },
  { value: 'renovacion', label: 'Renovacion' },
  { value: 'modificacion', label: 'Modificacion' },
]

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
  if (!form.responsable_user_id) e.responsable_user_id = 'Seleccione un analista.'
  clientErrors.value = e
  return Object.keys(e).length === 0
}

const submit = () => {
  if (!validateClient()) return
  form.post(route('expedientes.store'), { preserveScroll: true })
}
</script>

<template>
  <Head title="Crear expediente" />

  <AuthenticatedLayout>
    <template #header>
      <PageHeader
        kicker="Expedientes"
        title="Crear expediente"
        subtitle="Registra los datos del producto y la informacion operativa del nuevo expediente regulatorio."
        :backHref="route('expedientes.index')"
      />
    </template>

    <div class="max-w-3xl">
      <form @submit.prevent="submit" class="space-y-6">

        <!-- Seccion 1: Datos del producto -->
        <div class="card">
          <div class="card-header">
            <h3 class="section-title">Datos del producto</h3>
            <p class="section-subtitle mt-1">Informacion del medicamento o producto farmaceutico. Campos marcados con * son obligatorios.</p>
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
                />
                <p class="mt-1 text-xs text-slate-500">Marca registrada del producto.</p>
              </div>
              <div>
                <TextInput
                  v-model="form.nombre_generico"
                  label="Nombre generico *"
                  required
                  placeholder="Ej: Amoxicilina"
                  :error="form.errors.nombre_generico || clientErrors.nombre_generico"
                />
                <p class="mt-1 text-xs text-slate-500">Denominacion comun internacional (DCI).</p>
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
                />
                <p class="mt-1 text-xs text-slate-500">Dosis por unidad (ej: 500 mg, 20 mg/ml).</p>
              </div>
              <div>
                <TextInput
                  v-model="form.forma_farmaceutica"
                  label="Forma farmaceutica *"
                  required
                  placeholder="Ej: Comprimido recubierto"
                  :error="form.errors.forma_farmaceutica || clientErrors.forma_farmaceutica"
                />
                <p class="mt-1 text-xs text-slate-500">Presentacion del medicamento.</p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <SelectInput
                  v-model="form.tipo_tramite"
                  label="Tipo de tramite *"
                  required
                  :error="form.errors.tipo_tramite"
                >
                  <option v-for="tt in tiposTramite" :key="tt.value" :value="tt.value">{{ tt.label }}</option>
                </SelectInput>
                <p class="mt-1 text-xs text-slate-500">Naturaleza del tramite regulatorio.</p>
              </div>
              <div>
                <SelectInput
                  v-model="form.expediente_tipo_id"
                  label="Categoria regulatoria *"
                  required
                  :error="form.errors.expediente_tipo_id || clientErrors.expediente_tipo_id"
                >
                  <option value="" disabled>Seleccione...</option>
                  <option v-for="t in tipos" :key="t.id" :value="String(t.id)">{{ t.nombre }}</option>
                </SelectInput>
                <p class="mt-1 text-xs text-slate-500">Tipo de expediente en el sistema.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Seccion 2: Datos operativos -->
        <div class="card">
          <div class="card-header">
            <h3 class="section-title">Datos operativos</h3>
            <p class="section-subtitle mt-1">Informacion del cliente, fabricante y asignacion del expediente.</p>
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
                />
                <p class="mt-1 text-xs text-slate-500">Laboratorio que solicita el tramite.</p>
              </div>
              <div>
                <TextInput
                  v-model="form.proveedor"
                  label="Proveedor (fabricante) *"
                  required
                  placeholder="Ej: Pharma Labs Inc."
                  :error="form.errors.proveedor || clientErrors.proveedor"
                />
                <p class="mt-1 text-xs text-slate-500">Fabricante del producto.</p>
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
                />
                <p class="mt-1 text-xs text-slate-500">Persona o representante que presenta el tramite.</p>
              </div>
              <div>
                <TextInput
                  v-model="form.entidad"
                  label="Entidad reguladora (opcional)"
                  placeholder="Ej: AGEMED, SENASAG"
                  :error="form.errors.entidad"
                />
                <p class="mt-1 text-xs text-slate-500">Organismo ante el cual se presenta.</p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <SelectInput
                  v-model="form.responsable_user_id"
                  label="Analista responsable *"
                  required
                  :error="form.errors.responsable_user_id || clientErrors.responsable_user_id"
                >
                  <option value="" disabled>Seleccione un analista...</option>
                  <option v-for="a in analistas" :key="a.id" :value="String(a.id)">{{ a.name }}</option>
                </SelectInput>
                <p class="mt-1 text-xs text-slate-500">Persona encargada del seguimiento.</p>
              </div>
              <div>
                <div class="space-y-1">
                  <label class="block text-sm font-medium text-slate-700">Fecha de ingreso</label>
                  <input
                    type="date"
                    :value="today"
                    disabled
                    class="ui-input disabled:opacity-60 disabled:bg-slate-50"
                  />
                </div>
                <p class="mt-1 text-xs text-slate-500">Se registra automaticamente con la fecha de hoy.</p>
              </div>
            </div>

            <div>
              <TextInput
                v-model="form.referencia"
                label="Referencia (opcional)"
                placeholder="Codigo o numero de referencia externo"
                :error="form.errors.referencia"
              />
              <p class="mt-1 text-xs text-slate-500">Identificador externo o numero de tramite asociado.</p>
            </div>

            <div>
              <TextareaInput
                v-model="form.descripcion"
                label="Descripcion (opcional)"
                placeholder="Detalle adicional sobre el expediente..."
                :error="form.errors.descripcion"
              />
              <p class="mt-1 text-xs text-slate-500">Informacion complementaria sobre el proposito del expediente.</p>
            </div>
          </div>
        </div>

        <!-- Botones -->
        <div class="flex items-center gap-3">
          <Button variant="primary" :disabled="form.processing" :loading="form.processing">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Crear expediente
          </Button>
          <Link :href="route('expedientes.index')">
            <Button variant="secondary" type="button">Cancelar</Button>
          </Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
