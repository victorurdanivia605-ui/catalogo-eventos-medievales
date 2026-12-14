<script setup>
import { computed, onMounted, ref } from 'vue'
import EventCard from './components/EventCard.vue'
import EventForm from './components/EventForm.vue'
import { api, clearSession, getToken, saveSession } from './services/api'

function readStoredUser() {
  try { return JSON.parse(localStorage.getItem('cronicas_user') || 'null') } catch { return null }
}

const events = ref([])
const loading = ref(false)
const error = ref('')
const notice = ref('')
const query = ref('')
const theme = ref('')
const user = ref(readStoredUser())
const modal = ref('')
const selected = ref(null)
const editing = ref(null)
const registrations = ref([])
const myRegistrations = ref([])
const eventSaving = ref(false)
const eventErrors = ref({})
const eventRequestError = ref('')
const loginError = ref('')
const registerError = ref('')
const attendeeError = ref('')
const organizerError = ref('')
const login = ref({ email: '', password: '' })
const register = ref({ name: '', email: '', password: '' })
const attendee = ref({ attendee_name: '', attendee_email: '', phone: '' })
const organizer = ref({ name: '', email: '', password: '' })

const isManager = computed(() => user.value && ['admin', 'organizer'].includes(user.value.role))
const visibleEvents = computed(() => events.value)
const managedEvents = computed(() => events.value.filter(event => user.value?.role === 'admin' || event.user_id === user.value?.id))

async function loadEvents() {
  loading.value = true
  error.value = ''
  try {
    const params = new URLSearchParams()
    if (query.value.trim()) params.set('q', query.value.trim())
    if (theme.value) params.set('theme', theme.value)
    const suffix = params.toString()
    const response = await api(`/events${suffix ? `?${suffix}` : ''}`)
    events.value = response.data
  } catch (cause) {
    error.value = cause.message
  } finally {
    loading.value = false
  }
}

function flash(message) {
  notice.value = message
  window.setTimeout(() => { if (notice.value === message) notice.value = '' }, 4500)
}

async function validateStoredSession() {
  if (!getToken()) { user.value = null; return }
  try {
    const response = await api('/auth/me')
    user.value = response.user
    localStorage.setItem('cronicas_user', JSON.stringify(response.user))
  } catch {
    clearSession()
    user.value = null
  }
}

async function signIn() {
  loginError.value = ''
  try {
    const response = await api('/auth/login', { method: 'POST', body: JSON.stringify(login.value) })
    saveSession(response)
    user.value = response.user
    login.value = { email: '', password: '' }
    modal.value = ''
    flash('Bienvenido a la sala del consejo.')
    await loadEvents()
  } catch (cause) { loginError.value = cause.message }
}

async function signUp() {
  registerError.value = ''
  try {
    const response = await api('/auth/register', { method: 'POST', body: JSON.stringify(register.value) })
    saveSession(response)
    user.value = response.user
    register.value = { name: '', email: '', password: '' }
    modal.value = ''
    flash('Tu cuenta de viajero ha sido creada.')
  } catch (cause) { registerError.value = cause.message }
}

async function signOut() {
  try { await api('/auth/logout', { method: 'POST' }) } catch { /* La sesión local se cierra igualmente. */ }
  clearSession()
  user.value = null
  myRegistrations.value = []
  flash('Has cerrado sesión.')
}

function openRegister(event) {
  selected.value = event
  attendee.value = { attendee_name: user.value?.name || '', attendee_email: user.value?.email || '', phone: '' }
  attendeeError.value = ''
  modal.value = 'attend'
}

async function sendRegistration() {
  attendeeError.value = ''
  try {
    await api(`/events/${selected.value.id}/registrations`, { method: 'POST', body: JSON.stringify(attendee.value) })
    modal.value = ''
    flash('Inscripción confirmada. ¡Te esperamos!')
    await loadEvents()
    if (user.value) await loadMyRegistrations()
  } catch (cause) { attendeeError.value = cause.message }
}

function openCreate() {
  editing.value = null
  eventErrors.value = {}
  eventRequestError.value = ''
  modal.value = 'event-form'
}

function openEdit(event) {
  editing.value = { ...event }
  eventErrors.value = {}
  eventRequestError.value = ''
  modal.value = 'event-form'
}

