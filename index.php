<?php
require_once __DIR__ . "/database.php";
$user = current_user();
$isLoggedIn = is_logged_in();
$isAdmin = has_role(ROLE_ADMIN);
$isStaff = has_role(ROLE_STAFF);
$isDoctor = has_role(ROLE_DOCTOR);
$stats = $isLoggedIn ? simple_stats() : [];
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Medicli</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.min.css">
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.min.js"></script>
</head>

<body class="bg-gray-50 text-slate-800">
    <header class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="./" class="flex items-center gap-2 text-slate-800">
                <span class="text-2xl">🏥</span>
                <span class="font-semibold text-lg">Medicli</span>
            </a>
            <nav class="flex items-center gap-4 text-sm">
                <?php if ($isLoggedIn): ?>
                    <span class="hidden sm:inline text-slate-600">Olá, <?= htmlspecialchars(
                      $user["username"] ?? ($user["email"] ?? "Usuário"),
                    ) ?></span>
                    <a class="inline-flex items-center rounded border border-slate-200 px-3 py-1.5 hover:bg-slate-50" href="dashboard/index.php">Início</a>
                    <a class="inline-flex items-center rounded bg-slate-800 text-white px-3 py-1.5 hover:bg-slate-900" href="auth/logout.php">Sair</a>
                <?php else: ?>
                    <a class="text-blue-700 hover:underline" href="auth/login.php">Entrar</a>
                    <a class="inline-flex items-center rounded bg-blue-600 text-white px-3 py-1.5 hover:bg-blue-700" href="auth/signup.php">Cadastre-se</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="max-w-6xl mx-auto p-6">
        <?php render_flash(); ?>

        <?php if (!$isLoggedIn): ?>
            <section class="grid lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h1 class="text-3xl font-semibold leading-tight">Operações Hospitalares Simplificadas</h1>
                    <p class="mt-3 text-slate-600">Gerencie pacientes, consultas, tratamentos, receitas e internações — tudo a partir de um painel centralizado e seguro.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a class="inline-flex items-center rounded bg-blue-600 text-white px-4 py-2 hover:bg-blue-700" href="auth/login.php">Entrar</a>
                        <a class="inline-flex items-center rounded border border-blue-200 text-blue-700 px-4 py-2 hover:bg-blue-50" href="auth/signup.php">Criar Conta</a>
                        <a class="inline-flex items-center rounded border border-slate-200 px-4 py-2 hover:bg-slate-50" href="dashboard/index.php">Ver Painel</a>
                    </div>
                    <ul class="mt-8 space-y-2 text-sm text-slate-700">
                        <li>• Consultas e prontuários de pacientes</li>
                        <li>• Anotações médicas, tratamentos e receitas</li>
                        <li>• Gerenciamento de salas, leitos e internações</li>
                        <li>• Acesso baseado em funções para Administradores, Equipe e Médicos</li>
                    </ul>
                </div>
                <div class="bg-white border rounded-lg p-5 shadow-sm">
                    <h2 class="font-medium mb-3">Módulos do Sistema</h2>
                    <div class="grid sm:grid-cols-2 gap-3 text-sm">
                        <div class="rounded border p-3">Pacientes</div>
                        <div class="rounded border p-3">Consultas e Agendamentos</div>
                        <div class="rounded border p-3">Tratamentos</div>
                        <div class="rounded border p-3">Receitas</div>
                        <div class="rounded border p-3">Salas e Internações</div>
                        <div class="rounded border p-3">Médicos e Departamentos</div>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <section class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold">Bem-vindo<?= $user &&
                        isset($user["username"])
                          ? ", " . htmlspecialchars($user["username"])
                          : "" ?></h1>
                        <p class="text-slate-600 text-sm">Gestão rápida do seu hospital</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a class="inline-flex items-center rounded bg-blue-600 text-white px-3 py-2 hover:bg-blue-700" href="dashboard/index.php">Abrir Dashboard</a>
                    </div>
                </div>
            </section>
            <section class="grid md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="rounded border bg-white p-4">
                    <div class="text-xs text-slate-500">Pacientes</div>
                    <div class="text-2xl font-semibold mt-1"><?= (int) ($stats[
                      "patients"
                    ] ?? 0) ?></div>
                </div>
                <div class="rounded border bg-white p-4">
                    <div class="text-xs text-slate-500">Médicos</div>
                    <div class="text-2xl font-semibold mt-1"><?= (int) ($stats[
                      "doctors"
                    ] ?? 0) ?></div>
                </div>
                <div class="rounded border bg-white p-4">
                    <div class="text-xs text-slate-500">Consultas</div>
                    <div class="text-2xl font-semibold mt-1"><?= (int) ($stats[
                      "appointments"
                    ] ?? 0) ?></div>
                </div>
                <div class="rounded border bg-white p-4">
                    <div class="text-xs text-slate-500">Tratamentos</div>
                    <div class="text-2xl font-semibold mt-1"><?= (int) ($stats[
                      "treatments"
                    ] ?? 0) ?></div>
                </div>
                <div class="rounded border bg-white p-4">
                    <div class="text-xs text-slate-500">Salas</div>
                    <div class="text-2xl font-semibold mt-1"><?= (int) ($stats[
                      "rooms"
                    ] ?? 0) ?></div>
                </div>
                <div class="rounded border bg-white p-4">
                    <div class="text-xs text-slate-500">Admissões</div>
                    <div class="text-2xl font-semibold mt-1"><?= (int) ($stats[
                      "admissions"
                    ] ?? 0) ?></div>
                </div>
            </section>
            <section class="mt-8">
                <h2 class="text-lg font-medium mb-3">Ações rápidas</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
                    <?php if ($isAdmin || $isStaff || $isDoctor): ?>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-appointments.php">Gerenciar Consultas</a>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-treatments.php">Gerenciar Tratamentos</a>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-prescriptions.php">Gerenciar Receitas</a>
                    <?php endif; ?>
                    <?php if ($isAdmin || $isStaff): ?>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-patients.php">Gerenciar Pacientes</a>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-rooms.php">Salas & Internações</a>
                    <?php endif; ?>
                    <?php if ($isAdmin): ?>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-doctors.php">Gerenciar Médicos</a>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-departments.php">Departamentos</a>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-medications.php">Medicamentos</a>
                        <a class="rounded border p-3 hover:bg-slate-50" href="dashboard/manage-users.php">Usuários</a>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
</body>
</html>
