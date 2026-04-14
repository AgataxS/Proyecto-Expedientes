<script setup>
import { computed } from 'vue'
import Button from '@/Components/UI/Button.vue'
import Icon from '@/Components/UI/Icon.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import { analistaEstadoBadge, fmtDateShort, initials } from '@/composables/useExpedienteHelpers'

const props = defineProps({
  analista: { type: Object, required: true },
  completandoId: { type: [Number, String, null], default: null },
  formCompletar: { type: Object, required: true },
  canCompletar: { type: Boolean, default: false },
  canRevocar: { type: Boolean, default: false },
  bloqueado: { type: Boolean, default: false },
})

const emit = defineEmits(['iniciar-completar', 'cancelar-completar', 'submit-completar', 'revocar'])

const semaforoConfig = {
  completado: { color: 'bg-emerald-500', ring: 'ring-emerald-300 dark:ring-emerald-700', label: 'Completado', textCls: 'text-emerald-700 dark:text-emerald-400' },
  verde:      { color: 'bg-emerald-500', ring: 'ring-emerald-300 dark:ring-emerald-700', label: 'En tiempo',  textCls: 'text-emerald-700 dark:text-emerald-400' },
  amarillo:   { color: 'bg-amber-500',   ring: 'ring-amber-300 dark:ring-amber-700',     label: 'Por vencer', textCls: 'text-amber-700 dark:text-amber-400' },
  rojo:       { color: 'bg-rose-500',    ring: 'ring-rose-300 dark:ring-rose-700',       label: 'Vencido',    textCls: 'text-rose-700 dark:text-rose-400' },
  sin_plazo:  { color: 'bg-slate-400',   ring: 'ring-slate-300 dark:ring-slate-600',     label: 'Sin plazo',  textCls: 'text-slate-500 dark:text-slate-400' },
}

const semaforo = computed(() => semaforoConfig[props.analista.semaforo] ?? semaforoConfig.sin_plazo)

const diasRestantes = computed(() => {
  const fechaLimite = props.analista.fecha_limite
  if (!fechaLimite) return null
  const diff = Math.ceil((new Date(fechaLimite) - Date.now()) / 86400000)
  if (diff < 0) return `${Math.abs(diff)}d vencido`
  if (diff === 0) return 'Vence hoy'
  return `${diff}d restante${diff !== 1 ? 's' : ''}`
})

const editandoCompletar = computed(() => props.completandoId === props.analista.id)
</script>

<template>
  <div class="px-4 py-3.5">
    <div class="flex items-start gap-3">
      <div class="relative shrink-0">
        <span
          class="flex h-8 w-8 items-center justify-center rounded-full text-[10px] font-bold text-white shadow-sm"
          :class="analista.estado === 'COMPLETADO' ? 'bg-emerald-600' : 'bg-slate-700'"
        >
          {{ initials(analista.usuario?.name) }}
        </span>
        <span
          class="absolute -bottom-0.5 -right-0.5 h-3.5 w-3.5 rounded-full ring-2"
          :class="[semaforo.color, semaforo.ring]"
          :title="semaforo.label"
        />
      </div>

      <div class="flex-1 min-w-0">
        <div class="flex flex-wrap items-center gap-2">
          <span class="text-sm font-semibold text-slate-900 truncate">{{ analista.usuario?.name ?? '—' }}</span>
          <span
            class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset"
            :class="analistaEstadoBadge(analista.estado).cls"
          >
            {{ analistaEstadoBadge(analista.estado).text }}
          </span>
        </div>
        <div class="mt-0.5 text-xs text-slate-500">{{ analista.tarea }}</div>
        <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-400">
          <span>Asignado {{ fmtDateShort(analista.created_at) }}</span>
          <span
            v-if="analista.completado_en"
            class="text-emerald-700 dark:text-emerald-400 font-medium"
          >
            Completado {{ fmtDateShort(analista.completado_en) }}
          </span>
          <template v-if="analista.fecha_limite && analista.estado !== 'COMPLETADO'">
            <span class="inline-flex items-center gap-1 font-semibold" :class="semaforo.textCls">
              <span class="h-1.5 w-1.5 rounded-full" :class="semaforo.color" />
              {{ diasRestantes }}
            </span>
            <span class="text-slate-400">Límite: {{ fmtDateShort(analista.fecha_limite) }}</span>
          </template>
          <span v-if="analista.plazo_dias" class="text-slate-400">Plazo: {{ analista.plazo_dias }}d</span>
        </div>
      </div>

      <div class="flex shrink-0 gap-1">
        <button
          v-if="analista.estado !== 'COMPLETADO' && canCompletar && !bloqueado"
          type="button"
          class="rounded-lg p-1.5 text-emerald-600 hover:bg-emerald-100 transition"
          title="Completar"
          @click="emit('iniciar-completar', analista.id)"
        >
          <Icon name="check" size="16" />
        </button>
        <button
          v-if="canRevocar && !bloqueado"
          type="button"
          class="rounded-lg p-1.5 text-rose-500 hover:bg-rose-100 transition"
          title="Revocar"
          @click="emit('revocar', analista.id, analista.usuario?.name)"
        >
          <Icon name="x" size="16" />
        </button>
      </div>
    </div>

    <div
      v-if="editandoCompletar"
      class="mt-3 rounded-xl bg-slate-50 ring-1 ring-slate-200 p-3 space-y-2"
    >
      <TextareaInput
        v-model="formCompletar.comentario"
        label="Comentario (opcional)"
        :error="formCompletar.errors.comentario"
      />
      <div class="flex items-center gap-2">
        <Button
          variant="primary"
          size="sm"
          :disabled="formCompletar.processing"
          :loading="formCompletar.processing"
          @click="emit('submit-completar', analista.id)"
        >
          Confirmar
        </Button>
        <button type="button" class="text-xs text-slate-500 hover:text-slate-700" @click="emit('cancelar-completar')">
          Cancelar
        </button>
      </div>
    </div>
  </div>
</template>
