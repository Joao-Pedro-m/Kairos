<?php
$canManagePrograms = Auth::can('manage_programs');
$canManageSubjects = Auth::can('manage_subjects');
$categoryLabels = [
    'university' => ['label' => 'Universidade / Graduação', 'badge' => 'bg-indigo-50 text-indigo-700'],
    'exam_prep' => ['label' => 'Vestibular / ENEM', 'badge' => 'bg-amber-50 text-amber-700'],
    'public_tender' => ['label' => 'Concurso Público', 'badge' => 'bg-emerald-50 text-emerald-700'],
    'general' => ['label' => 'Geral / Projeto', 'badge' => 'bg-slate-100 text-slate-700']
];
?>
<div class="max-w-6xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-slate-800">Programas de Estudo & Vínculos</h2>
            <p class="text-slate-500 mt-1">Organize seus contextos de estudo (faculdade, concursos, vestibulares ou projetos) e vincule suas disciplinas.</p>
        </div>
        <a href="/subjects" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition w-fit">
            Ir para Disciplinas & Metas &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Coluna Esquerda: Criar Novo Programa -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-fit">
                <h3 class="text-lg font-semibold text-slate-800 mb-5">Novo Programa / Vínculo</h3>
                <?php if ($canManagePrograms): ?>
                    <form action="/programs/create" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nome do Programa / Contexto *</label>
                            <input type="text" name="name" required placeholder="Ex: Ciência da Computação, Concurso BACEN" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Instituição / Banca</label>
                            <input type="text" name="institution" placeholder="Ex: UFMG, FGV, Cebraspe" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Categoria *</label>
                            <select name="category" required class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="university">Universidade / Graduação</option>
                                <option value="exam_prep">Vestibular / ENEM</option>
                                <option value="public_tender">Concurso Público</option>
                                <option value="general">Geral / Projeto</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Data Alvo (Prova / Conclusão)</label>
                            <input type="date" name="target_date" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg shadow-sm transition">
                            Criar Programa
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-xs text-amber-700 bg-amber-50 p-3 rounded-lg">Sua conta não possui a permissão <code class="font-mono">manage_programs</code> para criar programas.</p>
                <?php endif; ?>
            </div>

            <!-- Vincular Disciplina Existente a um Programa -->
            <?php if ($canManageSubjects && !empty($subjects) && !empty($programs)): ?>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-fit">
                    <h3 class="text-base font-semibold text-slate-800 mb-1">Vincular Disciplina Rápido</h3>
                    <p class="text-xs text-slate-500 mb-4">Altere rapidamente o vínculo de qualquer disciplina já cadastrada.</p>
                    <form action="/subjects/update" method="POST" id="quick-link-form" class="space-y-3">
                        <input type="hidden" name="redirect_to" value="/programs">
                        <input type="hidden" name="name" id="quick-link-name">
                        <input type="hidden" name="code" id="quick-link-code">
                        <input type="hidden" name="color_tag" id="quick-link-color">
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Disciplina *</label>
                            <select name="id" id="quick-link-subject" required onchange="syncQuickLinkSubject()" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?= $s['id'] ?>"
                                        data-name="<?= htmlspecialchars($s['name']) ?>"
                                        data-code="<?= htmlspecialchars($s['code'] ?? '') ?>"
                                        data-color="<?= htmlspecialchars($s['color_tag'] ?? '#3B82F6') ?>"
                                        data-program="<?= htmlspecialchars($s['program_id'] ?? '') ?>">
                                        <?= htmlspecialchars($s['name']) ?> (Atual: <?= !empty($s['program_name']) ? htmlspecialchars($s['program_name']) : 'Geral' ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700">Novo Vínculo / Programa</label>
                            <select name="program_id" id="quick-link-program" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Geral / Sem Vínculo</option>
                                <?php foreach ($programs as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold py-2 rounded-lg transition">
                            Atualizar Vínculo
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Coluna Direita: Lista de Programas -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden h-fit">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-semibold text-slate-800">Programas Cadastrados (<?= count($programs) ?>)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b">
                            <th class="px-6 py-3.5">Programa / Instituição</th>
                            <th class="px-6 py-3.5">Categoria</th>
                            <th class="px-6 py-3.5">Disciplinas</th>
                            <th class="px-6 py-3.5">Data Alvo</th>
                            <th class="px-6 py-3.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($programs)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                    Nenhum programa cadastrado ainda. Crie o primeiro usando o formulário ao lado.
                                </td>
                            </tr>
                        <?php else: foreach ($programs as $program):
                            $cat = $categoryLabels[$program['category']] ?? $categoryLabels['general'];
                        ?>
                            <tr class="hover:bg-slate-50 transition <?= !$program['active'] ? 'opacity-60' : '' ?>">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-semibold text-slate-800"><?= htmlspecialchars($program['name']) ?></span>
                                        <?php if (!$program['active']): ?>
                                            <span class="text-[10px] bg-slate-200 text-slate-600 px-2 py-0.5 rounded uppercase">Inativo</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-xs text-slate-500"><?= !empty($program['institution']) ? htmlspecialchars($program['institution']) : 'Sem instituição especificada' ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $cat['badge'] ?>">
                                        <?= $cat['label'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700 font-medium">
                                    <?= (int)$program['subjects_count'] ?> vinculada(s)
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    <?= !empty($program['target_date']) ? date('d/m/Y', strtotime($program['target_date'])) : '-' ?>
                                </td>
                                <td class="px-6 py-4 text-right space-x-1.5 whitespace-nowrap">
                                    <?php if ($canManagePrograms): ?>
                                        <button type="button"
                                            onclick='openEditProgramModal(<?= json_encode($program) ?>)'
                                            class="px-3 py-1.5 text-xs font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg transition">
                                            Editar
                                        </button>
                                        <form action="/programs/toggle" method="POST" class="inline">
                                            <input type="hidden" name="id" value="<?= $program['id'] ?>">
                                            <button type="submit" class="px-2.5 py-1.5 text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg transition">
                                                <?= $program['active'] ? 'Arquivar' : 'Ativar' ?>
                                            </button>
                                        </form>
                                        <form action="/programs/delete" method="POST" class="inline" onsubmit="return confirm('Excluir este programa? As disciplinas vinculadas passarão para Geral/Sem Vínculo.');">
                                            <input type="hidden" name="id" value="<?= $program['id'] ?>">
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

<!-- Modal de Edição de Programa -->
<div id="edit-program-modal" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 space-y-5">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="text-lg font-bold text-slate-800">Editar Programa / Vínculo</h3>
            <button type="button" onclick="closeEditProgramModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form action="/programs/update" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit-program-id">
            <div>
                <label class="block text-sm font-medium text-slate-700">Nome do Programa *</label>
                <input type="text" name="name" id="edit-program-name" required class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Instituição / Banca</label>
                <input type="text" name="institution" id="edit-program-institution" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Categoria *</label>
                    <select name="category" id="edit-program-category" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="university">Universidade</option>
                        <option value="exam_prep">Vestibular / ENEM</option>
                        <option value="public_tender">Concurso Público</option>
                        <option value="general">Geral / Projeto</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Data Alvo</label>
                    <input type="date" name="target_date" id="edit-program-date" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Status</label>
                <select name="active" id="edit-program-active" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1">Ativo</option>
                    <option value="0">Inativo / Arquivado</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" onclick="closeEditProgramModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">Cancelar</button>
                <button type="submit" class="px-5 py-2 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">Salvar</button>
            </div>
        </form>
    </div>
</div>

<script>
function syncQuickLinkSubject() {
    const sel = document.getElementById('quick-link-subject');
    if (!sel || !sel.selectedOptions.length) return;
    const opt = sel.selectedOptions[0];
    document.getElementById('quick-link-name').value = opt.dataset.name || '';
    document.getElementById('quick-link-code').value = opt.dataset.code || '';
    document.getElementById('quick-link-color').value = opt.dataset.color || '#3B82F6';
    document.getElementById('quick-link-program').value = opt.dataset.program || '';
}
document.addEventListener('DOMContentLoaded', syncQuickLinkSubject);

function openEditProgramModal(data) {
    document.getElementById('edit-program-id').value = data.id;
    document.getElementById('edit-program-name').value = data.name || '';
    document.getElementById('edit-program-institution').value = data.institution || '';
    document.getElementById('edit-program-category').value = data.category || 'general';
    document.getElementById('edit-program-date').value = data.target_date || '';
    document.getElementById('edit-program-active').value = data.active ? '1' : '0';
    const modal = document.getElementById('edit-program-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeEditProgramModal() {
    const modal = document.getElementById('edit-program-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
