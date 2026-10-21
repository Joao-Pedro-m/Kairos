<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - Kairos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-2xl p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-800 tracking-tight">⏳ Kairos</h1>
            <p class="text-sm text-slate-500 mt-2">Crie sua conta para gerenciar seus estudos</p>
        </div>
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <p class="text-red-700 text-sm"><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>
        <form action="/register" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700">Nome Completo *</label>
                <input type="text" name="name" required placeholder="Ex: João Pedro" class="mt-1 block w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">E-mail *</label>
                <input type="email" name="email" required placeholder="seu@email.com" class="mt-1 block w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Senha *</label>
                <input type="password" name="password" required minlength="4" placeholder="Mínimo 4 caracteres" class="mt-1 block w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Confirmar Senha *</label>
                <input type="password" name="password_confirm" required minlength="4" placeholder="Repita a senha" class="mt-1 block w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow transition">Cadastrar e Entrar</button>
        </form>
        <div class="mt-6 pt-6 border-t border-slate-100 text-center">
            <p class="text-sm text-slate-600">
                Já possui uma conta?
                <a href="/login" class="text-blue-600 hover:underline font-semibold">Fazer Login</a>
            </p>
        </div>
    </div>
</body>
</html>

