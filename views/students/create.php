<?php include __DIR__ . '/../partials/header.php'; ?>

<h2 style="margin-top:8px">Novo Estudante</h2>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger" style="margin:12px 0;max-width:1000px;"><?= h($error) ?></div>
<?php endif; ?>

<?php
  $old = $old ?? [];
  $institutions = $institutions ?? [];
  $courses = $courses ?? [];
  $isInstUser = is_institution_user();
  $lockedInstId = current_institution_id();
?>

<form method="post" style="max-width:1000px">
  <div style="display:grid;grid-template-columns:repeat(2, minmax(0,1fr));gap:14px;">

    <div>
      <label>Instituição</label>
      <select name="institution_id" id="institution_id" <?= $isInstUser ? 'disabled' : '' ?> required>
        <option value="">Selecione...</option>
        <?php foreach ($institutions as $inst): if(!$inst) continue; ?>
          <option value="<?= (int)$inst['id'] ?>" <?= ((int)($old['institution_id'] ?? $lockedInstId) === (int)$inst['id']) ? 'selected' : '' ?>>
            <?= h($inst['name'] ?? '') ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if ($isInstUser): ?>
        <input type="hidden" name="institution_id" value="<?= (int)$lockedInstId ?>">
      <?php endif; ?>
    </div>

    <div>
      <label>Curso</label>
      <select name="course_id" id="course_id" required>
        <option value="">Selecione...</option>
        <?php foreach ($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= ((int)($old['course_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
            <?= h($c['name'] ?? '') ?>
          </option>
        <?php endforeach; ?>
      </select>
      <small style="color:var(--muted)">O curso é filtrado pela instituição.</small>
    </div>

    <div style="grid-column:1 / -1">
      <label>Nome completo</label>
      <input name="name" value="<?= h($old['name'] ?? '') ?>" required>
    </div>

    <div>
      <label>RG</label>
      <input name="rg" value="<?= h($old['rg'] ?? '') ?>" required>
    </div>

    <div>
      <label>CPF</label>
      <input name="cpf" value="<?= h($old['cpf'] ?? '') ?>" maxlength="14" placeholder="000.000.000-00" class="cpf-mask" required>
    </div>

    <div>
      <label>Data de nascimento</label>
      <input type="date" name="birth_date" value="<?= h($old['birth_date'] ?? '') ?>" required>
    </div>

    <div style="grid-column:1 / -1">
      <label>Endereço completo</label>
      <input name="full_address" value="<?= h($old['full_address'] ?? '') ?>" required>
    </div>

  </div>

  <div style="display:flex;gap:10px;margin-top:18px;flex-wrap:wrap;">
    <button class="btn btn-primary" type="submit" style="display:inline-flex;align-items:center;gap:8px;">
      <i data-lucide="save"></i> Salvar
    </button>

    <a class="btn" href="?controller=student&action=index" style="display:inline-flex;align-items:center;gap:8px;">
      <i data-lucide="arrow-left"></i> Voltar
    </a>
  </div>
</form>

<script>
  (function () {
    const instSel = document.getElementById('institution_id');
    const courseSel = document.getElementById('course_id');
    if (!instSel || !courseSel) return;

    async function loadCourses(instId) {
      courseSel.innerHTML = '<option value="">Carregando...</option>';
      if (!instId) {
        courseSel.innerHTML = '<option value="">Selecione...</option>';
        return;
      }
      try {
        const res = await fetch(`?controller=student&action=coursesByInstitution&institution_id=${encodeURIComponent(instId)}`);
        const data = await res.json();
        courseSel.innerHTML = '<option value="">Selecione...</option>';
        (data || []).forEach(c => {
          const opt = document.createElement('option');
          opt.value = c.id;
          opt.textContent = c.name;
          courseSel.appendChild(opt);
        });
      } catch (e) {
        courseSel.innerHTML = '<option value="">Erro ao carregar</option>';
      }
    }

    // Só faz sentido para admin (instituição não está travada)
    if (!instSel.disabled) {
      instSel.addEventListener('change', () => loadCourses(instSel.value));
    }
  })();
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
