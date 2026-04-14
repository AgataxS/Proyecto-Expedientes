/**
 * Helpers compartidos para el modulo de expedientes.
 * Evita duplicar fmtDate, timeAgo, initials, actionLabels, etc.
 */

/* ===== Formateo de fechas ===== */

const dateFormatter = new Intl.DateTimeFormat('es-BO', { dateStyle: 'medium', timeStyle: 'short' })
const dateShortFormatter = new Intl.DateTimeFormat('es-BO', { day: 'numeric', month: 'short', year: 'numeric' })

/**
 * Parsea un valor de fecha evitando desfase de timezone para fechas puras (YYYY-MM-DD).
 * new Date("2026-01-01") se interpreta como UTC y en Bolivia (UTC-4) se desfasa al dia anterior.
 */
function parseDate(v) {
  if (!v) return null
  if (typeof v === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(v)) {
    const [y, m, d] = v.split('-').map(Number)
    return new Date(y, m - 1, d)
  }
  return new Date(v)
}

export function fmtDate(v) {
  if (!v) return '—'
  const d = parseDate(v)
  return Number.isNaN(d.getTime()) ? '—' : dateFormatter.format(d)
}

export function fmtDateShort(v) {
  if (!v) return '—'
  const d = parseDate(v)
  return Number.isNaN(d.getTime()) ? '—' : dateShortFormatter.format(d)
}

export function timeAgo(v) {
  if (!v) return '—'
  const d = parseDate(v)
  if (Number.isNaN(d.getTime())) return '—'
  const diff = Math.floor((Date.now() - d) / 1000)
  if (diff < 60) return 'hace un momento'
  if (diff < 3600) return `hace ${Math.floor(diff / 60)} min`
  if (diff < 86400) return `hace ${Math.floor(diff / 3600)} h`
  const days = Math.floor(diff / 86400)
  if (days === 1) return 'hace 1 dia'
  if (days < 30) return `hace ${days} dias`
  return fmtDate(v)
}

/* ===== Utilidades numericas ===== */

export function fmtBytes(bytes) {
  const b = Number(bytes || 0)
  if (!b) return '—'
  const units = ['B', 'KB', 'MB', 'GB']
  let i = 0
  let n = b
  while (n >= 1024 && i < units.length - 1) { n /= 1024; i++ }
  return `${n.toFixed(i === 0 ? 0 : 1)} ${units[i]}`
}

export function pct(val, total) {
  return total ? Math.round((val / total) * 100) : 0
}

/* ===== Iniciales de nombre ===== */

export function initials(name) {
  if (!name) return '?'
  const p = name.trim().split(/\s+/)
  return p.length === 1 ? p[0][0].toUpperCase() : (p[0][0] + p[p.length - 1][0]).toUpperCase()
}

/* ===== Estado badges por color ===== */

const _estadoBadgeMap = {
  gray: 'bg-gray-100 text-gray-800 ring-gray-200',
  slate: 'bg-slate-100 text-slate-800 ring-slate-200',
  blue: 'bg-blue-100 text-blue-800 ring-blue-200',
  indigo: 'bg-indigo-100 text-indigo-800 ring-indigo-200',
  cyan: 'bg-cyan-100 text-cyan-800 ring-cyan-200',
  emerald: 'bg-emerald-100 text-emerald-800 ring-emerald-200',
  green: 'bg-green-100 text-green-800 ring-green-200',
  amber: 'bg-amber-100 text-amber-900 ring-amber-200',
  orange: 'bg-orange-100 text-orange-900 ring-orange-200',
  red: 'bg-red-100 text-red-800 ring-red-200',
  rose: 'bg-rose-100 text-rose-800 ring-rose-200',
  purple: 'bg-purple-100 text-purple-800 ring-purple-200',
}

const _estadoBorderMap = {
  gray: 'border-l-gray-400',
  blue: 'border-l-blue-500',
  indigo: 'border-l-indigo-500',
  amber: 'border-l-amber-500',
  green: 'border-l-green-500',
  red: 'border-l-red-500',
}

const _estadoDotMap = {
  gray: 'bg-gray-400',
  blue: 'bg-blue-500',
  indigo: 'bg-indigo-500',
  amber: 'bg-amber-500',
  green: 'bg-green-500',
  red: 'bg-red-500',
}

export function estadoBadgeClass(color) {
  return _estadoBadgeMap[(color || '').toLowerCase()] || 'bg-slate-100 text-slate-800 ring-slate-200'
}

