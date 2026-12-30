@extends('layouts.default')

@section('content')

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="mb-0">Добавить задачу</h3>
    </div>
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Название задачи *</label>
                <input type="text"
                       class="form-control @error('title') is-danger @enderror"
                       id="title"
                       name="title"
                       value="{{ old('title') }}"
                       required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea class="form-control @error('description') is-danger @enderror"
                          id="description"
                          name="description"
                          rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox"
                       class="form-check-input @error('is_done') is-danger @enderror"
                       id="is_done"
                       name="is_done"
                       value="1" {{ old('is_done') ? 'checked' : '' }}>
                <label class="form-label" for="is_done">Задача выполнена</label>
                @error('is_done')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Отмена</a>
                <button type="submit" class="btn btn-primary">Сохранить</button>
            </div>
        </form>
    </div>
</div>

@endsection
