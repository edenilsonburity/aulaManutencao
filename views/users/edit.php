<?php include __DIR__ . '/../partials/header.php'; ?>

<h2>Editar Usuário</h2>

<?php if (!empty($error)): ?>
  <p style="color:#ef4444"><?php echo htmlspecialchars((string)$error); ?></p>
<?php endif; ?>

<form method="post"
      style="max-width:640px;padding:16px;background:var(--surface);border:1px solid var(--border);border-radius:12px">

  <label>Username<br>
    <input type="text" name="username" required
           value="<?php echo htmlspecialchars((string)($item['username'] ?? '')); ?>"
           style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--surface2);color:var(--fg)">
  </label><br><br>

  <label>Tipooooooooooo de Usuáriooooooooooooooo<br>
    <select id="user_type" name="user_type" required
            style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--surface2);color:var(--fg)">
      <?php
        $val = (string)($item['user_type'] ?? 'ADMIN');
        $opts = ['ADMIN'=>'ADMIN','PML'=>'PML','INSTITUICAO'=>'INSTITUICAO','CAMPO'=>'CAMPO'];
        foreach ($opts as $k=>$v) {
          $sel = ($val === $k) ? 'selected' : '';
          echo "<option value=\"{$k}\" {$sel}>{$v}</option>";
        }
      ?>
    </select>
  </label><br><br>

  <div id="institution_block" style="display:none">
    <label>Instituição de Ensino (somente para INSTITUICAO)<br>
      <select name="educational_institution_id"
              style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--surface2);color:var(--fg)">
        <option value="">Selecione...</option>
        <?php
          $selectedEi = (string)($item['educational_institution_id'] ?? '');
          foreach (($institutions ?? []) as $ei) {
            $sel = ($selectedEi !== '' && $selectedEi === (string)$ei['id']) ? 'selected' : '';
            echo '<option value="' . htmlspecialchars((string)$ei['id']) . '" ' . $sel . '>' .
                 htmlspecialchars((string)$ei['name']) .
                 '</option>';
          }
        ?>
      </select>
    </label><br><br>
  </div>

  <label>Nova Senha (opcional)<br>
    <input type="password" name="new_password"
           placeholder="Deixe em branco para manter"
           style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--surface2);color:var(--fg)">
  </label><br><br>

  <button type="submit" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
    <i data-lucide="save"></i> Atualizar
  </button>

  <a href="?controller=user&action=index" class="btn" style="margin-left:8px;display:inline-flex;align-items:center;gap:8px;">
    <i data-lucide="arrow-left"></i> Voltar
  </a>
</form>

<script>
  (function(){
    const typeSel = document.getElementById('user_type');
    const block = document.getElementById('institution_block');
    function toggle(){
      const v = (typeSel?.value || '');
      block.style.display = (v === 'INSTITUICAO') ? 'block' : 'none';
    }
    if (typeSel) {
      typeSel.addEventListener('change', toggle);
      toggle();
    }
  })();
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