async function saveEvent(payload) {
  eventSaving.value = true
  eventErrors.value = {}
  eventRequestError.value = ''
  try {
    if (editing.value) {
      // La guía solicita PATCH y la API confirma la edición con HTTP 200.
      await api(`/events/${editing.value.id}`, { method: 'PATCH', body: JSON.stringify(payload) })
    } else {
      // La creación debe confirmarse con HTTP 201.
      await api('/events', { method: 'POST', body: JSON.stringify(payload) })
    }
    modal.value = ''
    flash(editing.value ? 'Evento actualizado correctamente.' : 'Evento publicado correctamente.')
    await loadEvents()
  } catch (cause) {
    eventRequestError.value = cause.message
    eventErrors.value = cause.errors || {}
    // No se cierra el formulario ni se reinician sus campos en caso de error 422.
  } finally {
    eventSaving.value = false
  }
}

async function removeEvent(event) {
  if (!window.confirm(`¿Eliminar "${event.title}"? También se eliminarán sus inscripciones.`)) return
  try {
    await api(`/events/${event.id}`, { method: 'DELETE' })
    flash('Evento retirado del catálogo.')
    await loadEvents()
  } catch (cause) { error.value = cause.message }
}

async function showRegistrations(event) {
  selected.value = event
  try {
    registrations.value = (await api(`/events/${event.id}/registrations`)).data
    modal.value = 'registrations'
  } catch (cause) { error.value = cause.message }
}

async function changeRegistrationStatus(registration, nextStatus) {
  const previousStatus = registration.status
  try {
    const response = await api(`/registrations/${registration.id}`, { method: 'PATCH', body: JSON.stringify({ status: nextStatus }) })
    registration.status = response.data.status
    await loadEvents()
  } catch (cause) {
    registration.status = previousStatus
    error.value = cause.message
  }
}

async function createOrganizer() {
  organizerError.value = ''
  try {
    await api('/admin/organizers', { method: 'POST', body: JSON.stringify(organizer.value) })
    organizer.value = { name: '', email: '', password: '' }
    flash('Cuenta de organizador creada.')
  } catch (cause) { organizerError.value = cause.message }
}

async function loadMyRegistrations() {
  try {
    myRegistrations.value = (await api('/registrations/mine')).data
    modal.value = 'my-registrations'
  } catch (cause) { error.value = cause.message }
}

function showDetails(event) {
  selected.value = event
  modal.value = 'details'
}

onMounted(async () => {
  await validateStoredSession()
  await loadEvents()
})
</script>

