<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Don't Do It</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: system-ui, sans-serif;
            background: #f4f4f5;
            color: #18181b;
            min-height: 100vh;
            padding: 1.5rem 1rem;
        }

        .container { max-width: 620px; margin: 0 auto; }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        header h1 { font-size: 1.3rem; font-weight: 800; color: #dc2626; }
        header p { font-size: 0.78rem; color: #71717a; margin-top: 0.15rem; }

        .card {
            background: white;
            border-radius: 10px;
            padding: 1rem 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.07);
            margin-bottom: 1rem;
        }

        /* Formulário compacto */
        .form-row {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .form-row input {
            flex: 1;
            padding: 0.55rem 0.85rem;
            border: 1px solid #e4e4e7;
            border-radius: 7px;
            font-size: 0.875rem;
            font-family: inherit;
            color: #18181b;
            background: #fafafa;
        }

        .form-row input:focus {
            outline: none;
            border-color: #dc2626;
            background: white;
        }

        .form-row button {
            padding: 0.55rem 1rem;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .form-row button:hover { background: #b91c1c; }

        .form-desc {
            font-size: 0.75rem;
            color: #71717a;
            margin-top: 0.5rem;
            padding-left: 0.2rem;
        }

        /* Lista de tarefas */
        .tasks-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
        }

        .tasks-header span {
            font-size: 0.875rem;
            font-weight: 700;
            color: #18181b;
        }

        .task-count {
            font-size: 0.75rem;
            color: #71717a;
            background: #f4f4f5;
            padding: 0.15rem 0.55rem;
            border-radius: 99px;
        }

        .task-item {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f4f4f5;
        }

        .task-item:last-child { border-bottom: none; }

        .task-checkbox {
            width: 16px;
            height: 16px;
            margin-top: 3px;
            accent-color: #dc2626;
            cursor: pointer;
            flex-shrink: 0;
        }

        .task-content { flex: 1; min-width: 0; }

        .task-title {
            font-size: 0.875rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .task-title.failed {
            text-decoration: line-through;
            color: #a1a1aa;
        }

        .badge-failed {
            font-size: 0.7rem;
            background: #fee2e2;
            color: #dc2626;
            padding: 0.1rem 0.45rem;
            border-radius: 99px;
            font-weight: 500;
        }

        .task-description {
            font-size: 0.78rem;
            color: #71717a;
            margin-top: 0.15rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .task-actions {
            display: flex;
            gap: 0.3rem;
            margin-top: 0.4rem;
        }

        .btn-sm {
            padding: 0.25rem 0.6rem;
            border: none;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-edit   { background: #f4f4f5; color: #3f3f46; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-edit:hover   { background: #e4e4e7; }
        .btn-delete:hover { background: #fecaca; }

        .empty-state {
            text-align: center;
            padding: 1.5rem;
            color: #a1a1aa;
            font-size: 0.82rem;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            z-index: 100;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active { display: flex; }

        .modal {
            background: white;
            border-radius: 10px;
            padding: 1.25rem;
            width: 100%;
            max-width: 420px;
            margin: 1rem;
        }

        .modal h3 {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .modal input,
        .modal textarea {
            width: 100%;
            padding: 0.55rem 0.85rem;
            border: 1px solid #e4e4e7;
            border-radius: 7px;
            font-size: 0.875rem;
            font-family: inherit;
            margin-bottom: 0.6rem;
            color: #18181b;
        }

        .modal input:focus,
        .modal textarea:focus {
            outline: none;
            border-color: #dc2626;
        }

        .modal textarea { resize: vertical; min-height: 70px; }

        .modal-actions { display: flex; gap: 0.5rem; }

        .btn-cancel { background: #f4f4f5; color: #3f3f46; flex: 1; padding: 0.55rem; border: none; border-radius: 7px; font-size: 0.875rem; cursor: pointer; font-family: inherit; }
        .btn-save   { background: #dc2626; color: white;   flex: 1; padding: 0.55rem; border: none; border-radius: 7px; font-size: 0.875rem; font-weight: 600; cursor: pointer; font-family: inherit; }
        .btn-cancel:hover { background: #e4e4e7; }
        .btn-save:hover   { background: #b91c1c; }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 1.25rem;
            right: 1.25rem;
            background: #18181b;
            color: white;
            padding: 0.65rem 1rem;
            border-radius: 8px;
            font-size: 0.82rem;
            opacity: 0;
            transition: opacity 0.25s;
            z-index: 200;
            max-width: 280px;
        }

        .toast.show { opacity: 1; }
    </style>
</head>
<body>
<div class="container">

    <header>
        <div>
            <h1>🚫 Don't Do It</h1>
            <p>A lista de coisas que você definitivamente não vai fazer hoje... ou vai?</p>
        </div>
        <span class="task-count" id="taskCount">0 tarefas</span>
    </header>

    <!-- Formulário compacto -->
    <div class="card">
        <div class="form-row">
            <input type="text" id="newTitle" placeholder="Nova tarefa proibida...">
            <input type="text" id="newDescription" placeholder="Descrição (opcional)">
            <button onclick="createTask()">🚫 Adicionar</button>
        </div>
        <p class="form-desc">No fim do dia, confere aí se você falhou 😅</p>
    </div>

    <!-- Lista -->
    <div class="card">
        <div class="tasks-header">
            <span>📋 Tarefas proibidas</span>
        </div>
        <div id="taskList">
            <div class="empty-state">Nenhuma tarefa proibida ainda. Você está seguro... por enquanto.</div>
        </div>
    </div>

</div>

<!-- Modal de edição -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <h3>✏️ Editar tarefa</h3>
        <input type="text" id="editTitle" placeholder="Título">
        <textarea id="editDescription" placeholder="Descrição (opcional)"></textarea>
        <input type="hidden" id="editTaskId">
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
            <button class="btn-save" onclick="saveEdit()">Salvar</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
    const API = '/api';

    document.addEventListener('DOMContentLoaded', loadTasks);

    async function loadTasks() {
        const res  = await fetch(`${API}/tasks`, { headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        renderTasks(data.task);
    }

    function renderTasks(tasks) {
        const list  = document.getElementById('taskList');
        const count = document.getElementById('taskCount');

        count.textContent = `${tasks.length} tarefa${tasks.length !== 1 ? 's' : ''}`;

        if (tasks.length === 0) {
            list.innerHTML = '<div class="empty-state">Nenhuma tarefa proibida ainda. Você está seguro... por enquanto.</div>';
            return;
        }

        list.innerHTML = tasks.map(task => `
            <div class="task-item" id="task-${task.id}">
                <input
                    type="checkbox"
                    class="task-checkbox"
                    ${task.failed ? 'checked' : ''}
                    onchange="toggleFailed(${task.id}, this)"
                >
                <div class="task-content">
                    <div class="task-title ${task.failed ? 'failed' : ''}">
                        ${task.title}
                        ${task.failed ? '<span class="badge-failed">foi mal 😬</span>' : ''}
                    </div>
                    ${task.description ? `<div class="task-description">${task.description}</div>` : ''}
                    <div class="task-actions">
                        <button class="btn-sm btn-edit" onclick="openEdit(${task.id}, '${escapeQuotes(task.title)}', '${escapeQuotes(task.description || '')}')">✏️ Editar</button>
                        <button class="btn-sm btn-delete" onclick="deleteTask(${task.id})">🗑️ Apagar</button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    async function createTask() {
        const title = document.getElementById('newTitle').value.trim();
        const description = document.getElementById('newDescription').value.trim();
        if (!title) { showToast('Digite o título da tarefa!'); return; }

        await fetch(`${API}/tasks`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ title })
        });

        document.getElementById('newTitle').value = '';
        showToast('Tarefa proibida adicionada! 🚫');
        loadTasks();
    }

    async function toggleFailed(id, checkbox) {
        if (checkbox.checked) {
            await fetch(`${API}/tasks/${id}/complete`, {
                method: 'PATCH',
                headers: { 'Accept': 'application/json' }
            });
            showToast('Foi mal, falhei nessa 😬');
        } else {
            checkbox.checked = true;
            showToast('Você não pode desfazer isso 😅');
        }
        loadTasks();
    }

    function openEdit(id, title, description) {
        document.getElementById('editTaskId').value      = id;
        document.getElementById('editTitle').value       = title;
        document.getElementById('editDescription').value = description;
        document.getElementById('editModal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('editModal').classList.remove('active');
    }

    async function saveEdit() {
        const id          = document.getElementById('editTaskId').value;
        const title       = document.getElementById('editTitle').value.trim();
        const description = document.getElementById('editDescription').value.trim();

        if (!title) { showToast('O título é obrigatório!'); return; }

        await fetch(`${API}/tasks/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ title, description })
        });

        closeModal();
        showToast('Tarefa atualizada! ✏️');
        loadTasks();
    }

    async function deleteTask(id) {
        if (!confirm('Apagar essa tarefa proibida?')) return;

        await fetch(`${API}/tasks/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' }
        });

        showToast('Tarefa apagada! 🗑️');
        loadTasks();
    }

    function showToast(msg) {
        const toast = document.getElementById('toast');
        toast.textContent = msg;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    function escapeQuotes(str) {
        return str ? str.replace(/'/g, "\\'").replace(/"/g, '&quot;') : '';
    }
</script>
</body>
</html>
