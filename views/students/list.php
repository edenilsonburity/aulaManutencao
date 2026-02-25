<?php include __DIR__ . '/../partials/header.php'; ?>

<h2 style="margin-top:8px">Lista de Estudantes</h2>

<div style="display:flex;gap:12px;margin-bottom:20px;align-items:stretch;flex-wrap:wrap;">
  <input
    type="text"
    id="searchInput"
    maxlength="60"
    placeholder="Buscar por nome, curso, instituição, CPF ou RG..."
    style="flex:1;min-width:250px;padding:12px 16px 12px 40px;border:1px solid var(--border);border-radius:12px;font-size:16px;background:var(--surface);background-image:url('data:image/svg+xml;utf8,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;20&quot; height=&quot;20&quot; viewBox=&quot;0 0 24 24&quot; fill=&quot;none&quot; stroke=&quot;%23999&quot; stroke-width=&quot;2&quot;><circle cx=&quot;11&quot; cy=&quot;11&quot; r=&quot;8&quot;/><path d=&quot;m21 21-4.35-4.35&quot;/></svg>');background-repeat:no-repeat;background-position:12px center;color:var(--fg);"
    onkeyup="filterTable()"
  >

  <a class="btn btn-primary" href="?controller=student&action=create" style="display:inline-flex;align-items:center;gap:8px;">
    <i data-lucide="plus-circle"></i> Novo Estudante
  </a>
</div>

<table id="studentsTable" style="border-collapse:collapse;width:100%;background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow:hidden;">
  <tr style="background:var(--surface2)">
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">ID</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Instituição</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Curso</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Nome</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">RG</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">CPF</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Nascimento</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Endereço</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Ações</th>
  </tr>

  <?php foreach (($items ?? []) as $it): ?>
    <tr>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo (int)($it['id'] ?? 0); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo h($it['institution_name'] ?? ''); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo h($it['course_name'] ?? ''); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo h($it['name'] ?? ''); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo h($it['rg'] ?? ''); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo h($it['cpf'] ?? ''); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)">
        <?php
          $bd = (string)($it['birth_date'] ?? '');
          echo $bd ? date('d/m/Y', strtotime($bd)) : '';
        ?>
      </td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo h($it['full_address'] ?? ''); ?></td>

      <td style="padding:10px;border-bottom:1px solid var(--border);display:flex;gap:8px;flex-wrap:wrap;">
        <a href="?controller=student&action=edit&id=<?php echo (int)($it['id'] ?? 0); ?>"
           class="btn btn-primary"
           style="display:inline-flex;align-items:center;gap:8px;">
          <i data-lucide="edit-3"></i> Editar
        </a>

        <button type="button"
                class="btn btn-danger"
                style="display:inline-flex;align-items:center;gap:8px;"
                onclick="confirmDelete(<?php echo (int)($it['id'] ?? 0); ?>)">
          <i data-lucide="trash-2"></i> Excluir
        </button>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<script>
  function confirmDelete(id) {
    Swal.fire({
      title: 'Tem certeza?',
      text: 'Esta ação não poderá ser desfeita!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Sim, excluir!',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = `?controller=student&action=delete&id=${id}`;
      }
    });
  }

  function normalizeText(str) {
    return (str || '')
      .toString()
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function filterTable() {
    const input = document.getElementById('searchInput');
    const filter = normalizeText(input.value);
    const table = document.getElementById('studentsTable');
    if (!table) return;

    const rows = table.getElementsByTagName('tr');

    // colunas: 0 ID, 1 Instituição, 2 Curso, 3 Nome, 4 RG, 5 CPF
    const searchableCols = [1,2,3,4,5];

    for (let i = 1; i < rows.length; i++) {
      const cells = rows[i].getElementsByTagName('td');
      if (!cells.length) continue;

      let combined = '';
      searchableCols.forEach(idx => { combined += ' ' + normalizeText(cells[idx]?.innerText || ''); });
      combined = combined.trim();

      rows[i].style.display = (filter === '' || combined.indexOf(filter) !== -1) ? '' : 'none';
    }
  }
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
