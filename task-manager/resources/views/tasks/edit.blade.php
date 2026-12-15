
@extends('layouts.app')

@section('title', 'Editar tarefa')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <h2 class="fw-bold">Editar tarefa</h2>
                <p class="text-muted">Atualize os dados da atividade.</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form
                        action="{{ route('tasks.update', $task) }}"
                        method="POST"
                    >

                        @method('PUT')

                        @include('tasks._form', [
                            'submitLabel' => 'Salvar alterações'
                        ])

                    </form>

                </div>
            </div>

        </div>
    </div>

@endsection
