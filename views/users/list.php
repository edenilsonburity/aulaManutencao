<?php include __DIR__ . '/../partials/header.php'; ?>

<h2 style="margin-top:8px">Lista de Usuários</h2>

<div style="display:flex;gap:12px;margin-bottom:20px;align-items:stretch;flex-wrap:wrap;">
  <input
    type="text"
    id="searchInput"
    maxlength="40"
    placeholder="Buscar por Username..."
    style="flex:1;min-width:250px;padding:12px 16px 12px 40px;border:1px solid var(--border);border-radius:12px;font-size:16px;background:var(--surface);background-image:url('data:image/svg+xml;utf8,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;20&quot; height=&quot;20&quot; viewBox=&quot;0 0 24 24&quot; fill=&quot;none&quot; stroke=&quot;%23999&quot; stroke-width=&quot;2&quot;><circle cx=&quot;11&quot; cy=&quot;11&quot; r=&quot;8&quot;/><path d=&quot;m21 21-4.35-4.35&quot;/></svg>');background-repeat:no-repeat;background-position:12px center;color:var(--fg);"
    onkeyup="filterTable()"
  >

  <a class="btn btn-primary" href="?controller=user&action=create" style="display:inline-flex;align-items:center;gap:8px;">
    <i data-lucide="plus-circle"></i> Novo Usuário
  </a>
</div>

<table id="usersTable" style="border-collapse:collapse;width:100%;background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow:hidden;">
  <tr style="background:var(--surface2)">
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">ID</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Username</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Tipo</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Criado em</th>
    <th style="padding:10px;border-bottom:1px solid var(--border);text-align:left">Ações</th>
  </tr>

  <?php foreach (($users ?? []) as $u): ?>
    <tr>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo (int)$u['id']; ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo htmlspecialchars((string)$u['username']); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo htmlspecialchars((string)$u['user_type']); ?></td>
      <td style="padding:10px;border-bottom:1px solid var(--border)"><?php echo htmlspecialchars((string)$u['created_at']); ?></td>

      <td style="padding:10px;border-bottom:1px solid var(--border);display:flex;gap:8px;flex-wrap:wrap;">
        <a href="?controller=user&action=edit&id=<?php echo (int)$u['id']; ?>"
           class="btn btn-primary"
           style="display:inline-flex;align-items:center;gap:8px;">
          <i data-lucide="edit-3"></i> Editar
        </a>

        <?php if ((int)$u['id'] === (int)($_SESSION['user_id'] ?? 0)): ?>
          <a href="?controller=user&action=changePassword&id=<?php echo (int)$u['id']; ?>"
             class="btn"
             style="display:inline-flex;align-items:center;gap:8px;">
            <i data-lucide="key"></i> Senha
          </a>
        <?php endif; ?>

        <?php if ((int)$u['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
          <button type="button"
                  class="btn btn-danger"
                  style="display:inline-flex;align-items:center;gap:8px;"
                  onclick="confirmDelete(<?php echo (int)$u['id']; ?>)">
            <i data-lucide="trash-2"></i> Excluir
          </button>
        <?php endif; ?>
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
        window.location.href = `?controller=user&action=delete&id=${id}`;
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
    const filter = normalizeText(document.getElementById('searchInput').value);
    const table  = document.getElementById('usersTable');
    const rows   = table.getElementsByTagName('tr');

    const colUser = 1; // username

    for (let i = 1; i < rows.length; i++) {
      const cells = rows[i].getElementsByTagName('td');
      if (!cells.length) continue;

      const username = normalizeText(cells[colUser].innerText);
      rows[i].style.display = (filter === '' || username.includes(filter)) ? '' : 'none';
    }
  }
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
