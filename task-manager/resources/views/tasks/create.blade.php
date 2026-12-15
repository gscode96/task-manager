
@extends('layouts.app')

@section('title', 'Nova tarefa')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <h2 class="fw-bold">Nova tarefa</h2>
                <p class="text-muted">Preencha os dados da atividade.</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form action="{{ route('tasks.store') }}" method="POST">

                        @include('tasks._form', [
                            'submitLabel' => 'Cadastrar tarefa'
                        ])

                    </form>

                </div>
            </div>

        </div>
    </div>

@endsection
