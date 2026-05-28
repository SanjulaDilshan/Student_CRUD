<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_page_loads_successfully(): void
    {
        $student = Student::create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'course' => 'Laravel',
        ]);

        $this->get(route('students.edit', $student))
            ->assertStatus(200);
    }
}
