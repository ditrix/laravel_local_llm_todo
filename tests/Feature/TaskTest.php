<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Тест для проверки страницы списка задач (GET /tasks).
     */
    public function test_index_page_exists(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->get('/tasks');

        $response->assertStatus(200);
        $response->assertViewIs('tasks.index');
        $response->assertViewHas('tasks');
    }

    /**
     * Тест для проверки страницы создания задачи (GET /tasks/create).
     */
    public function test_create_page_exists(): void
    {
        $response = $this->get('/tasks/create');

        $response->assertStatus(200);
        $response->assertViewIs('tasks.create');
    }

    /**
     * Тест для проверки создания задачи (POST /tasks).
     */
    public function test_can_store_task(): void
    {
        $task = Task::factory()->make();

        $response = $this->post('/tasks', [
            'title' => 'New Task',
            'description' => 'Task description',
            'is_done' => false,
        ]);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task',
            'description' => 'Task description',
            'is_done' => false,
        ]);
    }

    /**
     * Тест для проверки страницы просмотра задачи (GET /tasks/{id}).
     */
    public function test_show_page_exists(): void
    {
        $task = Task::factory()->create();

        $response = $this->get('/tasks/' . $task->id);

        $response->assertStatus(200);
        $response->assertViewIs('tasks.show');
    }

    /**
     * Тест для проверки страницы редактирования задачи (GET /tasks/{id}/edit).
     */
    public function test_edit_page_exists(): void
    {
        $task = Task::factory()->create(['title' => 'Original Title']);

        $response = $this->get('/tasks/' . $task->id . '/edit');

        $response->assertStatus(200);
        $response->assertViewIs('tasks.edit');
        $response->assertViewHas('task', function ($task) {
            return $task->title === 'Original Title';
        });
    }

    /**
     * Тест для проверки обновления задачи (PUT/PATCH /tasks/{id}).
     */
    public function test_can_update_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Original Title',
            'description' => 'Original description',
            'is_done' => false,
        ]);

        $response = $this->put('/tasks/' . $task->id, [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'is_done' => true,
        ]);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'is_done' => true,
        ]);
    }

    /**
     * Тест для проверки удаления задачи (DELETE /tasks/{id}).
     */
    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create(['title' => 'To Delete']);

        $response = $this->delete('/tasks/' . $task->id);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}