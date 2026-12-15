<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Task;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_page_can_be_accessed(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertStatus(200);
    }

    public function test_task_can_be_created(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Estudar Laravel',
            'description' => 'Estudar testes automatizados',
            'due_date' => '2026-12-20',
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Estudar Laravel',
            'status' => 'pending',
        ]);
    }

    public function test_task_title_is_required(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => '',
            'description' => 'Descrição da tarefa',
            'status' => 'pending',
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::create([
            'title' => 'Tarefa antiga',
            'status' => 'pending',
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Tarefa atualizada',
            'description' => 'Nova descrição',
            'status' => 'completed',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Tarefa atualizada',
            'status' => 'completed',
        ]);
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::create([
            'title' => 'Tarefa para excluir',
            'status' => 'pending',
        ]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}