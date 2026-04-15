<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Ticketing Pesawat'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php
    function asset($path) {
        $depth = substr_count(trim(dirname($_SERVER['PHP_SELF']), '/'), '/');
        return str_repeat('../', $depth) . $path;
    }
    ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'Noto Sans', 'Liberation Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            html { font-family: theme(fontFamily.sans); }
            body { @apply min-h-screen flex flex-col bg-gradient-to-b from-slate-100 via-slate-100 to-slate-200/60 text-slate-800 antialiased; }
            a { @apply underline-offset-4; }
        }
        @layer components {
            .container-app { @apply mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8; }
            .card { @apply rounded-2xl bg-white shadow-sm ring-1 ring-slate-900/10; }
            .card-pad { @apply p-6 sm:p-7; }
            .section-title { @apply flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between; }
            .btn { @apply inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-blue-600/30; }
            .btn-lg { @apply rounded-xl px-5 py-3 text-base; }
            .btn-sm { @apply rounded-md px-3 py-1.5 text-xs; }
            .btn-primary { @apply bg-blue-600 text-white hover:bg-blue-700; }
            .btn-secondary { @apply bg-slate-900 text-white hover:bg-slate-800; }
            .btn-soft { @apply bg-slate-100 text-slate-900 hover:bg-slate-200; }
            .btn-danger { @apply bg-red-600 text-white hover:bg-red-700; }
            .btn-success { @apply bg-emerald-600 text-white hover:bg-emerald-700; }
            .btn-outline { @apply border border-slate-300 bg-white text-slate-900 hover:bg-slate-50; }
            .input { @apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20; }
            .select { @apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20; }
            .label { @apply mb-1 block text-sm font-semibold text-slate-700; }
            .help { @apply mt-1 text-xs text-slate-500; }
            .alert { @apply rounded-xl border px-4 py-3 text-sm; }
            .alert-danger { @apply border-red-200 bg-red-50 text-red-700; }
            .alert-success { @apply border-emerald-200 bg-emerald-50 text-emerald-700; }
            .alert-warning { @apply border-amber-200 bg-amber-50 text-amber-800; }
            .alert-info { @apply border-blue-200 bg-blue-50 text-blue-700; }
            .table-wrap { @apply overflow-x-auto; }
            .table { @apply min-w-full divide-y divide-slate-200 text-sm; }
            .table thead { @apply bg-slate-100; }
            .table th { @apply px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600; }
            .table td { @apply px-4 py-3 text-slate-800; }
            .table tbody tr { @apply border-b border-slate-100; }
            .table tbody tr:hover { @apply bg-slate-100/70; }
            .table tbody tr:nth-child(2n){ @apply bg-slate-50/60; }
            .badge { @apply inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold; }
            .badge-muted { @apply border-slate-200 bg-slate-50 text-slate-700; }
        }
    </style>
</head>
<body>
    <nav class="bg-blue-600 text-white shadow-sm ring-1 ring-black/5">
        <div class="container-app">
            <div class="flex items-center justify-between py-4">
                <a class="text-base font-extrabold tracking-tight no-underline" href="<?php echo asset('index.php'); ?>">Ticketing Pesawat</a>
                <div class="flex items-center gap-3">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="hidden text-sm font-medium text-white/90 sm:inline">Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</span>
                        <a class="btn btn-soft no-underline" href="<?php echo asset('auth/logout.php'); ?>">Logout</a>
                    <?php else: ?>
                        <a class="text-sm font-semibold text-white/90 no-underline hover:text-white" href="<?php echo asset('auth/login.php'); ?>">Login</a>
                        <a class="btn btn-soft no-underline" href="<?php echo asset('auth/register.php'); ?>">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main class="container-app flex-1 py-10">
