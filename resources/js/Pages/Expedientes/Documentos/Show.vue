<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import Badge from '@/Components/UI/Badge.vue'
import Button from '@/Components/UI/Button.vue'
import SelectInput from '@/Components/Form/SelectInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { fmtDate } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  expediente: Object,
  estados: Array,
})

const form = useForm({
  estado_id: String(props.expediente.estado_id ?? ''),
  comentario: '',
})

const submitEstado = () => {
  form.put(route('expedientes.estado', props.expediente.id), {
    preserveScroll: true,
    onSuccess: () => form.reset('comentario'),
  })
}
</script>

<template>
  <Head :title="`Expediente ${expediente.codigo}`" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs text-gray-500">Expediente</div>
          <h2 class="text-lg font-semibold text-gray-900">{{ expediente.codigo }}</h2>
        </div>

        <div class="flex gap-2">
          <Link :href="route('expedientes.documentos.index', expediente.id)">
            <Button variant="secondary">Documentos</Button>
          </Link>

          <Link :href="route('expedientes.edit', expediente.id)">
            <Button variant="secondary">Editar</Button>
          </Link>

          <Link :href="route('expedientes.index')">
            <Button variant="secondary">Volver</Button>
          </Link>
        </div>
      </div>
    </template>

    <div class="space-y-4">
      <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
          <div class="space-y-1">
            <div class="text-sm text-gray-500">Solicitante</div>
            <div class="text-base font-medium text-gray-900">{{ expediente.solicitante }}</div>
            <div v-if="expediente.entidad" class="text-sm text-gray-600">{{ expediente.entidad }}</div>
          </div>

          <div class="flex items-center gap-2">
            <Badge variant="soft">{{ expediente.estado?.nombre ?? '—' }}</Badge>
            <Badge variant="soft">{{ expediente.tipo?.nombre ?? '—' }}</Badge>
          </div>
        </div>

        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <div class="text-sm text-gray-500">Fecha de ingreso</div>
            <div class="text-sm text-gray-900">{{ expediente.fecha_ingreso ?? '—' }}</div>
          </div>

          <div>
            <div class="text-sm text-gray-500">Referencia</div>
            <div class="text-sm text-gray-900">{{ expediente.referencia ?? '—' }}</div>
          </div>

          <div class="sm:col-span-2" v-if="expediente.descripcion">
            <div class="text-sm text-gray-500">Descripción</div>
            <div class="text-sm text-gray-900 whitespace-pre-wrap">{{ expediente.descripcion }}</div>
          </div>
        </div>
      </div>

      <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h3 class="text-sm font-semibold text-gray-900 mb-3">Cambio de estado</h3>

        <form @submit.prevent="submitEstado" class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <SelectInput v-model="form.estado_id" label="Nuevo estado" required :error="form.errors.estado_id">
            <option value="" disabled>Seleccione...</option>
            <option v-for="s in estados" :key="s.id" :value="String(s.id)">{{ s.nombre }}</option>
          </SelectInput>

          <TextareaInput v-model="form.comentario" label="Comentario (opcional)" :error="form.errors.comentario" />

          <div class="md:col-span-2">
            <Button variant="primary" :disabled="form.processing">Actualizar estado</Button>
          </div>
        </form>
      </div>

      <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b">
          <h3 class="text-sm font-semibold text-gray-900">Historial</h3>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
              <tr>
                <th class="px-5 py-3">Fecha</th>
                <th class="px-5 py-3">Estado</th>
                <th class="px-5 py-3">Usuario</th>
                <th class="px-5 py-3">Comentario</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
              <tr v-for="h in expediente.historial_estados" :key="h.id">
                <td class="px-5 py-4 text-sm text-gray-700">{{ fmtDate(h.created_at) }}</td>
                <td class="px-5 py-4">
                  <Badge variant="soft">{{ h.estado?.nombre ?? '—' }}</Badge>
                </td>
                <td class="px-5 py-4 text-sm text-gray-700">{{ h.user?.name ?? '—' }}</td>
                <td class="px-5 py-4 text-sm text-gray-700">{{ h.comentario ?? '—' }}</td>
              </tr>

              <tr v-if="!expediente.historial_estados?.length">
                <td colspan="4" class="px-5 py-8 text-center text-sm text-gray-500">
                  Sin registros.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
