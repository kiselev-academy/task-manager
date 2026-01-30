<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Таск-Менеджер</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .task-list {
            max-height: 500px;
            overflow-y: auto;
        }
        .task-item {
            transition: all 0.3s ease;
        }
        .task-item:hover {
            background-color: #f8f9fa;
        }
        .completed-task {
            opacity: 0.7;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Таск-Менеджер</h3>
                </div>
                <div class="card-body">
                    <!-- Форма добавления/редактирования -->
                    <form id="taskForm" class="mb-4">
                        @csrf
                        <input type="hidden" id="taskId">

                        <div class="mb-3">
                            <label for="title" class="form-label">Название задачи *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Описание</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="deadline" class="form-label">Дедлайн *</label>
                            <input type="datetime-local" class="form-control" id="deadline" name="deadline" required>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" class="btn btn-secondary me-md-2" onclick="resetForm()">
                                Отмена
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <span id="submitButtonText">Добавить задачу</span>
                            </button>
                        </div>
                    </form>

                    <hr>

                    <!-- Список задач -->
                    <h4 class="mb-3">Список задач</h4>
                    <div id="tasksContainer" class="task-list">
                        <!-- Здесь будет загружен список задач через AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно подтверждения удаления -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Вы уверены, что хотите удалить эту задачу?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Удалить</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentTaskId = null;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    // CSRF токен для AJAX запросов
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').closest('content')
        }
    });

    // Загрузка задач при загрузке страницы
    document.addEventListener('DOMContentLoaded', loadTasks);

    // Обработка формы
    document.getElementById('taskForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveTask();
    });

    // Подтверждение удаления
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (currentTaskId) {
            deleteTaskConfirmed(currentTaskId);
        }
    });

    /**
     * Загружает список задач
     */
    function loadTasks() {
        $.ajax({
            url: '{{ route("tasks.get") }}',
            method: 'GET',
            success: function(response) {
                renderTasks(response);
            },
            error: function(xhr) {
                console.error('Ошибка при загрузке задач:', xhr.responseText);
                alert('Ошибка при загрузке задач');
            }
        });
    }

    /**
     * Отображает задачи в контейнере
     * @param {Array} tasks - Массив задач
     */
    function renderTasks(tasks) {
        const container = $('#tasksContainer');
        if (tasks.length === 0) {
            container.html('<div class="alert alert-info">Задачи отсутствуют. Создайте первую задачу!</div>');
            return;
        }

        let html = '<div class="list-group">';
        tasks.forEach(task => {
            const deadline = new Date(task.deadline);
            const formattedDate = deadline.toLocaleDateString('ru-RU') + ' ' +
                deadline.toLocaleTimeString('ru-RU', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

            html += `
                <div class="list-group-item task-item ${task.completed ? 'list-group-item-success' : ''}"
                     data-task-id="${task.id}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="task-content">
                            <h5 class="mb-1 ${task.completed ? 'text-decoration-line-through' : ''}">
                                ${escapeHtml(task.title)}
                            </h5>
                            ${task.description ? `<p class="mb-1 text-muted">${escapeHtml(task.description)}</p>` : ''}
                            <small class="text-muted">
                                Дедлайн: ${formattedDate}
                            </small>
                        </div>
                        <div class="task-actions">
                            ${task.completed ?
                `<button class="btn btn-sm btn-warning btn-reopen" onclick="reopenTask(${task.id})">
                                    Вернуть в работу
                                </button>` :
                `<button class="btn btn-sm btn-success btn-complete" onclick="completeTask(${task.id})">
                                    Выполнено
                                </button>`
            }
                            <button class="btn btn-sm btn-primary btn-edit" onclick="editTask(${task.id})">
                                Редактировать
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete" onclick="showDeleteModal(${task.id})">
                                Удалить
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        container.html(html);
    }

    /**
     * Сохраняет задачу (создание или обновление)
     */
    function saveTask() {
        const taskId = $('#taskId').val();
        const url = taskId ? `/tasks/${taskId}` : '/tasks';
        const method = taskId ? 'PUT' : 'POST';

        const formData = {
            title: $('#title').val(),
            description: $('#description').val(),
            deadline: $('#deadline').val(),
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {
                if (response.success) {
                    resetForm();
                    loadTasks();
                    alert(response.message);
                }
            },
            error: function(xhr) {
                console.error('Ошибка при сохранении задачи:', xhr.responseText);
                alert('Ошибка при сохранении задачи: ' + xhr.responseJSON?.message || xhr.statusText);
            }
        });
    }

    /**
     * Редактирует задачу
     * @param {number} id - ID задачи
     */
    function editTask(id) {
        $.ajax({
            url: `/tasks/${id}`,
            method: 'GET',
            success: function(task) {
                // Форматируем дату для input[type="datetime-local"]
                const deadline = new Date(task.deadline);
                const formattedDeadline = deadline.toISOString().slice(0, 16);

                $('#taskId').val(task.id);
                $('#title').val(task.title);
                $('#description').val(task.description);
                $('#deadline').val(formattedDeadline);
                $('#submitButtonText').text('Обновить задачу');

                // Прокрутка к форме
                document.getElementById('taskForm').scrollIntoView({ behavior: 'smooth' });
            },
            error: function(xhr) {
                console.error('Ошибка при загрузке задачи для редактирования:', xhr.responseText);
                alert('Ошибка при загрузке задачи для редактирования');
            }
        });
    }

    /**
     * Отмечает задачу как выполненную
     * @param {number} id - ID задачи
     */
    function completeTask(id) {
        $.ajax({
            url: `/tasks/${id}/complete`,
            method: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    loadTasks();
                    alert(response.message);
                }
            },
            error: function(xhr) {
                console.error('Ошибка при обновлении задачи:', xhr.responseText);
                alert('Ошибка при обновлении задачи');
            }
        });
    }

    /**
     * Возвращает задачу в работу
     * @param {number} id - ID задачи
     */
    function reopenTask(id) {
        $.ajax({
            url: `/tasks/${id}/reopen`,
            method: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    loadTasks();
                    alert(response.message);
                }
            },
            error: function(xhr) {
                console.error('Ошибка при обновлении задачи:', xhr.responseText);
                alert('Ошибка при обновлении задачи');
            }
        });
    }

    /**
     * Показывает модальное окно подтверждения удаления
     * @param {number} id - ID задачи
     */
    function showDeleteModal(id) {
        currentTaskId = id;
        deleteModal.show();
    }

    /**
     * Удаляет задачу после подтверждения
     * @param {number} id - ID задачи
     */
    function deleteTaskConfirmed(id) {
        $.ajax({
            url: `/tasks/${id}`,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    loadTasks();
                    alert(response.message);
                    deleteModal.hide();
                    currentTaskId = null;
                }
            },
            error: function(xhr) {
                console.error('Ошибка при удалении задачи:', xhr.responseText);
                alert('Ошибка при удалении задачи');
            }
        });
    }

    /**
     * Сбрасывает форму
     */
    function resetForm() {
        $('#taskForm')[0].reset();
        $('#taskId').val('');
        $('#submitButtonText').text('Добавить задачу');
    }

    /**
     * Экранирует HTML символы для безопасности
     * @param {string} text - Текст для экранирования
     * @return {string} Экранированный текст
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
</body>
</html>
