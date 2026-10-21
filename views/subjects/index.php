<?php
$canManageSubjects = Auth::can('manage_subjects');
$canManageGoals = Auth::can('manage_goals');
$canManagePrograms = Auth::can('manage_programs');
?>
<div class="max-w-6xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-slate-800">Disciplinas, Metas & Vínculos</h2>
            <p class="text-slate-500 mt-1">Cadastre disciplinas, vincule-as a programas de estudo e gerencie suas metas semanais.</p>
        </div>
        <div class="flex items-center space-x-3">
            <span class="px-4 py-2 bg-blue-50 text-blue-700 rounded-lg text-sm font-semibold">
                Meta Semanal Total: <?= number_format((float)($total_goal_hours ?? 0), 1, ',', '.') ?>h
            </span>
            <a href="/programs" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-medium rounded-lg transition">
                Gerenciar Programas
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Coluna Esquerda: Nova Disciplina + Novo Programa Rápido -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-fit">
                <h3 class="text-lg font-semibold text-slate-800 mb-5">Nova Disciplina</h3>
                <?php if ($canManageSubjects): ?>
                    <form action="/subjects/create" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nome da Disciplina *</label>
                            <input type="text" name="name" required placeholder="Ex: Cálculo I, Direito Constitucional" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Código/Sigla</label>
                                <input type="text" name="code" placeholder="Ex: MAT101" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Cor</label>
                                <input type="color" name="color_tag" value="#3B82F6" class="mt-1 block w-full h-9 p-1 border border-slate-300 rounded-lg cursor-pointer">
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center">
                                <label class="block text-sm font-medium text-slate-700">Vínculo / Programa</label>
                                <a href="/programs" class="text-xs text-blue-600 hover:underline">+ Gerenciar vínculos</a>
                            </div>
                            <select name="program_id" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm bg-white">
                                <option value="">Geral / Sem Vínculo</option>
                                <?php foreach($programs as $program): ?>
                                    <option value="<?= $program['id'] ?>">
                                        <?= htmlspecialchars($program['name']) ?><?= !empty($program['institution']) ? ' (' . htmlspecialchars($program['institution']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($canManageGoals): ?>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Meta Semanal (h)</label>
                                    <input type="number" step="0.5" min="0" max="168" name="weekly_goal_hours" placeholder="Ex: 6.0" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Prazo / Prova</label>
                                    <input type="date" name="target_deadline" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                                </div>
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg shadow-sm transition">
                            Salvar Disciplina
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-xs text-amber-700 bg-amber-50 p-3 rounded-lg">Sua conta não possui a permissão <code class="font-mono">manage_subjects</code> para cadastrar disciplinas.</p>
                <?php endif; ?>
            </div>

            <!-- Cadastro Rápido de Programa / Vínculo -->
            <?php if ($canManagePrograms): ?>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-fit">
                    <h3 class="text-base font-semibold text-slate-800 mb-1">Criar Vínculo / Programa Rápido</h3>
                    <p class="text-xs text-slate-500 mb-4">Crie uma instituição, curso ou concurso para vincular suas disciplinas.</p>
                    <form action="/programs/create" method="POST" class="space-y-3">
                        <input type="hidden" name="redirect_to" value="/subjects">
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Nome do Programa *</label>
                            <input type="text" name="name" required placeholder="Ex: Engenharia de Software, Concurso PF" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-slate-700">Instituição / Banca</label>
                                <input type="text" name="institution" placeholder="Ex: USP, Cebraspe" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700">Categoria *</label>
                                <select name="category" class="mt-1 block w-full px-2.5 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="university">Universidade</option>
                                    <option value="exam_prep">Vestibular / ENEM</option>
                                    <option value="public_tender">Concurso Público</option>
                                    <option value="general">Geral / Projeto</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold py-2 rounded-lg transition">
                            + Adicionar Programa
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Coluna Direita: Lista de Disciplinas com Edição de Vínculo e Meta -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden h-fit">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-semibold text-slate-800">Disciplinas Cadastradas (<?= count($subjects) ?>)</h3>
                <span class="text-xs text-slate-500">Gerencie vínculos e metas semanais</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b">
                            <th class="px-6 py-3.5">Disciplina</th>
                            <th class="px-6 py-3.5">Vínculo / Programa</th>
                            <th class="px-6 py-3.5">Meta Semanal & Progresso</th>
                            <th class="px-6 py-3.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(empty($subjects)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                    Nenhuma disciplina cadastrada ainda. Use o formulário ao lado para criar.
                                </td>
                            </tr>
                        <?php else: foreach($subjects as $subject):
                            $studiedMin = (int)($subject['weekly_minutes'] ?? 0);
                            $studiedH = floor($studiedMin / 60);
                            $studiedM = $studiedMin % 60;
                            $goalHours = (float)($subject['weekly_goal_hours'] ?? 0);
                            $goalMin = $goalHours * 60;
                            $pct = $goalMin > 0 ? min(100, round(($studiedMin / $goalMin) * 100)) : 0;
                        ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-3.5 h-3.5 rounded-full flex-shrink-0" style="background-color: <?= htmlspecialchars($subject['color_tag']) ?>;"></div>
                                        <div>
                                            <div class="font-semibold text-slate-800"><?= htmlspecialchars($subject['name']) ?></div>
                                            <div class="text-xs text-slate-500"><?= !empty($subject['code']) ? htmlspecialchars($subject['code']) : 'Sem código' ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if (!empty($subject['program_name'])): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                            <?= htmlspecialchars($subject['program_name']) ?>
                                        </span>
                                        <?php if (!empty($subject['program_institution'])): ?>
                                            <div class="text-xs text-slate-400 mt-0.5"><?= htmlspecialchars($subject['program_institution']) ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                            Geral / Sem Vínculo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="space-y-1.5 min-w-[160px]">
                                        <div class="flex justify-between text-xs">
                                            <span class="font-semibold text-slate-700">
                                                <?= $goalHours > 0 ? number_format($goalHours, 1, ',', '.') . 'h / sem' : 'Sem meta' ?>
                                            </span>
                                            <span class="text-slate-500"><?= "{$studiedH}h {$studiedM}m" ?> (<?= $pct ?>%)</span>
                                        </div>
                                        <div class="w-full bg-slate-200 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full" style="width: <?= $pct ?>%; background-color: <?= htmlspecialchars($subject['color_tag']) ?>;"></div>
                                        </div>
                                        <?php if (!empty($subject['target_deadline'])): ?>
                                            <div class="text-[11px] text-slate-400">Prazo: <?= date('d/m/Y', strtotime($subject['target_deadline'])) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    <?php if ($canManageSubjects): ?>
                                        <button type="button"
                                            onclick='openEditSubjectModal(<?= json_encode([
                                                "id" => $subject["id"],
                                                "name" => $subject["name"],
                                                "code" => $subject["code"] ?? "",
                                                "program_id" => $subject["program_id"] ?? "",
                                                "color_tag" => $subject["color_tag"] ?? "#3B82F6",
                                                "weekly_goal_hours" => $subject["weekly_goal_hours"] ?? "",
                                                "target_deadline" => $subject["target_deadline"] ?? ""
                                            ]) ?>)'
                                            class="px-3 py-1.5 text-xs font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg transition">
                                            Editar Meta / Vínculo
                                        </button>
                                        <form action="/subjects/delete" method="POST" class="inline" onsubmit="return confirm('Deseja realmente excluir esta disciplina e seu histórico?');">
                                            <input type="hidden" name="id" value="<?= $subject['id'] ?>">
                                            <button type="submit" class="px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition">
                                                Excluir
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400">Somente leitura</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Edição de Disciplina, Vínculo e Meta Semanal -->
<div id="edit-subject-modal" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 space-y-5">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="text-lg font-bold text-slate-800">Editar Disciplina, Vínculo & Meta</h3>
            <button type="button" onclick="closeEditSubjectModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form action="/subjects/update" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit-subject-id">
            <div>
                <label class="block text-sm font-medium text-slate-700">Nome da Disciplina *</label>
                <input type="text" name="name" id="edit-subject-name" required class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Código/Sigla</label>
                    <input type="text" name="code" id="edit-subject-code" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Cor</label>
                    <input type="color" name="color_tag" id="edit-subject-color" class="mt-1 block w-full h-9 p-1 border border-slate-300 rounded-lg cursor-pointer">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Vínculo / Programa</label>
                <select name="program_id" id="edit-subject-program" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Geral / Sem Vínculo</option>
                    <?php foreach($programs as $program): ?>
                        <option value="<?= $program['id'] ?>"><?= htmlspecialchars($program['name']) ?><?= !empty($program['institution']) ? ' (' . htmlspecialchars($program['institution']) . ')' : '' ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($canManageGoals): ?>
                <div class="p-3.5 bg-blue-50/60 border border-blue-100 rounded-lg space-y-3">
                    <div class="text-xs font-semibold text-blue-800 uppercase tracking-wide">Versionamento de Meta (ADR 05)</div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Meta Semanal (horas)</label>
                            <input type="number" step="0.5" min="0" max="168" name="weekly_goal_hours" id="edit-subject-goal" class="mt-1 block w-full px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Prazo / Data Alvo</label>
                            <input type="date" name="target_deadline" id="edit-subject-deadline" class="mt-1 block w-full px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500">Ao alterar a meta, a meta anterior é preservada no histórico e a nova passa a valer a partir de hoje.</p>
                </div>
            <?php endif; ?>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="closeEditSubjectModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">Cancelar</button>
                <button type="submit" class="px-5 py-2 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditSubjectModal(data) {
    document.getElementById('edit-subject-id').value = data.id;
    document.getElementById('edit-subject-name').value = data.name || '';
    document.getElementById('edit-subject-code').value = data.code || '';
    document.getElementById('edit-subject-program').value = data.program_id || '';
    document.getElementById('edit-subject-color').value = data.color_tag || '#3B82F6';
    const goalEl = document.getElementById('edit-subject-goal');
    if (goalEl) goalEl.value = data.weekly_goal_hours !== null && data.weekly_goal_hours !== '' ? data.weekly_goal_hours : '';
    const deadlineEl = document.getElementById('edit-subject-deadline');
    if (deadlineEl) deadlineEl.value = data.target_deadline || '';
    const modal = document.getElementById('edit-subject-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeEditSubjectModal() {
    const modal = document.getElementById('edit-subject-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
