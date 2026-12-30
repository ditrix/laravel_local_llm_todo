@extends('layouts.default')

@section('content')

<div class="card">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <h3 class="mb-0">{{ $task->is_done ? 'Выполненная' : 'В работе' }} задача</h3>
        <div>
            <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-light me-2">← Назад</a>
            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Редактировать</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <h5 class="card-title mb-3">
            {{ $task->is_done ? '✓' : '' }} {{ $task->title }}
        </h5>

        <p class="card-text mb-3">
            {!! $task->description ?? '-' !!}
        </p>

        <hr>

        <div class="d-flex justify-content-between mt-4">
            @if(!$task->is_done)
                <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_done" value="1">
                    <button type="submit" class="btn btn-success me-2">✅ Отметить выполненной</button>
                </form>
            @else
                <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_done" value="0">
                    <button type="submit" class="btn btn-danger me-2" onclick="return confirm('Отметить как невыполненную?')">❌ Отменить выполнение</button>
                </form>
            @endif

            <a href="{{ route('tasks.destroy', $task->id) }}"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Вы уверены, что хотите удалить эту задачу?')">
                Удалить задачу
            </a>
        </div>
    </div>
</div>

@endsection
