<?php

namespace Tests\Feature;

use App\Models\Estudiante;
use Tests\TestCase;

class EstudianteValidationTest extends TestCase
{
    public function test_validation_errors_are_displayed_and_input_is_preserved(): void
    {
        $response = $this->from(route('estudiantes.create'))
            ->post(route('estudiantes.store'), [
                'nombre' => 'Ana',
                'apellido' => '',
                'email' => '',
                'carrera' => '',
                'ciclo' => '',
            ]);

        $response->assertRedirect(route('estudiantes.create'));
        $response->assertSessionHasErrors(['apellido', 'email', 'carrera', 'ciclo']);
        $response->assertSessionHas('_old_input.nombre', 'Ana');

        $this->get(route('estudiantes.create'))
            ->assertOk()
            ->assertSeeText('Escribe los apellidos.')
            ->assertSee('value="Ana"', false);
    }

    public function test_phone_field_is_present_and_shown_in_student_details(): void
    {
        $estudiante = Estudiante::factory()->create([
            'nombre' => 'Luis',
            'apellido' => 'Pérez',
            'telefono' => '987654321',
        ]);

        $this->get(route('estudiantes.create'))
            ->assertOk()
            ->assertSee('name="telefono"', false)
            ->assertSee('name="carrera"', false)
            ->assertSee('Diseño y Programación Web', false)
            ->assertSee('Contabilidad', false)
            ->assertSee('Prótesis Dental', false);

        $this->get(route('estudiantes.show', $estudiante))
            ->assertOk()
            ->assertSee('987654321');
    }
}
