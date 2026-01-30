<div class="task-list-component">
    @if($tasks->isEmpty())
        <div class="alert alert-info">
            Задачи отсутствуют. Создайте первую задачу!
        </div>
    @else
        <div class="list-group">
            @foreach($tasks as $task)
                <div class="list-group-item task-item {{ $task->completed ? 'list-group-item-success' : '' }}"
                     data-task-id="{{ $task->id }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="task-content">
                            <h5 class="mb-1 {{ $task->completed ? 'text-decoration-line-through' : '' }}">
                                {{ $task->title }}
                            </h5>
                            @if($task->description)
                                <p class="mb-1 text-muted">{{ $task->description }}</p>
                            @endif
                            <small class="text-muted">
                                Дедлайн: {{ $task->deadline->format('d.m.Y H:i') }}
                            </small>
                        </div>
                        <div class="task-actions">
                            @if($task->completed)
                                <button class="btn btn-sm btn-warning btn-reopen"
                                        onclick="reopenTask({{ $task->id }})">
                                    Вернуть в работу
                                </button>
                            @else
                                <button class="btn btn-sm btn-success btn-complete"
                                        onclick="completeTask({{ $task->id }})">
                                    Выполнено
                                </button>
                            @endif
                            <button class="btn btn-sm btn-primary btn-edit"
                                    onclick="editTask({{ $task->id }})">
                                Редактировать
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete"
                                    onclick="deleteTask({{ $task->id }})">
                                Удалить
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