<template>
  <div class="site-shell">
    <header class="masthead">
      <div class="topline"><span>✦ CRÓNICAS Y ENCUENTROS ✦</span><span>Edición del Reino · Catálogo cultural</span></div>
      <div class="crest">⚜</div>
      <p class="eyebrow">Convocatorias · Ferias · Oficios · Tradición</p>
      <h1>El Reino de los Encuentros</h1>
      <p class="subtitle">Un lugar para descubrir las jornadas que dan vida a la historia.</p>
      <nav class="main-nav" aria-label="Navegación principal">
        <a href="#catalogo">El catálogo</a>
        <a href="#proyecto">Nuestra crónica</a>
        <template v-if="user">
          <span class="user-chip">{{ user.name }} · {{ user.role === 'admin' ? 'Administrador' : user.role === 'organizer' ? 'Organizador' : 'Viajero' }}</span>
          <button v-if="user.role === 'attendee'" class="nav-button" @click="loadMyRegistrations">Mis inscripciones</button>
          <button class="nav-button" @click="signOut">Salir</button>
        </template>
        <template v-else>
          <button class="nav-button" @click="modal = 'login'">Ingresar</button>
          <button class="nav-button nav-gold" @click="modal = 'signup'">Crear cuenta</button>
        </template>
      </nav>
    </header>

    <main>
      <section class="hero">
        <div class="hero-copy">
          <p class="section-kicker">— Una invitación a otra época —</p>
          <h2>Donde cada encuentro<br><em>se convierte en leyenda.</em></h2>
          <p>Explora mercados artesanales, jornadas culturales, música antigua y experiencias inspiradas en la Edad Media.</p>
          <a class="button" href="#catalogo">Explorar convocatorias <span>→</span></a>
        </div>
        <div class="hero-seal"><div class="seal-inner"><span>✦</span><strong>FERIAS<br>Y JORNADAS</strong><small>DEL REINO</small><span>⚜</span></div></div>
      </section>

      <section id="catalogo" class="catalog-section">
        <div class="section-heading">
          <div><p class="section-kicker">— Agenda del reino —</p><h2>Próximas convocatorias</h2></div>
          <span class="count-label">{{ events.length }} {{ events.length === 1 ? 'evento' : 'eventos' }} registrados</span>
        </div>
        <div class="filters">
          <input v-model="query" aria-label="Buscar eventos" placeholder="Buscar por nombre, lugar o temática…" @input="loadEvents">
          <select v-model="theme" aria-label="Filtrar por temática" @change="loadEvents">
            <option value="">Todas las temáticas</option><option value="mercado">Mercados</option><option value="música">Música</option><option value="oficios">Oficios</option><option value="recreación">Recreación histórica</option>
          </select>
          <button class="button button-outline" @click="query = ''; theme = ''; loadEvents()">Limpiar</button>
        </div>
        <p v-if="notice" class="notice" role="status">✦ {{ notice }}</p>
        <p v-if="error" class="error-banner" role="alert">{{ error }} <button aria-label="Cerrar mensaje" @click="error = ''">×</button></p>
        <div v-if="loading" class="empty-state" role="status">Consultando los archivos del reino…</div>
        <div v-else-if="!visibleEvents.length" class="empty-state">No hay convocatorias que coincidan con la búsqueda.</div>
        <div v-else class="event-grid"><EventCard v-for="event in visibleEvents" :key="event.id" :event="event" @details="showDetails" @register="openRegister" /></div>
      </section>

      <section v-if="isManager" class="management-section">
        <div class="section-heading"><div><p class="section-kicker">— Sala del consejo —</p><h2>Administración de eventos</h2></div><button class="button" @click="openCreate">＋ Publicar evento</button></div>
        <p class="management-intro">{{ user.role === 'admin' ? 'Como administrador puedes supervisar y gestionar todas las convocatorias.' : 'Gestiona las convocatorias que has publicado.' }}</p>
        <div class="manage-list">
          <article v-for="event in managedEvents" :key="event.id" class="manage-row">
            <div><strong>{{ event.title }}</strong><small>{{ event.event_date }} · {{ event.registrations_count || 0 }} inscripciones activas</small></div>
            <div class="manage-actions"><button class="text-action" @click="showRegistrations(event)">Inscripciones</button><button class="text-action" @click="openEdit(event)">Editar</button><button class="text-action danger" @click="removeEvent(event)">Eliminar</button></div>
          </article>
          <p v-if="!managedEvents.length" class="empty-state">Todavía no has publicado eventos.</p>
        </div>
        <div v-if="user.role === 'admin'" class="organizer-box">
          <h3>Conferir acceso a un organizador</h3>
          <p v-if="organizerError" class="field-error" role="alert">{{ organizerError }}</p>
          <form class="organizer-form" @submit.prevent="createOrganizer"><input v-model.trim="organizer.name" aria-label="Nombre del organizador" placeholder="Nombre completo" required minlength="2"><input v-model.trim="organizer.email" aria-label="Correo del organizador" type="email" placeholder="Correo electrónico" required><input v-model="organizer.password" aria-label="Contraseña del organizador" type="password" minlength="8" placeholder="Contraseña (mín. 8 caracteres)" required><button class="button">Crear cuenta</button></form>
        </div>
      </section>

      <section id="proyecto" class="about-section">
        <p class="section-kicker">— Sobre estas crónicas —</p><h2>La historia también se encuentra.</h2>
        <p>Este catálogo reúne actividades culturales y recreativas inspiradas en el mundo medieval. Organizadores y visitantes pueden compartir convocatorias, descubrir propuestas y reservar su participación desde un mismo espacio.</p>
        <div class="about-columns"><div><span>Ⅰ</span><h3>Descubrir</h3><p>Encuentra actividades por fecha, lugar y temática.</p></div><div><span>Ⅱ</span><h3>Organizar</h3><p>Publica y administra convocatorias desde la sala del consejo.</p></div><div><span>Ⅲ</span><h3>Participar</h3><p>Inscríbete y recibe confirmación de tu plaza.</p></div></div>
      </section>
    </main>
    <footer><div class="footer-mark">⚜</div><p>CRÓNICAS Y ENCUENTROS</p><small>Catálogo de Eventos Medievales · Proyecto académico</small></footer>
  </div>

  <div v-if="modal" class="modal-backdrop" @click.self="modal = ''">
    <section class="modal-panel" role="dialog" aria-modal="true" :aria-label="modal === 'event-form' ? 'Formulario de evento' : 'Ventana de información'">
      <button class="modal-close" aria-label="Cerrar ventana" @click="modal = ''">×</button>
      <template v-if="modal === 'login'">
        <p class="section-kicker">— Acceso al reino —</p><h2>Ingresar</h2><p v-if="loginError" class="field-error" role="alert">{{ loginError }}</p>
        <form class="stack-form" @submit.prevent="signIn"><label>Correo<input v-model.trim="login.email" type="email" autocomplete="email" required></label><label>Contraseña<input v-model="login.password" type="password" autocomplete="current-password" required></label><button class="button">Entrar</button></form>
        <p class="switch-line">¿Aún no tienes cuenta? <button @click="modal = 'signup'">Crear cuenta</button></p>
      </template>
      <template v-else-if="modal === 'signup'">
        <p class="section-kicker">— Nuevo viajero —</p><h2>Crear cuenta</h2><p v-if="registerError" class="field-error" role="alert">{{ registerError }}</p>
        <form class="stack-form" @submit.prevent="signUp"><label>Nombre<input v-model.trim="register.name" required minlength="2" autocomplete="name"></label><label>Correo<input v-model.trim="register.email" type="email" required autocomplete="email"></label><label>Contraseña<input v-model="register.password" type="password" minlength="8" required autocomplete="new-password"><small>Al menos 8 caracteres, con letras y números.</small></label><button class="button">Registrarme</button></form>
      </template>
      <template v-else-if="modal === 'attend'">
        <p class="section-kicker">— Reserva de plaza —</p><h2>Inscripción</h2><p>Convocatoria: <strong>{{ selected?.title }}</strong></p><p v-if="attendeeError" class="field-error" role="alert">{{ attendeeError }}</p>
        <form class="stack-form" @submit.prevent="sendRegistration"><label>Nombre completo<input v-model.trim="attendee.attendee_name" required minlength="2"></label><label>Correo electrónico<input v-model.trim="attendee.attendee_email" type="email" required></label><label>Teléfono (opcional)<input v-model.trim="attendee.phone" type="tel"></label><button class="button">Confirmar inscripción</button></form>
      </template>
      <template v-else-if="modal === 'event-form'">
        <p class="section-kicker">— Archivo del reino —</p><h2>{{ editing ? 'Editar convocatoria' : 'Publicar convocatoria' }}</h2>
        <EventForm :key="editing?.id || 'new-event'" :event="editing" :saving="eventSaving" :errors="eventErrors" :request-error="eventRequestError" @save="saveEvent" @cancel="modal = ''" />
      </template>
      <template v-else-if="modal === 'details'">
        <p class="section-kicker">— Crónica de la convocatoria —</p><h2>{{ selected?.title }}</h2><p>{{ selected?.description }}</p>
        <dl class="detail-list"><dt>Fecha</dt><dd>{{ selected?.event_date }}</dd><dt>Horario</dt><dd>{{ selected?.start_time?.slice(0, 5) }} – {{ selected?.end_time?.slice(0, 5) }}</dd><dt>Lugar</dt><dd>{{ selected?.location }}</dd><dt>Temática</dt><dd>{{ selected?.theme }}</dd><dt>Vestimenta</dt><dd>{{ selected?.clothing_suggestion || 'Sin indicación especial' }}</dd></dl>
        <button class="button" @click="openRegister(selected)">Inscribirme</button>
      </template>
      <template v-else-if="modal === 'registrations'">
        <p class="section-kicker">— Lista de asistentes —</p><h2>Inscripciones</h2><p>{{ selected?.title }}</p>
        <div v-if="!registrations.length" class="empty-state">Todavía no hay inscripciones.</div>
        <div v-for="registration in registrations" :key="registration.id" class="registration-row"><div><strong>{{ registration.attendee_name }}</strong><small>{{ registration.attendee_email }} · {{ registration.phone || 'Sin teléfono' }}</small></div><select :value="registration.status" aria-label="Estado de inscripción" @change="changeRegistrationStatus(registration, $event.target.value)"><option value="confirmed">Confirmada</option><option value="attended">Asistió</option><option value="cancelled">Cancelada</option></select></div>
      </template>
      <template v-else-if="modal === 'my-registrations'">
        <p class="section-kicker">— Tu libro de convocatorias —</p><h2>Mis inscripciones</h2>
        <div v-if="!myRegistrations.length" class="empty-state">Todavía no tienes inscripciones registradas.</div>
        <article v-for="registration in myRegistrations" :key="registration.id" class="registration-row"><div><strong>{{ registration.event?.title || 'Evento' }}</strong><small>{{ registration.event?.event_date }} · {{ registration.event?.location }}</small></div><span>{{ registration.status === 'confirmed' ? 'Confirmada' : registration.status === 'attended' ? 'Asistió' : 'Cancelada' }}</span></article>
      </template>
    </section>
  </div>
</template>
