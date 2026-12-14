const BASE_URL = (import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api').replace(/\/$/, '')

export class ApiError extends Error {
  constructor(message, status, errors = {}) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.errors = errors
  }
}

export function getToken() {
  return localStorage.getItem('cronicas_token')
}

export async function api(path, options = {}) {
  const headers = {
    Accept: 'application/json',
    ...(options.body ? { 'Content-Type': 'application/json' } : {}),
    ...(options.headers || {}),
  }

  if (getToken()) headers.Authorization = `Bearer ${getToken()}`

  let response
  try {
    response = await fetch(`${BASE_URL}${path}`, { ...options, headers })
  } catch {
    throw new ApiError('No se pudo conectar con el servidor. Comprueba que Laravel esté iniciado.', 0)
  }

  const body = await response.json().catch(() => ({}))
  if (!response.ok) {
    const firstValidationMessage = Object.values(body.errors || {}).flat()[0]
    const message = response.status === 422 && body.errors
      ? 'Revisa los campos indicados y vuelve a intentarlo.'
      : (body.message || firstValidationMessage || `La solicitud falló (${response.status}).`)
    throw new ApiError(message, response.status, body.errors || {})
  }

  return body
}

export function saveSession(data) {
  localStorage.setItem('cronicas_token', data.token)
  localStorage.setItem('cronicas_user', JSON.stringify(data.user))
}

export function clearSession() {
  localStorage.removeItem('cronicas_token')
  localStorage.removeItem('cronicas_user')
}
