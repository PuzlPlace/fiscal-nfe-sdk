<?php

declare(strict_types=1);

/*
| Sobe o fiscal-nfe (sem HTTP nem banco) para os dumpers lerem as classes por reflexão.
| O caminho vem de FISCAL_NFE_PATH (padrão: ../fiscal-nfe ao lado do SDK).
*/

$path = getenv('FISCAL_NFE_PATH') ?: dirname(__DIR__, 3).'/fiscal-nfe';

if (! is_file($path.'/vendor/autoload.php')) {
    fwrite(STDERR, "fiscal-nfe nao encontrado em {$path} (defina FISCAL_NFE_PATH)\n");
    exit(1);
}

chdir($path);
require $path.'/vendor/autoload.php';
$app = require $path.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
