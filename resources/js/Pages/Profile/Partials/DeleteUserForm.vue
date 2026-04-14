<script setup>
import DangerButton from '@/Components/DangerButton.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import Modal from '@/Components/Modal.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { computed, nextTick, ref } from 'vue'

const page = usePage()
const user = computed(() => page.props?.auth?.user ?? null)

// Soporta roles como array de strings o array de objetos {name}
const isAdmin = computed(() => {
    const roles = user.value?.roles ?? []
    const names = roles.map(r => (typeof r === 'string' ? r : r?.name)).filter(Boolean)
    const perms = user.value?.permissions ?? []
    return (
        names.some(n => ['Administrador', 'Admin', 'Super Admin', 'Superadmin'].includes(n)) ||
        perms.includes('admin.users.destroy') ||
        perms.includes('usuarios.eliminar') ||
        perms.includes('admin')
    )
})

const confirmingUserDeletion = ref(false)
const passwordInput = ref(null)

const form = useForm({ password: '' })

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true
    nextTick(() => passwordInput.value?.focus())
}

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => form.reset(),
    })
}

const closeModal = () => {
    confirmingUserDeletion.value = false
    form.clearErrors()
    form.reset()
}
</script>

<template>
    <section class="space-y-4">
        <header class="space-y-1">
            <h2 class="text-lg font-semibold text-slate-900">
                Eliminar cuenta
            </h2>

            <p class="text-sm text-slate-600">
                Esta acción es irreversible. Se eliminarán datos y recursos asociados.
            </p>
        </header>

        <div
            v-if="isAdmin"
            class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700"
        >
            Por seguridad, la cuenta de administrador no puede eliminarse desde la interfaz.
        </div>

        <div v-else>
            <DangerButton @click="confirmUserDeletion">
                Eliminar mi cuenta
            </DangerButton>
        </div>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-6">
                <div class="space-y-2">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Confirmar eliminación
                    </h2>

                    <p class="text-sm text-slate-600">
                        Para confirmar, ingresa tu contraseña. Una vez eliminada la cuenta,
                        no se podrá recuperar.
                    </p>
                </div>

                <div class="mt-5">
                    <InputLabel for="password" value="Contraseña" class="sr-only" />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-full"
                        placeholder="Escribe tu contraseña"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <SecondaryButton @click="closeModal" class="justify-center">
                        Cancelar
                    </SecondaryButton>

                    <DangerButton
                        class="justify-center"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        Sí, eliminar
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
