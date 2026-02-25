<?php include __DIR__ . '/../partials/header.php'; ?>

<h2 style="margin:0 0 10px 0;">Login</h2>

<?php if (!empty($error)): ?>
  <div class="error" style="margin-bottom:12px;">
    <strong><?= htmlspecialchars($error) ?></strong>
  </div>
<?php endif; ?>

<form method="post" autocomplete="on">
  <div class="form-row">
    <div>
      <label for="username">Usuário</label>
      <input type="text" name="username" id="username" required placeholder="Digite seu usuário">
    </div>

    <div>
      <label for="password">Senha</label>
      <input type="password" name="password" id="password" required placeholder="Digite sua senha">
    </div>

    <div style="display:flex; justify-content:flex-end; margin-top:6px;">
      <button class="btn btn-primary" type="submit">
        <i data-lucide="log-in"></i>
        Entrar
      </button>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>
