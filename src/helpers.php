<?php
declare(strict_types=1);

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

const CATEGORIAS = ['Alimentacion', 'Transporte', 'Vivenda', 'Ocio', 'Salud', 'Otros'];

/** Escapa texto antes de mostrarlo en HTML (evita XSS). */
function e(string $valor): string{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

/** Token que viaja en cada formulario para evitar ataques CSRF */
function csrf_token(): string{
    if(empty($_SESSION['csrf'])){
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void{
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
    if(!$ok){
        http_response_code(419);
        exit('Token de seguridad no valido. Vuelve atras y recarga la pagina.');
    }
}

/** Guarda un mensaje (si se pasa texto) o lo devuelve y lo borra (si no). */
function flash(?string $mensaje = null): ?string{
    if($mensaje !== null){
        $_SESSION['flash'] = $mensaje;
        return null;
    }
    $guardado = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $guardado;
}

function redirect(string $url): never{
    header('Location: ' . $url);
    exit;
}

function euros(float $cantidad): string{
    return number_format($cantidad, 2, ',', '.') . ' €';
}