
@extends('layouts.app')

@section('title', 'Minhas tarefas')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Minhas tarefas</h2>
            <p class="text-muted mb-0">Gerencie suas atividades.</p>
        </div>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            + Nova tarefa
        </a>
    </div>

    {{-- Pesquisa e filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('tasks.index') }}" method="GET">

                <div class="row g-3">

                    <div class="col-md-7">
                        <label class="form-label">Pesquisar</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Buscar por título ou descrição..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">
                            <option value="">Todos</option>

                            <option value="pending"
                                @selected(request('status') === 'pending')>
                                Pendente
                            </option>

                            <option value="completed"
                                @selected(request('status') === 'completed')>
                                Concluída
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button class="btn btn-dark w-100">
                            Buscar
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Listagem --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Título</th>
                            <th>Descrição</th>
                            <th>Data prevista</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($tasks as $task)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $task->title }}
                                </td>

                                <td>
                                    {{ $task->description ?: '-' }}
                                </td>

                                <td>
                                    {{ $task->due_date?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    @if ($task->status === 'completed')
                                        <span class="badge bg-success">
                                            Concluída
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Pendente
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">

                                    <a
                                        href="{{ route('tasks.edit', $task) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('tasks.destroy', $task) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Deseja realmente excluir esta tarefa?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            Excluir
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Nenhuma tarefa encontrada.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if ($tasks->hasPages())
            <div class="card-footer bg-white">
                {{ $tasks->links() }}
            </div>
        @endif

    </div>

@endsection
