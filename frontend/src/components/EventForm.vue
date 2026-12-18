<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  event: { type: Object, default: null },
  saving: { type: Boolean, default: false },
  errors: { type: Object, default: () => ({}) },
  requestError: { type: String, default: '' },
})
const emit = defineEmits(['save', 'cancel'])

const emptyForm = () => ({
  title: '', description: '', event_date: '', start_time: '10:00', end_time: '18:00',
  location: '', theme: '', clothing_suggestion: '', capacity: 100,
})
const form = reactive(emptyForm())

watch(() => props.event, (event) => {
  Object.assign(form, event ? {
    ...emptyForm(),
    ...event,
    event_date: String(event.event_date).slice(0, 10),
    start_time: String(event.start_time).slice(0, 5),
    end_time: String(event.end_time).slice(0, 5),
  } : emptyForm())
}, { immediate: true })

function fieldError(name) {
  return props.errors[name]?.[0] || ''
}

function submit() {
  const payload = {
    ...form,
    capacity: form.capacity === '' || form.capacity === null ? null : Number(form.capacity),
  }
  emit('save', payload)
}
</script>

<template>
  <form class="event-form" novalidate @submit.prevent="submit">
    <p v-if="requestError" class="error-banner" role="alert">{{ requestError }}</p>
    <label for="event-title">Título del evento
      <input id="event-title" v-model.trim="form.title" required minlength="3" maxlength="150" :aria-invalid="!!fieldError('title')" :aria-describedby="fieldError('title') ? 'error-title' : undefined">
      <small v-if="fieldError('title')" id="error-title" class="field-error" role="alert">{{ fieldError('title') }}</small>
    </label>
    <label for="event-description">Descripción
      <textarea id="event-description" v-model.trim="form.description" required minlength="10" maxlength="2000" rows="3" :aria-invalid="!!fieldError('description')" :aria-describedby="fieldError('description') ? 'error-description' : undefined"></textarea>
      <small v-if="fieldError('description')" id="error-description" class="field-error" role="alert">{{ fieldError('description') }}</small>
    </label>
    <div class="form-grid">
      <label for="event-date">Fecha
        <input id="event-date" v-model="form.event_date" type="date" required :aria-invalid="!!fieldError('event_date')" :aria-describedby="fieldError('event_date') ? 'error-event-date' : undefined">
        <small v-if="fieldError('event_date')" id="error-event-date" class="field-error" role="alert">{{ fieldError('event_date') }}</small>
      </label>
      <label for="event-capacity">Capacidad
        <input id="event-capacity" v-model="form.capacity" type="number" min="1" max="100000" :aria-invalid="!!fieldError('capacity')" :aria-describedby="fieldError('capacity') ? 'error-capacity' : undefined">
        <small v-if="fieldError('capacity')" id="error-capacity" class="field-error" role="alert">{{ fieldError('capacity') }}</small>
      </label>
      <label for="event-start">Hora de inicio
        <input id="event-start" v-model="form.start_time" type="time" required :aria-invalid="!!fieldError('start_time')" :aria-describedby="fieldError('start_time') ? 'error-start-time' : undefined">
        <small v-if="fieldError('start_time')" id="error-start-time" class="field-error" role="alert">{{ fieldError('start_time') }}</small>
      </label>
      <label for="event-end">Hora de cierre
        <input id="event-end" v-model="form.end_time" type="time" required :aria-invalid="!!fieldError('end_time')" :aria-describedby="fieldError('end_time') ? 'error-end-time' : undefined">
        <small v-if="fieldError('end_time')" id="error-end-time" class="field-error" role="alert">{{ fieldError('end_time') }}</small>
      </label>
    </div>
    <label for="event-location">Lugar
      <input id="event-location" v-model.trim="form.location" required minlength="3" maxlength="180" :aria-invalid="!!fieldError('location')" :aria-describedby="fieldError('location') ? 'error-location' : undefined">
      <small v-if="fieldError('location')" id="error-location" class="field-error" role="alert">{{ fieldError('location') }}</small>
    </label>
    <label for="event-theme">Temática
      <input id="event-theme" v-model.trim="form.theme" required minlength="3" maxlength="180" placeholder="Mercado, música, recreación histórica…" :aria-invalid="!!fieldError('theme')" :aria-describedby="fieldError('theme') ? 'error-theme' : undefined">
      <small v-if="fieldError('theme')" id="error-theme" class="field-error" role="alert">{{ fieldError('theme') }}</small>
    </label>
    <label for="event-clothing">Vestimenta sugerida
      <input id="event-clothing" v-model.trim="form.clothing_suggestion" maxlength="300" :aria-invalid="!!fieldError('clothing_suggestion')" :aria-describedby="fieldError('clothing_suggestion') ? 'error-clothing' : undefined">
      <small v-if="fieldError('clothing_suggestion')" id="error-clothing" class="field-error" role="alert">{{ fieldError('clothing_suggestion') }}</small>
    </label>
    <div class="form-actions">
      <button type="button" class="button button-outline" :disabled="saving" @click="emit('cancel')">Cancelar</button>
      <button class="button" type="submit" :disabled="saving">
        {{ saving ? 'Guardando…' : (event ? 'Guardar cambios' : 'Publicar evento') }}
      </button>
    </div>
  </form>
</template>
