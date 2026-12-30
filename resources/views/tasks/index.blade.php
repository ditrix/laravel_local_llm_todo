@extends('layouts.default')

@section('content')


        <h1 class="mb-4">Список задач</h1>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="lead">Управление вашими задачами</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Новая задача</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($tasks->isEmpty())
            <div class="alert alert-info" role="alert">
                Пока нет задач. Создайте первую задачу!
            </div>
        @else
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Название</th>
                        <th scope="col">Описание</th>
                        <th scope="col">Статус</th>
                        <th scope="col" class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <th scope="row">{{ $task->id }}</th>
                            <td>{{ $task->title }}</td>
                            <td class="text-truncate" style="max-width: 200px;">{{ $task->description ?? '-' }}</td>
                            <td>
                                @if($task->is_done)
                                    <span class="badge bg-success">Выполнена</span>
                                @else
                                    <span class="badge bg-secondary">В работе</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-info me-1">Просмотр</a>
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning me-1">Редактировать</a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить эту задачу?')">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Задач пока нет</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif

@endsection
