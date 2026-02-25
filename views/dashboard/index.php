<?php include __DIR__ . '/../partials/header.php'; ?>

<?php $sinceDate = !empty($since) ? date('d/m/Y', strtotime((string)$since)) : ''; ?>

<h2 style="margin-top:8px;">Dashboard</h2>
<div style="color:var(--muted);margin-bottom:14px;">Indicadores dos últimos 12 meses (a partir de <strong><?= h($sinceDate) ?></strong>).</div>

<h3 style="margin:0 0 10px 0;">Alunos alocados por instituição</h3>
<?php if (empty($studentsByInstitution)): ?>
  <div style="color:var(--muted);margin-bottom:16px;">Nenhum dado encontrado no período.</div>
<?php else: ?>
  <table class="table" style="width:100%;margin-bottom:16px;">
    <thead><tr><th>Instituição</th><th style="width:160px;">Alunos (ativos)</th></tr></thead>
    <tbody>
      <?php foreach ($studentsByInstitution as $r): ?>
        <tr>
          <td><?= h((string)($r['institution_name'] ?? '')) ?></td>
          <td><?= (int)($r['students'] ?? 0) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<h3 style="margin:0 0 10px 0;">Vagas disponíveis por instituição / campo</h3>
<?php if (empty($vacancies)): ?>
  <div style="color:var(--muted);margin-bottom:16px;">Nenhum dado encontrado no período.</div>
<?php else: ?>
  <table class="table" style="width:100%;margin-bottom:16px;">
    <thead>
      <tr>
        <th>Instituição</th>
        <th>Setor</th>
        <th>Campo de estágio</th>
        <th style="width:110px;">Ofertadas</th>
        <th style="width:110px;">Alocadas</th>
        <th style="width:110px;">Disponíveis</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($vacancies as $r): ?>
        <tr>
          <td><?= h((string)($r['institution_name'] ?? '')) ?></td>
          <td><?= h((string)($r['sector_name'] ?? 'Não informado')) ?></td>
          <td><?= h((string)($r['field_name'] ?? '')) ?></td>
          <td><?= (int)($r['offered'] ?? 0) ?></td>
          <td><?= (int)($r['allocated'] ?? 0) ?></td>
          <td><strong><?= (int)($r['available'] ?? 0) ?></strong></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
