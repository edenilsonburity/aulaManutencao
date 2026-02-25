<?php include __DIR__ . '/../partials/header.php'; ?>

<h2>Alterar Senha</h2>

<?php if (!empty($error)): ?>
  <p style="color:#ef4444"><?php echo htmlspecialchars((string)$error); ?></p>
<?php endif; ?>

<?php if (!empty($success)): ?>
  <p style="color:#16a34a"><?php echo htmlspecialchars((string)$success); ?></p>
<?php endif; ?>

<form method="post"
      style="max-width:640px;padding:16px;background:var(--surface);border:1px solid var(--border);border-radius:12px">

  <label>Senha Atual<br>
    <input type="password" name="current_password" required
           style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--surface2);color:var(--fg)">
  </label><br><br>

  <label>Nova Senha<br>
    <input type="password" name="new_password" required
           style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--surface2);color:var(--fg)">
  </label><br><br>

  <label>Confirmar Nova Senha<br>
    <input type="password" name="confirm_password" required
           style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--surface2);color:var(--fg)">
  </label><br><br>

  <button type="submit" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
    <i data-lucide="key"></i> Atualizar Senha
  </button>

  <a href="?controller=user&action=index" class="btn" style="margin-left:8px;display:inline-flex;align-items:center;gap:8px;">
    <i data-lucide="arrow-left"></i> Voltar
  </a>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>
