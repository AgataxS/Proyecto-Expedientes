<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

const features = [
    {
        title: 'Trazabilidad completa',
        description:
            'Seguimiento detallado de cada expediente regulatorio desde su creacion hasta su resolucion, con historial completo de cambios y responsables.',
        icon: 'clipboard-list',
    },
    {
        title: 'Evaluacion y observaciones',
        description:
            'Flujo estructurado de evaluacion con registro de observaciones, plazos de respuesta y seguimiento de subsanaciones en cada etapa.',
        icon: 'magnifying-glass',
    },
    {
        title: 'Validacion y control',
        description:
            'Control de estados, validaciones por rol y flujos de aprobacion que garantizan el cumplimiento normativo en cada paso del proceso.',
        icon: 'shield-check',
    },
    {
        title: 'Notificaciones en tiempo real',
        description:
            'Alertas automaticas sobre vencimientos, cambios de estado y tareas pendientes para mantener a todo el equipo informado.',
        icon: 'bell-alert',
    },
];
</script>

<template>
    <Head title="Expedientes Regulatorios" />

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-cyan-50/30 to-slate-100">
        <!-- Navigation -->
        <nav class="relative z-10">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
                <!-- Logo / Brand -->
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[rgb(var(--brand))] to-cyan-600 shadow-lg shadow-cyan-500/25">
                        <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold tracking-tight text-slate-800">VLPHARMA</span>
                </div>

                <!-- Auth Links -->
                <div v-if="canLogin" class="flex items-center gap-3">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[rgb(var(--brand))] to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/25 transition-all duration-200 hover:shadow-xl hover:shadow-cyan-500/30 hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        Panel de Control
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[rgb(var(--brand))] to-cyan-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/25 transition-all duration-200 hover:shadow-xl hover:shadow-cyan-500/30 hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2"
                        >
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            Iniciar Sesion
                        </Link>

                        <!-- Registro deshabilitado — usuarios se crean desde Admin -->
                    </template>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative overflow-hidden pb-20 pt-12 sm:pt-20 lg:pt-28">
            <!-- Background decorations -->
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -right-40 -top-40 h-[500px] w-[500px] rounded-full bg-gradient-to-br from-cyan-200/40 to-transparent blur-3xl"></div>
                <div class="absolute -left-20 top-1/2 h-[400px] w-[400px] rounded-full bg-gradient-to-tr from-teal-100/50 to-transparent blur-3xl"></div>
                <div class="absolute bottom-0 right-1/3 h-[300px] w-[300px] rounded-full bg-gradient-to-t from-cyan-100/30 to-transparent blur-3xl"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <!-- Badge -->
                    <div class="mb-8 inline-flex items-center gap-2 rounded-full border border-cyan-200/60 bg-white/80 px-4 py-1.5 shadow-sm backdrop-blur-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-cyan-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-[rgb(var(--brand))]"></span>
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-600">Sistema de Gestion Regulatoria</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                        Expedientes
                        <span class="bg-gradient-to-r from-[rgb(var(--brand))] to-cyan-600 bg-clip-text text-transparent">Regulatorios</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-slate-600 sm:text-xl">
                        Plataforma integral para la gestion, evaluacion y seguimiento de expedientes regulatorios farmaceuticos de
                        <span class="font-semibold text-slate-800">VLPHARMA</span>.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <Link
                            v-if="canLogin && !$page.props.auth.user"
                            :href="route('login')"
                            class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-[rgb(var(--brand))] to-cyan-600 px-8 py-3.5 text-base font-semibold text-white shadow-xl shadow-cyan-500/25 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-2xl hover:shadow-cyan-500/30 hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2"
                        >
                            Acceder al Sistema
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </Link>
                        <Link
                            v-if="canLogin && $page.props.auth.user"
                            :href="route('dashboard')"
                            class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-[rgb(var(--brand))] to-cyan-600 px-8 py-3.5 text-base font-semibold text-white shadow-xl shadow-cyan-500/25 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-2xl hover:shadow-cyan-500/30 hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2"
                        >
                            Ir al Panel de Control
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="relative pb-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[rgb(var(--brand))]">Funcionalidades</p>
                    <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Todo lo que necesitas para gestionar expedientes
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-500">
                        Herramientas disenadas para optimizar cada etapa del proceso regulatorio farmaceutico.
                    </p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:gap-8">
                    <!-- Feature 1: Trazabilidad -->
                    <div class="group relative rounded-2xl border border-slate-200/80 bg-white/80 p-8 shadow-sm ring-1 ring-slate-200/50 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-cyan-500/5 hover:ring-cyan-200/80">
                        <div class="mb-5 inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-cyan-50 to-teal-50 p-3 ring-1 ring-cyan-100">
                            <svg class="h-6 w-6 text-[rgb(var(--brand))]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Trazabilidad completa</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            Seguimiento detallado de cada expediente regulatorio desde su creacion hasta su resolucion, con historial completo de cambios y responsables.
                        </p>
                    </div>

                    <!-- Feature 2: Evaluacion -->
                    <div class="group relative rounded-2xl border border-slate-200/80 bg-white/80 p-8 shadow-sm ring-1 ring-slate-200/50 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-cyan-500/5 hover:ring-cyan-200/80">
                        <div class="mb-5 inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-cyan-50 to-teal-50 p-3 ring-1 ring-cyan-100">
                            <svg class="h-6 w-6 text-[rgb(var(--brand))]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Evaluacion y observaciones</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            Flujo estructurado de evaluacion con registro de observaciones, plazos de respuesta y seguimiento de subsanaciones en cada etapa.
                        </p>
                    </div>

                    <!-- Feature 3: Validacion -->
                    <div class="group relative rounded-2xl border border-slate-200/80 bg-white/80 p-8 shadow-sm ring-1 ring-slate-200/50 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-cyan-500/5 hover:ring-cyan-200/80">
                        <div class="mb-5 inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-cyan-50 to-teal-50 p-3 ring-1 ring-cyan-100">
                            <svg class="h-6 w-6 text-[rgb(var(--brand))]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Validacion y control</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            Control de estados, validaciones por rol y flujos de aprobacion que garantizan el cumplimiento normativo en cada paso del proceso.
                        </p>
                    </div>

                    <!-- Feature 4: Notificaciones -->
                    <div class="group relative rounded-2xl border border-slate-200/80 bg-white/80 p-8 shadow-sm ring-1 ring-slate-200/50 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-cyan-500/5 hover:ring-cyan-200/80">
                        <div class="mb-5 inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-cyan-50 to-teal-50 p-3 ring-1 ring-cyan-100">
                            <svg class="h-6 w-6 text-[rgb(var(--brand))]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Notificaciones en tiempo real</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            Alertas automaticas sobre vencimientos, cambios de estado y tareas pendientes para mantener a todo el equipo informado.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats / Trust bar -->
        <section class="relative border-t border-slate-200/60 bg-white/50 py-16 backdrop-blur-sm">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-8 sm:grid-cols-4">
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-[rgb(var(--brand))]">100%</p>
                        <p class="mt-1 text-sm font-medium text-slate-500">Digital</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-[rgb(var(--brand))]">24/7</p>
                        <p class="mt-1 text-sm font-medium text-slate-500">Disponibilidad</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-[rgb(var(--brand))]">AGEMED</p>
                        <p class="mt-1 text-sm font-medium text-slate-500">Normativa boliviana</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-extrabold text-[rgb(var(--brand))]">Seguro</p>
                        <p class="mt-1 text-sm font-medium text-slate-500">Control por roles</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-200/60 bg-white/30 py-8">
            <div class="mx-auto max-w-7xl px-6 text-center lg:px-8">
                <div class="flex items-center justify-center gap-2 text-sm text-slate-500">
                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-gradient-to-br from-[rgb(var(--brand))] to-cyan-600">
                        <svg class="h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <span>VLPHARMA &copy; 2026 &mdash; Prototipo Academico</span>
                </div>
            </div>
        </footer>
    </div>
</template>
