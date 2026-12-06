<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($titulo ?? 'MisGastos') ?></title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header class="topbar">
            <a href="index.php" class="logo">💶 MisGastos</a>
            <a class="btn" href="form.php">+ Nuevo gasto</a>
        </header>
        <main class="container">
            <?php if($mensaje = flash()): ?>
                <div class="alert"><?= e($mensaje) ?></div>
            <?php endif; ?>