<?php
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$canManageUsers = Auth::can('manage_users');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kairos - Academic Time Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { brand: '#3B82F6'} } } }</script>
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex">
            <div class="h-16 flex items-center px-6 border-b border-slate-800">
                <h1 class="text-xl font-bold text-white tracking-wider uppercase">⏳ Kairos</h1>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="/dashboard" class="block px-4 py-2.5 rounded-lg transition <?= ($currentUri === '/' || $currentUri === '/dashboard') ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' ?>">Dashboard</a>
                <a href="/programs" class="block px-4 py-2.5 rounded-lg transition <?= strpos($currentUri, '/programs') === 0 ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' ?>">Programas & Vínculos</a>
                <a href="/subjects" class="block px-4 py-2.5 rounded-lg transition <?= strpos($currentUri, '/subjects') === 0 ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' ?>">Disciplinas & Metas</a>
                <a href="/history" class="block px-4 py-2.5 rounded-lg transition <?= strpos($currentUri, '/history') === 0 ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' ?>">Histórico</a>
                <?php if ($canManageUsers): ?>
                    <a href="/users" class="block px-4 py-2.5 rounded-lg transition <?= strpos($currentUri, '/users') === 0 ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800 hover:text-white' ?>">Usuários & Permissões</a>
                <?php endif; ?>
            </nav>
            <div class="p-4 border-t border-slate-800">
                <div class="px-4 mb-2">
                    <p class="text-sm text-slate-400">Olá, <span class="text-white font-medium"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuário') ?></span></p>
                    <span class="inline-block mt-1 px-2 py-0.5 text-[10px] rounded-full font-semibold uppercase <?= $canManageUsers ? 'bg-amber-500/20 text-amber-300' : 'bg-slate-800 text-slate-400' ?>">
                        <?= $canManageUsers ? 'Administrador' : 'Estudante' ?>
                    </span>
                </div>
                <a href="/logout" class="block px-4 py-2 text-sm text-red-400 hover:bg-slate-800 rounded-lg transition">Sair</a>
            </div>
        </aside>
        <main class="flex-1 overflow-y-auto bg-slate-50 relative">
            <header class="md:hidden bg-slate-900 text-white shadow px-4 py-3 flex items-center justify-between">
                <h1 class="text-lg font-bold tracking-wider uppercase">⏳ Kairos</h1>
                <div class="flex space-x-3 text-xs">
                    <a href="/dashboard" class="hover:text-blue-400">Dashboard</a>
                    <a href="/programs" class="hover:text-blue-400">Programas</a>
                    <a href="/subjects" class="hover:text-blue-400">Disciplinas</a>
                    <a href="/history" class="hover:text-blue-400">Histórico</a>
                    <?php if ($canManageUsers): ?>
                        <a href="/users" class="hover:text-blue-400">Usuários</a>
                    <?php endif; ?>
                    <a href="/logout" class="text-red-400">Sair</a>
                </div>
            </header>
            <div class="p-6 md:p-10">
                <?php require_once __DIR__ . '/../' . $view . '.php'; ?>
            </div>
        </main>
    </div>
    <!-- Include do JS do Timer apenas quando houver o ID na tela -->
    <script src="/assets/js/timer.js"></script>
</body>
</html>
