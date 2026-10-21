<?php
$canUseTimer = Auth::can('use_timer');
$canManageGoals = Auth::can('manage_goals');
$canManagePrograms = Auth::can('manage_programs');
?>
<!-- Obs: No MVC implementado, o layout faz o require_once da view interna. O código abaixo é injetado. -->
<div class="max-w-5xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-slate-800">Dashboard</h2>
            <p class="text-slate-500 mt-1">Bem-vindo de volta, <?= htmlspecialchars($user_name) ?>.</p>
        </div>
        <div class="flex space-x-3">
            <?php if ($canManagePrograms): ?>
                <a href="/programs" class="px-4 py-2 text-sm font-medium bg-white border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 shadow-sm transition">+ Novo Programa</a>
            <?php endif; ?>
            <a href="/subjects" class="px-4 py-2 text-sm font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-sm transition">Gerenciar Metas & Disciplinas</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
            <h3 class="text-sm font-medium text-slate-500">Horas Estudadas (Semana)</h3>
            <p class="text-3xl font-bold text-slate-800 mt-2"><?= htmlspecialchars($formatted_weekly_time) ?></p>
            <a href="/history" class="inline-block text-xs text-blue-600 hover:underline mt-3">Ver histórico completo &rarr;</a>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
            <div class="flex justify-between items-center">
                <h3 class="text-sm font-medium text-slate-500">Meta Semanal Global</h3>
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full"><?= (int)$goal_progress_percent ?>%</span>
            </div>
            <p class="text-3xl font-bold text-slate-800 mt-2"><?= htmlspecialchars($formatted_goal_time) ?></p>
            <div class="w-full bg-slate-200 rounded-full h-2 mt-4">
                <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: <?= (int)$goal_progress_percent ?>%"></div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
            <h3 class="text-sm font-medium text-slate-500">Disciplinas Ativas</h3>
            <p class="text-3xl font-bold text-slate-800 mt-2"><?= count($subjects) ?></p>
            <a href="/subjects" class="inline-block text-xs text-blue-600 hover:underline mt-3">Configurar disciplinas e vínculos &rarr;</a>
        </div>
    </div>

    <!-- Cronômetro de Alocação -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 text-center space-y-6">
            <h3 class="text-lg font-semibold text-slate-700">Iniciar Sessão de Estudo</h3>
            <?php if ($canUseTimer): ?>
                <div class="max-w-md mx-auto space-y-3">
                    <select id="timer-subject" class="block w-full px-4 py-2.5 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                        <option value="">Selecione a disciplina...</option>
                        <?php foreach($subjects as $subject): ?>
                            <option value="<?= $subject['id'] ?>">
                                <?= htmlspecialchars($subject['name']) ?><?= !empty($subject['program_name']) ? ' (' . htmlspecialchars($subject['program_name']) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" id="timer-notes" placeholder="O que você vai estudar nesta sessão? (opcional)" class="block w-full px-4 py-2 text-sm border border-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 text-slate-700">
                </div>
                <div class="font-mono text-7xl font-bold text-slate-800 py-4" id="timer-display">00:00:00</div>
                <div class="flex justify-center space-x-4">
                    <button id="btn-start" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow transition">Iniciar</button>
                    <button id="btn-stop" class="px-8 py-3 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold shadow transition hidden">Parar & Salvar</button>
                </div>
            <?php else: ?>
                <div class="p-4 bg-amber-50 text-amber-800 rounded-lg text-sm max-w-md mx-auto">
                    Sua conta não possui a permissão <code class="font-mono text-xs bg-amber-100 px-1.5 py-0.5 rounded">use_timer</code> habilitada.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Metas Semanais e Progresso por Disciplina -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-slate-800">Acompanhamento de Metas Semanais</h3>
                <p class="text-xs text-slate-500">Compare as horas estudadas na semana com a meta definida para cada disciplina.</p>
            </div>
            <a href="/subjects" class="text-sm text-blue-600 hover:underline font-medium">Ver todas</a>
        </div>
        <div class="divide-y divide-slate-100">
            <?php if (empty($subjects)): ?>
                <div class="p-8 text-center text-slate-500">
                    Nenhuma disciplina cadastrada ainda. <a href="/subjects" class="text-blue-600 hover:underline font-medium">Cadastre sua primeira disciplina</a>.
                </div>
            <?php else: ?>
                <?php foreach ($subjects as $subject): 
                    $studiedMin = (int)($subject['weekly_minutes'] ?? 0);
                    $studiedH = floor($studiedMin / 60);
                    $studiedM = $studiedMin % 60;
                    $goalHours = (float)($subject['weekly_goal_hours'] ?? 0);
                    $goalMin = $goalHours * 60;
                    $pct = $goalMin > 0 ? min(100, round(($studiedMin / $goalMin) * 100)) : 0;
                ?>
                    <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50 transition">
                        <div class="flex-1 space-y-2">
                            <div class="flex items-center space-x-3">
                                <span class="w-3.5 h-3.5 rounded-full flex-shrink-0" style="background-color: <?= htmlspecialchars($subject['color_tag']) ?>;"></span>
                                <span class="font-semibold text-slate-800"><?= htmlspecialchars($subject['name']) ?></span>
                                <?php if (!empty($subject['code'])): ?>
                                    <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded"><?= htmlspecialchars($subject['code']) ?></span>
                                <?php endif; ?>
                                <span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full font-medium">
                                    <?= !empty($subject['program_name']) ? htmlspecialchars($subject['program_name']) : 'Geral' ?>
                                </span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="h-2 rounded-full transition-all" style="width: <?= $pct ?>%; background-color: <?= htmlspecialchars($subject['color_tag']) ?>;"></div>
                            </div>
                            <div class="flex justify-between text-xs text-slate-500">
                                <span>Estudado na semana: <strong class="text-slate-700"><?= "{$studiedH}h {$studiedM}m" ?></strong></span>
                                <span>Meta ativa: <strong class="text-slate-700"><?= $goalHours > 0 ? number_format($goalHours, 1, ',', '.') . 'h/sem (' . $pct . '%)' : 'Sem meta definida' ?></strong></span>
                            </div>
                        </div>

                        <?php if ($canManageGoals): ?>
                            <!-- Edição Rápida de Meta -->
                            <form action="/subjects/goal" method="POST" class="flex items-center space-x-2">
                                <input type="hidden" name="subject_id" value="<?= $subject['id'] ?>">
                                <input type="hidden" name="redirect_to" value="/dashboard">
                                <input type="hidden" name="target_deadline" value="<?= htmlspecialchars($subject['target_deadline'] ?? '') ?>">
                                <label class="text-xs text-slate-500 whitespace-nowrap">Meta (h/sem):</label>
                                <input type="number" step="0.5" min="0" max="168" name="weekly_goal_hours" value="<?= htmlspecialchars($subject['weekly_goal_hours'] ?? '0') ?>" class="w-20 px-2.5 py-1.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                                <button type="submit" class="px-3 py-1.5 text-xs bg-slate-800 hover:bg-slate-700 text-white font-medium rounded-lg transition">Salvar Meta</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