const _barColorMap = {
  gray: 'bg-gray-400', slate: 'bg-slate-400', blue: 'bg-blue-500',
  indigo: 'bg-indigo-500', cyan: 'bg-cyan-500', emerald: 'bg-emerald-500',
  green: 'bg-green-500', amber: 'bg-amber-500', orange: 'bg-orange-500',
  red: 'bg-red-500', rose: 'bg-rose-500', purple: 'bg-purple-500',
}

const _barBgMap = {
  gray: 'bg-gray-100 ring-gray-200', slate: 'bg-slate-100 ring-slate-200',
  blue: 'bg-blue-50 ring-blue-200', indigo: 'bg-indigo-50 ring-indigo-200',
  cyan: 'bg-cyan-50 ring-cyan-200', emerald: 'bg-emerald-50 ring-emerald-200',
  green: 'bg-green-50 ring-green-200', amber: 'bg-amber-50 ring-amber-200',
  orange: 'bg-orange-50 ring-orange-200', red: 'bg-red-50 ring-red-200',
  rose: 'bg-rose-50 ring-rose-200', purple: 'bg-purple-50 ring-purple-200',
}

export function barColorClass(color) {
  return _barColorMap[(color || '').toLowerCase()] || 'bg-slate-500'
}

export function barBgClass(color) {
  return _barBgMap[(color || '').toLowerCase()] || 'bg-slate-50 ring-slate-200'
}

export function estadoBorderClass(color) {
  return _estadoBorderMap[(color || '').toLowerCase()] || 'border-l-slate-400'
}

export function estadoDotColor(color) {
  return _estadoDotMap[(color || '').toLowerCase()] || 'bg-slate-400'
}

/* ===== Acciones — etiquetas y colores ===== */

export const actionLabels = {
  'expedientes.crear': 'Expediente creado',
  'expedientes.actualizar': 'Datos actualizados',
  'expedientes.cambiar_estado': 'Cambio de estado',
  'expedientes.eliminar': 'Expediente eliminado',
  'documentos.subir': 'Documento subido',
  'documentos.versionar': 'Nueva version',
  'documentos.descargar': 'Documento descargado',
  'documentos.eliminar_version': 'Version eliminada',
  'evaluaciones.crear': 'Evaluacion iniciada',
  'evaluaciones.cerrar': 'Evaluacion cerrada',
  'observaciones.crear': 'Observacion creada',
  'observaciones.actualizar': 'Observacion actualizada',
  'observaciones.subsanar': 'Observacion subsanada',
  'observaciones.cerrar': 'Observacion cerrada',
  'armados.generar': 'Armado PDF generado',
  'armados.descargar': 'Armado descargado',
  'armados.eliminar': 'Armado eliminado',
  'validaciones.aprobar': 'Aprobado',
  'validaciones.rechazar': 'Rechazado',
  'validaciones.revertir': 'Validacion revertida',
  'analistas.asignar': 'Analista asignado',
  'analistas.completar': 'Tarea completada',
  'analistas.revocar': 'Analista revocado',
  'analistas.decision_final': 'Decision final',
  'expediente.creado': 'Expediente creado',
  'documento.version_subida': 'Nueva version',
  'evaluacion.creada': 'Evaluacion iniciada',
  'evaluacion.cerrada': 'Evaluacion cerrada',
  'armado.generado': 'Armado PDF generado',
  'validacion.registrada': 'Validacion registrada',
}

export function getActionLabel(accion) {
  return actionLabels[accion] ?? (accion || '').replace(/[._]/g, ' ').replace(/\b\w/g, l => l.toUpperCase())
}

export function actionColor(accion) {
  if (!accion) return 'bg-slate-400'
  if (accion.includes('crear') || accion.includes('creado')) return 'bg-green-500'
  if (accion.includes('actualizar')) return 'bg-blue-500'
  if (accion.includes('eliminar')) return 'bg-red-500'
  if (accion.includes('estado')) return 'bg-indigo-500'
  if (accion.includes('subir') || accion.includes('version')) return 'bg-cyan-500'
  if (accion.includes('observacion') || accion.includes('subsanar')) return 'bg-amber-500'
  if (accion.includes('evalua')) return 'bg-purple-500'
  if (accion.includes('armado') || accion.includes('generar')) return 'bg-orange-500'
  if (accion.includes('aprobar') || accion.includes('registrada')) return 'bg-emerald-500'
  if (accion.includes('rechazar')) return 'bg-rose-500'
  if (accion.includes('analista') || accion.includes('decision')) return 'bg-violet-500'
  if (accion.includes('descargar') || accion.includes('revertir')) return 'bg-indigo-500'
  return 'bg-slate-400'
}

