<script setup>
import Button from '@/Components/UI/Button.vue'
import SelectInput from '@/Components/Form/SelectInput.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'

defineProps({
  form: { type: Object, required: true },
  usuariosDisponibles: { type: Array, default: () => [] },
  modulosAnalista: { type: Object, default: () => ({}) },
})

const emit = defineEmits(['submit'])
</script>

<template>
  <div class="border-t border-slate-200 pt-5">
    <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Nueva asignación</div>
    <form class="space-y-3" @submit.prevent="emit('submit')">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <SelectInput
          v-model="form.user_id"
          label="Analista"
          required
          :error="form.errors.user_id"
        >
          <option value="" disabled>Seleccione...</option>
          <option v-for="u in usuariosDisponibles" :key="u.id" :value="String(u.id)">{{ u.name }}</option>
        </SelectInput>
        <SelectInput
          v-model="form.modulo"
          label="Módulo"
          required
          :error="form.errors.modulo"
        >
          <option value="" disabled>Seleccione módulo...</option>
          <option v-for="(label, key) in modulosAnalista" :key="key" :value="key">{{ label }}</option>
        </SelectInput>
      </div>
      <TextareaInput
        v-model="form.tarea"
        label="Tarea"
        required
        placeholder="Qué debe hacer..."
        :error="form.errors.tarea"
      />
      <TextInput
        v-model="form.plazo_dias"
        label="Plazo (días)"
        type="number"
        placeholder="Ej: 5"
        hint="Días para completar la tarea. Dejar vacío si no tiene límite."
        :error="form.errors.plazo_dias"
      />
      <Button
        variant="primary"
        type="submit"
        :disabled="form.processing || !form.user_id || !form.modulo || !form.tarea"
        :loading="form.processing"
      >
        Asignar
      </Button>
    </form>
  </div>
</template>
