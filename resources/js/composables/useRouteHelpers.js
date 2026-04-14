/**
 * Wrappers defensivos sobre Ziggy para evitar errores cuando una ruta
 * aun no esta declarada (por ejemplo durante SSR, tests o cuando se
 * renderiza un componente que depende de permisos faltantes).
 */
export function hasRoute(name) {
  try { return route().has(name) }
  catch { return true }
}

export function routeSafe(name, params = undefined) {
  if (!name || !hasRoute(name)) return '#'
  try { return route(name, params) }
  catch { return '#' }
}

export function currentRoute(pattern) {
  try { return route().current(pattern) }
  catch { return false }
}
