<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CRUDTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_students_index()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/students');

        $response->assertStatus(200);
        $response->assertSee('Daftar Mahasiswa');
    }

    public function test_user_can_create_student()
    {
        $user = User::factory()->create();
        Storage::fake('public');

        $photo = UploadedFile::fake()->image('student.jpg');

        $response = $this->actingAs($user)->post('/students', [
            'nim' => '123456789',
            'name' => 'John Doe',
            'major' => 'Computer Science',
            'place_of_birth' => 'New York',
            'date_of_birth' => '2000-01-01',
            'phone' => '08123456789',
            'email' => 'john@example.com',
            'address' => '123 Main St',
            'photo' => $photo,
        ]);

        $response->assertRedirect('/students');
        $this->assertDatabaseHas('students', [
            'nim' => '123456789',
            'email' => 'john@example.com',
        ]);

        // Assert photo was stored
        $student = Student::first();
        Storage::disk('public')->assertExists($student->photo);
    }

    public function test_user_can_update_student()
    {
        $user = User::factory()->create();
        $student = Student::create([
            'nim' => '123456789',
            'name' => 'John Doe',
            'major' => 'CS',
            'email' => 'john@example.com',
        ]);

        $response = $this->actingAs($user)->put("/students/{$student->id}", [
            'nim' => '123456789',
            'name' => 'Jane Doe',
            'major' => 'CS',
            'email' => 'jane@example.com',
        ]);

        $response->assertRedirect('/students');
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ]);
    }

    public function test_user_can_delete_student()
    {
        $user = User::factory()->create();
        $student = Student::create([
            'nim' => '123456789',
            'name' => 'John Doe',
            'major' => 'CS',
            'email' => 'john@example.com',
        ]);

        $response = $this->actingAs($user)->delete("/students/{$student->id}");

        $response->assertRedirect('/students');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_validation_works()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/students', [
            'nim' => '', // Empty
        ]);

        $response->assertSessionHasErrors('nim');
    }
}
