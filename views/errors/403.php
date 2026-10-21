<div class="max-w-xl mx-auto mt-16 bg-white rounded-xl shadow-sm border border-red-100 p-8 text-center space-y-4">
    <div class="w-14 h-14 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto text-2xl font-bold">
        403
    </div>
    <h2 class="text-2xl font-bold text-slate-800">Acesso Restrito</h2>
    <p class="text-slate-600 text-sm">
        Sua conta não possui a permissão necessária
        <?php if (!empty($required_permission)): ?>
            (<code class="bg-slate-100 px-2 py-0.5 rounded text-red-600 font-mono text-xs"><?= htmlspecialchars($required_permission) ?></code>)
        <?php endif; ?>
        para executar esta ação ou acessar esta página.
    </p>
    <p class="text-xs text-slate-400">Solicite ao administrador do sistema a liberação desta permissão em <strong>Usuários & Permissões</strong>.</p>
    <div class="pt-2">
        <a href="/dashboard" class="inline-block px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
            Voltar ao Dashboard
        </a>
    </div>
</div>

