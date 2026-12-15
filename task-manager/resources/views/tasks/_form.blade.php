
@csrf

<div class="mb-3">
    <label for="title" class="form-label">
        Título <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        id="title"
        name="title"
        class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $task->title ?? '') }}"
        maxlength="255"
        required
    >

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Descrição</label>

    <textarea
        id="description"
        name="description"
        class="form-control @error('description') is-invalid @enderror"
        rows="4"
    >{{ old('description', $task->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="due_date" class="form-label">Data prevista</label>

    <input
        type="date"
        id="due_date"
        name="due_date"
        class="form-control @error('due_date') is-invalid @enderror"
        value="{{ old('due_date', isset($task) ? $task->due_date?->format('Y-m-d') : '') }}"
    >

    @error('due_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="status" class="form-label">Status</label>

    <select
        id="status"
        name="status"
        class="form-select @error('status') is-invalid @enderror"
    >
        <option value="pending"
            @selected(old('status', $task->status ?? 'pending') === 'pending')>
            Pendente
        </option>

        <option value="completed"
            @selected(old('status', $task->status ?? 'pending') === 'completed')>
            Concluída
        </option>
    </select>

    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
        Cancelar
    </a>

    <button type="submit" class="btn btn-primary">
        {{ $submitLabel }}
    </button>
</div>
