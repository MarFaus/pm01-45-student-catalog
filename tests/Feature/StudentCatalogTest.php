<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_catalog_shows_hint(): void
    {
        $this->get('/students')->assertOk()->assertSee('Каталог студентов')->assertSee('Студентов пока нет');
    }

    public function test_catalog_lists_students(): void
    {
        Student::factory()->create(['full_name' => 'Алия Иванова', 'group_name' => 'ИС-22']);

        $this->get('/students')->assertSee('Алия Иванова')->assertSee('ИС-22');
    }

    public function test_student_can_be_added(): void
    {
        $this->post('/students', ['full_name' => 'Данияр Сеитов', 'group_name' => 'ИС-23', 'email' => 'daniyar@example.com'])
            ->assertRedirect('/students')
            ->assertSessionHas('success', 'Студент добавлен');

        $this->assertDatabaseHas('students', ['email' => 'daniyar@example.com']);
    }

    public function test_required_fields_are_checked(): void
    {
        $this->post('/students', [])->assertSessionHasErrors(['full_name', 'group_name', 'email']);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_email_must_be_unique_and_group_short(): void
    {
        Student::factory()->create(['email' => 'same@example.com']);

        $this->post('/students', ['full_name' => 'Мария', 'group_name' => str_repeat('А', 101), 'email' => 'same@example.com'])
            ->assertSessionHasErrors(['group_name', 'email']);
    }

    public function test_create_form_has_csrf_and_fields(): void
    {
        $this->get('/students/create')->assertOk()->assertSee('name="_token"', false)->assertSee('name="email"', false);
    }
}
