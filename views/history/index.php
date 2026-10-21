<?php
$canManualLog = Auth::can('manual_session_log');
function formatMinutes($minutes) {
    $m = (int)$minutes;
    $h = floor($m / 60);
    $rem = $m % 60;
    return "{$h}h {$rem}m";
}
?>
<div class="max-w-6xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-slate-800">Histórico de Estudos & Metas</h2>
            <p class="text-slate-500 mt-1">Consulte todas as sessões realizadas, lance horas manualmente e acompanhe a evolução das suas metas.</p>
        </div>
    </div>

    <!-- Cards de Resumo -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Estudado na Semana</h3>
            <p class="text-2xl font-bold text-slate-800 mt-2"><?= formatMinutes($summary['total_minutes_week'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Estudado no Mês</h3>
            <p class="text-2xl font-bold text-slate-800 mt-2"><?= formatMinutes($summary['total_minutes_month'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Acumulado</h3>
            <p class="text-2xl font-bold text-blue-600 mt-2"><?= formatMinutes($summary['total_minutes_all'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sessões Registradas</h3>
            <p class="text-2xl font-bold text-slate-800 mt-2"><?= (int)($summary['total_sessions'] ?? 0) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Coluna Esquerda: Registro Manual de Sessão (RF06) -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 h-fit">
            <h3 class="text-lg font-semibold text-slate-800 mb-1">Registro Manual de Sessão</h3>
            <p class="text-xs text-slate-500 mb-5">Esqueceu de ligar o cronômetro? Registre o tempo estudado manualmente.</p>
            <?php if ($canManualLog): ?>
                <form action="/history/create" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Disciplina *</label>
                        <select name="subject_id" required class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Selecione a disciplina...</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= $subject['id'] ?>">
                                    <?= htmlspecialchars($subject['name']) ?><?= !empty($subject['program_name']) ? ' (' . htmlspecialchars($subject['program_name']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Duração (minutos) *</label>
                            <input type="number" name="duration_minutes" min="1" max="1440" required placeholder="Ex: 50" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Data *</label>
                            <input type="date" name="session_date" value="<?= date('Y-m-d') ?>" required class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Anotações / Conteúdo Estudado</label>
                        <textarea name="notes" rows="3" placeholder="Ex: Resolução de lista de exercícios cap. 4" class="mt-1 block w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg shadow-sm transition">
                        Registrar Sessão
                    </button>
                </form>
            <?php else: ?>
                <div class="p-3.5 bg-amber-50 text-amber-800 rounded-lg text-xs">
                    Sua conta não possui a permissão <code class="font-mono">manual_session_log</code> para lançar sessões manualmente.
                </div>
            <?php endif; ?>
        </div>

        <!-- Coluna Direita: Tabela de Histórico de Sessões (RF07) -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden h-fit">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h3 class="text-lg font-semibold text-slate-800">Sessões de Estudo (<?= count($sessions) ?>)</h3>
                <form action="/history" method="GET" class="flex flex-wrap items-center gap-2">
                    <select name="program_id" class="px-3 py-1.5 text-xs border border-slate-300 rounded-lg bg-white outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todos os Programas</option>
                        <?php foreach ($programs as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $filter_program == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="subject_id" class="px-3 py-1.5 text-xs border border-slate-300 rounded-lg bg-white outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todas as Disciplinas</option>
                        <?php foreach ($subjects as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $filter_subject == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="px-3 py-1.5 text-xs font-medium bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition">Filtrar</button>
                    <?php if ($filter_subject || $filter_program): ?>
                        <a href="/history" class="px-2.5 py-1.5 text-xs text-slate-500 hover:text-slate-800">Limpar</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b">
                            <th class="px-6 py-3.5">Data</th>
                            <th class="px-6 py-3.5">Disciplina / Vínculo</th>
                            <th class="px-6 py-3.5">Duração</th>
                            <th class="px-6 py-3.5">Anotações</th>
                            <th class="px-6 py-3.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($sessions)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                    Nenhuma sessão de estudo encontrada. Inicie o cronômetro no Dashboard ou lance manualmente ao lado.
                                </td>
                            </tr>
                        <?php else: foreach ($sessions as $session): ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                                    <?= date('d/m/Y', strtotime($session['session_date'])) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2.5">
                                        <span class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: <?= htmlspecialchars($session['color_tag']) ?>;"></span>
                                        <div>
                                            <div class="font-medium text-slate-800 text-sm"><?= htmlspecialchars($session['subject_name']) ?></div>
                                            <div class="text-xs text-slate-400"><?= !empty($session['program_name']) ? htmlspecialchars($session['program_name']) : 'Geral' ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-md text-xs font-semibold">
                                        <?= formatMinutes($session['duration_minutes']) ?> (<?= (int)$session['duration_minutes'] ?> min)
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 max-w-xs">
                                    <?= !empty($session['notes']) ? htmlspecialchars($session['notes']) : '<span class="text-slate-400 italic">Sem anotações</span>' ?>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <?php if ($canManualLog): ?>
                                        <form action="/history/delete" method="POST" class="inline" onsubmit="return confirm('Excluir este registro de sessão?');">
                                            <input type="hidden" name="id" value="<?= $session['id'] ?>">
                                            <button type="submit" class="text-xs text-red-600 hover:underline font-medium">Excluir</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Histórico de Versionamento de Metas (ADR 05) -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-slate-800">Histórico de Versionamento de Metas (ADR 05)</h3>
                <p class="text-xs text-slate-500">Registro temporal de todas as metas semanais definidas por disciplina.</p>
            </div>
            <a href="/subjects" class="text-xs font-medium text-blue-600 hover:underline">Editar metas atuais &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b">
                        <th class="px-6 py-3.5">Disciplina</th>
                        <th class="px-6 py-3.5">Meta Semanal</th>
                        <th class="px-6 py-3.5">Início da Vigência</th>
                        <th class="px-6 py-3.5">Fim da Vigência</th>
                        <th class="px-6 py-3.5">Prazo / Data Alvo</th>
                        <th class="px-6 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($goal_history)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500 text-sm">
                                Nenhuma meta semanal registrada ainda. Defina metas em <a href="/subjects" class="text-blue-600 hover:underline">Disciplinas & Metas</a>.
                            </td>
                        </tr>
                    <?php else: foreach ($goal_history as $gh): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center space-x-2.5">
                                    <span class="w-3 h-3 rounded-full" style="background-color: <?= htmlspecialchars($gh['color_tag']) ?>;"></span>
                                    <span class="font-medium text-slate-800 text-sm"><?= htmlspecialchars($gh['subject_name']) ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-sm font-semibold text-slate-700">
                                <?= number_format((float)$gh['weekly_goal_hours'], 1, ',', '.') ?>h / semana
                            </td>
                            <td class="px-6 py-3.5 text-sm text-slate-600">
                                <?= date('d/m/Y', strtotime($gh['start_date'])) ?>
                            </td>
                            <td class="px-6 py-3.5 text-sm text-slate-600">
                                <?= !empty($gh['end_date']) ? date('d/m/Y', strtotime($gh['end_date'])) : '-' ?>
                            </td>
                            <td class="px-6 py-3.5 text-sm text-slate-600">
                                <?= !empty($gh['target_deadline']) ? date('d/m/Y', strtotime($gh['target_deadline'])) : '-' ?>
                            </td>
                            <td class="px-6 py-3.5">
                                <?php if (empty($gh['end_date'])): ?>
                                    <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold">Meta Ativa</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-0.5 bg-slate-100 text-slate-500 rounded-full text-xs">Histórico</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
