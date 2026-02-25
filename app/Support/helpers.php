<?php

function h(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header("Location: " . $url);
    exit;
}

function ensure_session(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ?controller=user&action=login');
        exit;
    }
}

function is_institution_user(): bool
{
    ensure_session();
    return (string)($_SESSION['user_type'] ?? '') === 'INSTITUICAO';
}

function current_institution_id(): int
{
    ensure_session();
    return (int)($_SESSION['educational_institution_id'] ?? 0);
}

function enforce_institution_scope(int $institutionId): void
{
    // Para usuário INSTITUICAO, bloqueia acesso a qualquer recurso fora da própria instituição.
    if (is_institution_user()) {
        $cur = current_institution_id();
        if ($cur <= 0 || $institutionId !== $cur) {
            http_response_code(403);
            echo 'Acesso negado';
            exit;
        }
    }
}

function current_user(): ?array {
    ensure_session();
    return $_SESSION['user'] ?? null;
}

function flash_set(string $key, string $msg): void {
    ensure_session();
    $_SESSION['flash'][$key] = $msg;
}

function flash_get(string $key): ?string {
    ensure_session();
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}
