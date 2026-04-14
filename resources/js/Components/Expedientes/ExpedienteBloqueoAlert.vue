<script setup>
import Badge from '@/Components/UI/Badge.vue'
import Icon from '@/Components/UI/Icon.vue'

defineProps({
  validacionBadge: { type: Object, required: true },
})
</script>

<template>
  <div class="rounded-2xl bg-gradient-to-r from-rose-50 to-rose-100/50 ring-1 ring-rose-200 p-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-start gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-200/60 text-rose-700">
          <Icon name="lock" />
        </div>
        <div>
          <div class="text-sm font-bold text-rose-900">Expediente bloqueado</div>
          <div class="text-sm text-rose-800/80">
            Bloqueado por validación. No se permiten cambios hasta que sea desbloqueado.
          </div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <Badge :variant="validacionBadge.variant">{{ validacionBadge.text }}</Badge>
        <Badge variant="dark">BLOQUEADO</Badge>
      </div>
    </div>
  </div>
</template>
