<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nombre' => 'Administración de prueba',
            'correo' => 'admin@test.local',
            'contrasena' => 'Password123',
            'rol' => 'admin',
        ]);

        $this->token = 'test-token-' . bin2hex(random_bytes(8));
        ApiToken::create([
            'usuario_id' => $this->admin->id,
            'hash_token' => hash('sha256', $this->token),
            'nombre' => 'tests',
        ]);
    }

    private function auth(): array
    {
        return ['Authorization' => 'Bearer ' . $this->token];
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Jornada Medieval: mercado, música y oficios',
            'description' => 'Jornada cultural con mercado artesanal, música y oficios tradicionales.',
            'event_date' => '2027-01-16',
            'start_time' => '10:00',
            'end_time' => '18:00',
            'location' => 'Plaza del Encuentro (lugar ficticio)',
            'theme' => 'Mercado medieval, música, relatos y oficios',
            'clothing_suggestion' => 'Vestimenta medieval opcional',
            'capacity' => 120,
        ], $overrides);
    }

    public function test_it_lists_events_and_active_registration_count(): void
    {
        $event = Event::factory()->create();
        Registration::create([
            'evento_id' => $event->id, 'nombre_asistente' => 'Ana Pérez',
            'correo_asistente' => 'ana@example.test', 'estado' => 'confirmed',
        ]);
        Registration::create([
            'evento_id' => $event->id, 'nombre_asistente' => 'Luis Rojas',
            'correo_asistente' => 'luis@example.test', 'estado' => 'cancelled',
        ]);

        $this->getJson('/api/events')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.registrations_count', 1);
    }

    public function test_it_shows_one_event(): void
    {
        $event = Event::factory()->create();
        $this->getJson("/api/events/{$event->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $event->id);
    }

    public function test_it_requires_a_session_to_create_an_event(): void
    {
        $this->postJson('/api/events', $this->validPayload())->assertUnauthorized();
    }

    public function test_it_creates_an_event_with_http_201(): void
    {
        $payload = $this->validPayload();
        $this->postJson('/api/events', $payload, $this->auth())
            ->assertCreated()
            ->assertJsonPath('data.title', $payload['title']);

        $this->assertDatabaseHas('eventos', [
            'titulo' => $payload['title'],
            'usuario_id' => $this->admin->id,
        ]);
    }

    public function test_it_partially_updates_an_event_with_http_200(): void
    {
        $event = Event::factory()->create(['usuario_id' => $this->admin->id]);

        $this->patchJson("/api/events/{$event->id}", [
            'location' => 'Patio del Castillo',
        ], $this->auth())
            ->assertOk()
            ->assertJsonPath('data.location', 'Patio del Castillo');
    }

    public function test_it_rejects_an_invalid_event_without_creating_it(): void
    {
        $this->postJson('/api/events', [
            'title' => '', 'description' => '', 'event_date' => 'fecha-invalida',
            'start_time' => '25:90', 'end_time' => '08:00', 'location' => '', 'theme' => '',
        ], $this->auth())
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'description', 'event_date', 'start_time', 'end_time', 'location', 'theme']);

        $this->assertDatabaseCount('eventos', 0);
    }

    public function test_patch_rejects_closing_time_before_existing_start_time(): void
    {
        $event = Event::factory()->create([
            'usuario_id' => $this->admin->id,
            'hora_inicio' => '10:00',
            'hora_fin' => '18:00',
        ]);

        $this->patchJson("/api/events/{$event->id}", ['end_time' => '09:00'], $this->auth())
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['end_time']);
    }

    public function test_it_deletes_an_event_and_its_registrations(): void
    {
        $event = Event::factory()->create(['usuario_id' => $this->admin->id]);
        $registration = Registration::create([
            'evento_id' => $event->id, 'nombre_asistente' => 'Ana Pérez',
            'correo_asistente' => 'ana@example.test', 'estado' => 'confirmed',
        ]);

        $this->deleteJson("/api/events/{$event->id}", [], $this->auth())
            ->assertOk()
            ->assertJsonPath('message', 'Evento eliminado correctamente.');

        $this->assertDatabaseMissing('eventos', ['id' => $event->id]);
        $this->assertDatabaseMissing('inscripciones', ['id' => $registration->id]);
    }

    public function test_missing_event_returns_404(): void
    {
        $this->getJson('/api/events/999999')->assertNotFound();
        $this->patchJson('/api/events/999999', ['title' => 'Evento actualizado'], $this->auth())->assertNotFound();
        $this->deleteJson('/api/events/999999', [], $this->auth())->assertNotFound();
    }

    public function test_attendee_cannot_create_an_event(): void
    {
        $attendee = User::create([
            'nombre' => 'Visitante', 'correo' => 'visitor@test.local',
            'contrasena' => 'Password123', 'rol' => 'attendee',
        ]);
        $plainToken = 'visitor-token';
        ApiToken::create([
            'usuario_id' => $attendee->id,
            'hash_token' => hash('sha256', $plainToken),
            'nombre' => 'tests',
        ]);

        $this->postJson('/api/events', $this->validPayload(), [
            'Authorization' => 'Bearer ' . $plainToken,
        ])->assertForbidden();
    }

    public function test_public_registration_is_saved_and_duplicate_is_rejected(): void
    {
        $event = Event::factory()->create(['capacidad' => 2]);
        $payload = [
            'attendee_name' => 'Ana Pérez',
            'attendee_email' => 'ana@example.test',
            'phone' => '70000000',
        ];

        $this->postJson("/api/events/{$event->id}/registrations", $payload)->assertCreated();
        $this->postJson("/api/events/{$event->id}/registrations", $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['attendee_email']);
        $this->assertDatabaseCount('inscripciones', 1);
    }

    public function test_cancelled_registration_does_not_take_capacity_and_can_be_reactivated(): void
    {
        $event = Event::factory()->create(['capacidad' => 1]);
        $registration = Registration::create([
            'evento_id' => $event->id,
            'nombre_asistente' => 'Ana Pérez',
            'correo_asistente' => 'ana@example.test',
            'estado' => 'cancelled',
        ]);

        $this->postJson("/api/events/{$event->id}/registrations", [
            'attendee_name' => 'Ana Pérez',
            'attendee_email' => 'ana@example.test',
        ])->assertOk()->assertJsonPath('data.status', 'confirmed');

        $this->assertDatabaseCount('inscripciones', 1);
        $this->assertDatabaseHas('inscripciones', ['id' => $registration->id, 'estado' => 'confirmed']);
    }


    public function test_organizer_cannot_edit_another_organizers_event(): void
    {
        $organizer = User::create([
            'nombre' => 'Organizador', 'correo' => 'organizer@test.local',
            'contrasena' => 'Password123', 'rol' => 'organizer',
        ]);
        $plainToken = 'organizer-token';
        ApiToken::create([
            'usuario_id' => $organizer->id,
            'hash_token' => hash('sha256', $plainToken),
            'nombre' => 'tests',
        ]);
        $event = Event::factory()->create(['usuario_id' => $this->admin->id]);

        $this->patchJson("/api/events/{$event->id}", ['location' => 'Otro lugar'], [
            'Authorization' => 'Bearer ' . $plainToken,
        ])->assertForbidden();
    }

    public function test_event_capacity_cannot_be_lowered_below_active_registrations(): void
    {
        $event = Event::factory()->create(['usuario_id' => $this->admin->id, 'capacidad' => 5]);
        Registration::create([
            'evento_id' => $event->id, 'nombre_asistente' => 'Ana Pérez',
            'correo_asistente' => 'ana@example.test', 'estado' => 'confirmed',
        ]);
        Registration::create([
            'evento_id' => $event->id, 'nombre_asistente' => 'Luis Rojas',
            'correo_asistente' => 'luis@example.test', 'estado' => 'confirmed',
        ]);

        $this->patchJson("/api/events/{$event->id}", ['capacity' => 1], $this->auth())
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['capacity']);
    }

    public function test_signed_in_attendee_registration_appears_in_my_registrations(): void
    {
        $attendee = User::create([
            'nombre' => 'Visitante', 'correo' => 'attendee@test.local',
            'contrasena' => 'Password123', 'rol' => 'attendee',
        ]);
        $plainToken = 'attendee-token';
        ApiToken::create([
            'usuario_id' => $attendee->id,
            'hash_token' => hash('sha256', $plainToken),
            'nombre' => 'tests',
        ]);
        $event = Event::factory()->create();

        $this->postJson("/api/events/{$event->id}/registrations", [
            'attendee_name' => 'Visitante', 'attendee_email' => 'attendee@test.local',
        ], ['Authorization' => 'Bearer ' . $plainToken])->assertCreated();

        $this->getJson('/api/registrations/mine', [
            'Authorization' => 'Bearer ' . $plainToken,
        ])->assertOk()->assertJsonPath('data.0.event.id', $event->id);
    }

    public function test_registration_is_rejected_when_capacity_is_full(): void
    {
        $event = Event::factory()->create(['capacidad' => 1]);
        Registration::create([
            'evento_id' => $event->id,
            'nombre_asistente' => 'Luis Rojas',
            'correo_asistente' => 'luis@example.test',
            'estado' => 'confirmed',
        ]);

        $this->postJson("/api/events/{$event->id}/registrations", [
            'attendee_name' => 'Ana Pérez',
            'attendee_email' => 'ana@example.test',
        ])->assertUnprocessable()->assertJsonValidationErrors(['capacity']);
    }
}
