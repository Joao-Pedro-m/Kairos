<?php
$permNames = [];
foreach ($all_permissions as $p) {
    $permNames[$p['slug']] = $p['name'];
}
$defaultChecked = ['use_timer', 'manage_programs', 'manage_subjects', 'manage_goals', 'manual_session_log'];
?>
<div class="max-w-6xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-slate-800">Usuários & Controle de Permissões</h2>
            <p class="text-slate-500 mt-1">Apenas usuários com a permissão <code class="bg-slate-200 px-1.5 py-0.5 rounded text-xs">manage_users</code> têm acesso a esta área.</p>
        </div>
    </div>

    <?php if (!empty($success)): ?>
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg">
            <p class="text-emerald-700 text-sm font-medium"><?= htmlspecialchars($success) ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
            <p class="text-red-700 text-sm font-medium"><?= htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Coluna Esquerda: Cadastrar Novo Usuário com Seleção de Permissões -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-fit">
            <h3 class="text-lg font-semibold text-slate-800 mb-5">Novo Usuário</h3>
            <form action="/users/create" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nome Completo *</label>
                    <input type="text" name="name" required placeholder="Ex: Maria Silva" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">E-mail *</label>
                    <input type="email" name="email" required placeholder="maria@kairos.com" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Senha *</label>
                    <input type="password" name="password" required minlength="4" placeholder="Mínimo 4 caracteres" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Permissões Iniciais</label>
                    <div class="space-y-2.5">
                        <?php foreach ($all_permissions as $perm): ?>
                            <label class="flex items-start space-x-2.5 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="<?= htmlspecialchars($perm['slug']) ?>"
                                    <?= in_array($perm['slug'], $defaultChecked, true) ? 'checked' : '' ?>
                                    class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <div class="text-xs font-semibold text-slate-800"><?= htmlspecialchars($perm['name']) ?></div>
                                    <div class="text-[11px] text-slate-400 leading-tight"><?= htmlspecialchars($perm['description']) ?></div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg shadow-sm transition">
                    Cadastrar Usuário
                </button>
            </form>
        </div>

        <!-- Coluna Direita: Lista de Usuários e Matriz de Permissões -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-semibold text-slate-800">Usuários Cadastrados (<?= count($users) ?>)</h3>
                    <span class="text-xs text-slate-500">Clique em "Permissões" para liberar ou bloquear recursos</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b">
                                <th class="px-6 py-3.5">Usuário</th>
                                <th class="px-6 py-3.5">Permissões Ativas</th>
                                <th class="px-6 py-3.5">Dados</th>
                                <th class="px-6 py-3.5 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($users as $u): ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-semibold text-slate-800"><?= htmlspecialchars($u['name']) ?></span>
                                            <?php if ((int)$u['id'] === (int)Auth::id()): ?>
                                                <span class="px-2 py-0.5 text-[10px] bg-blue-50 text-blue-600 rounded-full font-semibold uppercase">Você</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-xs text-slate-500"><?= htmlspecialchars($u['email']) ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1.5 max-w-sm">
                                            <?php if (empty($u['permissions'])): ?>
                                                <span class="text-xs text-red-500 font-medium">Somente Leitura (Sem permissões)</span>
                                            <?php else: foreach ($u['permissions'] as $slug): ?>
                                                <span class="px-2 py-0.5 rounded text-[11px] font-medium <?= $slug === 'manage_users' ? 'bg-amber-100 text-amber-800 font-semibold' : 'bg-blue-50 text-blue-700' ?>">
                                                    <?= htmlspecialchars($permNames[$slug] ?? $slug) ?>
                                                </span>
                                            <?php endforeach; endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-600 whitespace-nowrap">
                                        <div><?= (int)$u['programs_count'] ?> programa(s)</div>
                                        <div><?= (int)$u['subjects_count'] ?> disciplina(s)</div>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button"
                                            onclick='openPermissionsModal(<?= json_encode([
                                                "id" => (int)$u["id"],
                                                "name" => $u["name"],
                                                "email" => $u["email"],
                                                "permissions" => $u["permissions"]
                                            ]) ?>)'
                                            class="px-3 py-1.5 text-xs font-semibold bg-slate-800 text-white hover:bg-slate-700 rounded-lg transition">
                                            Gerenciar Permissões
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Catálogo de Permissões do Sistema -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="text-sm font-semibold text-slate-800">Tabela de Permissões Cadastradas no Banco (<code class="text-xs bg-slate-100 px-1.5 py-0.5 rounded">permissions</code>)</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($all_permissions as $perm): ?>
                        <div class="px-6 py-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-semibold text-slate-800"><?= htmlspecialchars($perm['name']) ?></span>
                                <span class="text-slate-500 ml-2">— <?= htmlspecialchars($perm['description']) ?></span>
                            </div>
                            <code class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded font-mono"><?= htmlspecialchars($perm['slug']) ?></code>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Permissões do Usuário -->
<div id="permissions-modal" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 space-y-5">
        <div class="flex justify-between items-center border-b pb-3">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Permissões do Usuário</h3>
                <p id="perm-modal-user" class="text-xs text-slate-500"></p>
            </div>
            <button type="button" onclick="closePermissionsModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form action="/users/permissions" method="POST" class="space-y-4">
            <input type="hidden" name="user_id" id="perm-modal-user-id">
            <div class="space-y-3">
                <?php foreach ($all_permissions as $perm): ?>
                    <label class="flex items-start space-x-3 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                        <input type="checkbox" name="permissions[]" value="<?= htmlspecialchars($perm['slug']) ?>"
                            class="perm-checkbox mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <div>
                            <div class="text-sm font-semibold text-slate-800">
                                <?= htmlspecialchars($perm['name']) ?>
                                <code class="text-[11px] font-mono bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded ml-1"><?= htmlspecialchars($perm['slug']) ?></code>
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5"><?= htmlspecialchars($perm['description']) ?></div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="closePermissionsModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">Cancelar</button>
                <button type="submit" class="px-5 py-2 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">Salvar Permissões</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPermissionsModal(user) {
    document.getElementById('perm-modal-user-id').value = user.id;
    document.getElementById('perm-modal-user').textContent = user.name + ' (' + user.email + ')';
    const checkboxes = document.querySelectorAll('#permissions-modal .perm-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = Array.isArray(user.permissions) && user.permissions.includes(cb.value);
    });
    const modal = document.getElementById('permissions-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closePermissionsModal() {
    const modal = document.getElementById('permissions-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
