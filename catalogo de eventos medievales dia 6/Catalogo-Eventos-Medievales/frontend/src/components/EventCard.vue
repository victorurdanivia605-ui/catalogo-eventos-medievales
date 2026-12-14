<script setup>
defineProps({ event: { type: Object, required: true } })
defineEmits(['details', 'register'])

const dateLabel = value => new Date(`${value}T12:00:00`).toLocaleDateString('es-BO', {
  day: 'numeric', month: 'long', year: 'numeric',
})
const isFull = event => event.capacity !== null && event.capacity !== undefined && event.registrations_count >= event.capacity
</script>

<template>
  <article class="event-card">
    <div class="card-top"><span class="ribbon">✦ Crónica abierta</span><span class="event-date">{{ dateLabel(event.event_date) }}</span></div>
    <h3>{{ event.title }}</h3>
    <p class="theme">{{ event.theme }}</p>
    <p>{{ event.description }}</p>
    <div class="event-meta">
      <span>⌖ {{ event.location }}</span>
      <span>◷ {{ event.start_time?.slice(0, 5) }} – {{ event.end_time?.slice(0, 5) }}</span>
      <span>♙ {{ event.capacity ? `${event.registrations_count || 0} / ${event.capacity} plazas ocupadas` : 'Aforo abierto' }}</span>
    </div>
    <div class="card-actions">
      <button type="button" class="button button-outline" @click="$emit('details', event)">Leer crónica</button>
      <button type="button" class="button" :disabled="isFull(event)" @click="$emit('register', event)">{{ isFull(event) ? 'Sin plazas' : 'Inscribirme' }}</button>
    </div>
  </article>
</template>