/* ===== Categorias de acciones ===== */

export function getCategoriaFromAccion(accion) {
  if (!accion) return 'otros'
  if (accion.match(/^(documentos?\.|documento\.)/)) return 'documentos'
  if (accion.match(/^(evaluaciones?\.|evaluacion\.|observaciones?\.)/)) return 'evaluaciones'
  if (accion.match(/^(armados?\.|armado\.)/)) return 'armados'
  if (accion.match(/^(validaciones?\.|validacion\.)/)) return 'validaciones'
  if (accion.match(/^analistas\./)) return 'analistas'
  if (accion.match(/^(expedientes?\.|expediente\.)/)) return 'expedientes'
  return 'otros'
}

export const catColors = {
  expedientes: { bg: 'bg-slate-100', text: 'text-slate-700', dot: 'bg-slate-500', ring: 'ring-slate-200' },
  documentos: { bg: 'bg-sky-50', text: 'text-sky-700', dot: 'bg-sky-500', ring: 'ring-sky-200' },
  evaluaciones: { bg: 'bg-purple-50', text: 'text-purple-700', dot: 'bg-purple-500', ring: 'ring-purple-200' },
  armados: { bg: 'bg-orange-50', text: 'text-orange-700', dot: 'bg-orange-500', ring: 'ring-orange-200' },
  validaciones: { bg: 'bg-emerald-50', text: 'text-emerald-700', dot: 'bg-emerald-500', ring: 'ring-emerald-200' },
  analistas: { bg: 'bg-violet-50', text: 'text-violet-700', dot: 'bg-violet-500', ring: 'ring-violet-200' },
  otros: { bg: 'bg-gray-50', text: 'text-gray-700', dot: 'bg-gray-400', ring: 'ring-gray-200' },
}

export function getCatColor(accion) {
  return catColors[getCategoriaFromAccion(accion)] ?? catColors.otros
}

/* ===== Analista badges ===== */

export function analistaEstadoBadge(estado) {
  if (estado === 'COMPLETADO') return { text: 'Completado', cls: 'bg-emerald-100 text-emerald-800 ring-emerald-200' }
  if (estado === 'EN_PROGRESO') return { text: 'En progreso', cls: 'bg-blue-100 text-blue-800 ring-blue-200' }
  return { text: 'Pendiente', cls: 'bg-amber-100 text-amber-900 ring-amber-200' }
}

/* ===== Evaluacion badges ===== */

export function evaluacionEstadoBadge(estado) {
  if (!estado) return { text: '—', variant: 'soft' }
  return estado.toUpperCase() === 'ABIERTA' ? { text: 'ABIERTA', variant: 'info' } : { text: 'CERRADA', variant: 'soft' }
}

/* ===== Validacion badges ===== */

export function validacionBadge(estado) {
  if (estado === 'APROBADO') return { text: 'APROBADO', variant: 'success' }
  if (estado === 'RECHAZADO') return { text: 'RECHAZADO', variant: 'danger' }
  return { text: 'PENDIENTE', variant: 'soft' }
}

/* ===== Modulo analista ===== */

export const moduloColors = {
  DOCUMENTOS: { bg: 'bg-sky-50', text: 'text-sky-700', ring: 'ring-sky-200', icon: 'text-sky-600' },
  EVALUACION: { bg: 'bg-purple-50', text: 'text-purple-700', ring: 'ring-purple-200', icon: 'text-purple-600' },
  ARMADO: { bg: 'bg-orange-50', text: 'text-orange-700', ring: 'ring-orange-200', icon: 'text-orange-600' },
  VALIDACION: { bg: 'bg-emerald-50', text: 'text-emerald-700', ring: 'ring-emerald-200', icon: 'text-emerald-600' },
}

export function moduloColor(k) {
  return moduloColors[k] || moduloColors.DOCUMENTOS
}

export const moduloIcons = {
  DOCUMENTOS: 'document',
  EVALUACION: 'check',
  ARMADO: 'folderOpen',
  VALIDACION: 'shield',
}

export function moduloIcon(k) {
  return moduloIcons[k] || moduloIcons.DOCUMENTOS
}

/* ===== Format audit data ===== */

export function formatAuditData(data) {
  if (!data || typeof data !== 'object') return []
  const skip = ['expediente_id', 'id', 'user_id', 'actor_id']
  return Object.entries(data)
    .filter(([k, v]) => !skip.includes(k) && v !== null && v !== undefined && v !== '' && typeof v !== 'object')
    .map(([k, v]) => ({ label: k.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()), value: String(v) }))
}
