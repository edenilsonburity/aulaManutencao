<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$userName          = $_SESSION['username'] ?? null;
$institutionName   = $_SESSION['educational_institution_name'] ?? null;
$currentController = strtolower($_GET['controller'] ?? 'user');
$currentAction     = strtolower($_GET['action'] ?? 'index');

$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

/**
 * Páginas que devem usar layout "clean" (sem sidebar/topbar)
 * Ajuste os actions conforme seu UserController
 */
$isAuthPage = ($currentController === 'user' && in_array($currentAction, ['login', 'authenticate'], true));

/**
 * Head da página (título/sub)
 */
$pageIcon = 'layout-grid';
$pageTitle = 'Sistema';
$pageSub   = '';

switch ($currentController) {    
    case 'institution': 
        $pageTitle = 'Instituição de Ensino';
        $pageSub   = 'Gestão de instituições de ensino';
        $pageIcon  = 'school';
        break;

    case 'course': 
        $pageTitle = 'Cursos';
        $pageSub   = 'Gestão de cursos';
        $pageIcon  = 'book-open';
        break;
    
    case 'discipline':
        $pageTitle = 'Disciplinas';
        $pageSub   = 'Gestão de disciplinas';
        $pageIcon  = 'book';
        break;

    case 'student':
        $pageTitle = 'Estudantes';
        $pageSub   = 'Gestão de estudantes';
        $pageIcon  = 'graduation-cap';
        break;

    case 'field':
        $pageTitle = 'Campos de Estágio';
        $pageSub   = 'Gestão dos campos de estágio';
        $pageIcon  = 'briefcase';
        break;


    case 'request':
        $pageTitle = 'Solicitações de Estágio';
        $pageSub   = 'Gestão das solicitações de estágio';
        $pageIcon  = 'file-text';
        break;

    case 'sector':
        $pageTitle = 'Setores';
        $pageSub   = 'Setores da área da saúde';
        $pageIcon  = 'layers';
        break;

    case 'dashboard':
        $pageTitle = 'Dashboard';
        $pageSub   = 'Indicadores';
        $pageIcon  = 'bar-chart-2';
        break;

    case 'user':
        $pageTitle = 'Usuários';
        $pageSub   = 'Gestão de usuários';
        $pageIcon  = 'users';
        break;
  
    default:
        break;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Sistema de Controle Estágio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Ícones e alerts -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root{
      color-scheme: light dark;
      --bg: #f5f6fa;
      --fg: #111827;
      --muted: #6b7280;
      --surface: #ffffff;
      --surface2:#f9fafb;
      --border: #e5e7eb;

      --primary:#16a34a;
      --danger:#dc2626;

      --sidebar-w: 272px;
      --topbar-h: 60px;
      --radius: 14px;
      --shadow: 0 12px 30px rgba(17,24,39,.08);
      --maxw: 1120px;
    }

    .theme-dark{
      --bg: #0b1220;
      --fg: #e5e7eb;
      --muted: #9ca3af;
      --surface: #0f172a;
      --surface2:#111c33;
      --border: #1f2937;
      --shadow: 0 16px 40px rgba(0,0,0,.45);
    }

    *{ box-sizing:border-box; }
    html,body{ height:100%; }
    body{
      margin:0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background: linear-gradient(135deg, rgba(59,130,246,.08), rgba(34,197,94,.06)), var(--bg);
      color: var(--fg);
    }
    a{ color:inherit; text-decoration:none; }
    i[data-lucide]{ width:18px; height:18px; display:inline-block; vertical-align:middle; }

    /* ---------- Auth layout (login) ---------- */
    .auth-wrap{
      min-height: 100dvh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding: 24px;
    }
    .auth-card{
      width: min(520px, 100%);
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 22px;
    }
    .auth-title{
      display:flex; align-items:center; gap:10px;
      font-size: 18px; font-weight: 800;
      margin:0 0 8px 0;
    }
    .auth-sub{ color: var(--muted); font-size: 13px; margin:0 0 18px 0; }

    /* ---------- Form defaults ---------- */
    .form-row{ display:grid; grid-template-columns: 1fr; gap:12px; }
    label{ font-size: 13px; color: var(--muted); }
    input, select, textarea{
      width: 100%;
      padding: 10px 12px;
      border-radius: 12px;
      border: 1px solid var(--border);
      background: var(--surface2);
      color: var(--fg);
      outline: none;
    }
    input:focus, select:focus, textarea:focus{
      border-color: rgba(34,197,94,.65);
      box-shadow: 0 0 0 4px rgba(34,197,94,.18);
      background: var(--surface);
    }

    .btn{
      display:inline-flex; align-items:center; justify-content:center; gap:8px;
      padding: 9px 12px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--fg);
      cursor:pointer;
      font-size: 13px;
      transition: transform .08s ease, filter .08s ease, background .12s ease;
    }
    .btn:hover{ filter: brightness(1.02); }
    .btn:active{ transform: translateY(1px); }
    .btn-primary{
      background: var(--primary);
      border-color: transparent;
      color: #ffffff;
    }
    .btn-danger{
      background: var(--danger);
      border-color: transparent;
      color:#fff;
    }

    /* ---------- App layout ---------- */
    .layout{ display:flex; min-height: 100dvh; }

    aside.sidebar{
      position: fixed;
      inset: 0 auto 0 0;
      width: var(--sidebar-w);
      background: var(--surface);
      border-right: 1px solid var(--border);
      padding: 14px 12px;
      z-index: 60;
      display:flex;
      flex-direction:column;
      gap: 10px;
      transition: transform .2s ease;
    }

    .sidebar-header{
      display:flex; align-items:center; justify-content:space-between; gap:10px;
      padding: 8px 8px 4px;
    }
    .brand{
      display:flex; align-items:center; gap:10px;
      font-weight: 800;
    }
    .brand small{
      display:block;
      color: var(--muted);
      font-weight: 600;
      margin-top: 2px;
    }

    .nav-label{
      font-size: 11px;
      letter-spacing:.08em;
      text-transform: uppercase;
      color: var(--muted);
      margin: 10px 8px 4px;
    }
    .nav-group{ display:flex; flex-direction:column; gap:6px; }
    .nav-item{
      display:flex; align-items:center; gap:10px;
      padding: 10px 10px;
      border-radius: 999px;
      border: 1px solid transparent;
      color: var(--muted);
    }
    .nav-item:hover{
      background: var(--surface2);
      border-color: var(--border);
      color: var(--fg);
    }
    .nav-item.active{
      background: rgba(34,197,94,.12);
      border-color: rgba(34,197,94,.25);
      color: var(--fg);
    }

    .sidebar-footer{
      margin-top:auto;
      padding: 10px 8px 0;
      border-top: 1px dashed var(--border);
      color: var(--muted);
      font-size: 12px;
      display:flex; flex-direction:column; gap:8px;
    }

    .main{
      margin-left: var(--sidebar-w);
      flex:1;
      display:flex;
      flex-direction:column;
      min-height: 100dvh;
    }

    header.topbar{
      position: sticky;
      top:0;
      height: var(--topbar-h);
      display:flex;
      align-items:center;
      gap:10px;
      padding: 10px 18px;
      background: rgba(255,255,255,.72);
      border-bottom: 1px solid var(--border);
      backdrop-filter: blur(14px);
      z-index: 40;
    }
    .theme-dark header.topbar{
      background: rgba(15,23,42,.72);
    }

    .content{
      padding: 18px;
    }
    .container{
      max-width: var(--maxw);
      margin: 0 auto;
    }

    .page-head{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap: 12px;
      margin-bottom: 16px;
    }
    .page-title{
      display:flex;
      align-items:center;
      gap:10px;
      font-size: 18px;
      font-weight: 800;
      margin:0;
    }
    .page-sub{
      margin: 4px 0 0 28px;
      color: var(--muted);
      font-size: 13px;
    }

    .badge{
      display:inline-flex; align-items:center; gap:8px;
      padding: 7px 10px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--fg);
      font-size: 13px;
    }

    .overlay{
      position: fixed;
      inset: 0;
      background: rgba(2,6,23,.55);
      opacity:0;
      pointer-events:none;
      transition: opacity .15s ease;
      z-index: 50;
    }
    .overlay.visible{
      opacity:1;
      pointer-events:auto;
    }

    @media (max-width: 900px){
      aside.sidebar{ transform: translateX(-100%); }
      aside.sidebar.open{ transform: translateX(0); }
      .main{ margin-left: 0; }
      header.topbar{ padding: 10px 12px; }
    }
    @media (max-width: 640px){
      .btn .label{ display:none; }
    }
  </style>

  <script>
    // tema antes de pintar
    (function () {
      const key  = 'nh_theme';
      const pref = localStorage.getItem(key) || 'light';
      const root = document.documentElement;

      function setThemeClass(theme) {
        root.classList.remove('theme-dark', 'theme-light');
        root.classList.add(theme === 'dark' ? 'theme-dark' : 'theme-light');
      }

      if (pref === 'system') {
        const mm = window.matchMedia('(prefers-color-scheme: dark)');
        setThemeClass(mm.matches ? 'dark' : 'light');
      } else {
        setThemeClass(pref);
      }
    })();

    // lucide depois que DOM + script carregaram
    window.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();
    });
  </script>
</head>

<body>

<?php if ($isAuthPage): ?>

  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-title">
        <i data-lucide="heart-pulse"></i>
        <div>
          Sistema de Estágio da Saúde (PML)
          <small style="display:block;color:var(--muted);font-weight:600;">Acesso ao sistema</small>
        </div>
      </div>
      <p class="auth-sub">Informe suas credenciais para entrar.</p>

<?php else: ?>

  <div class="layout">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div class="brand">
          <i data-lucide="heart-pulse"></i>
          <div>
            <div>Health Internship</div>
            <small>Painel Admin</small>
          </div>
        </div>

        <button class="btn" id="btnSidebarClose" aria-label="Fechar menu">
          <i data-lucide="x"></i>
        </button>
      </div>

      <div class="nav-label">Menu</div>
      <nav class="nav-group">
        <a class="nav-item <?= ($currentController === 'user') ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=user&action=index">
          <i data-lucide="users"></i>
          <span class="label">Usuários</span>
        </a>

        <a class="nav-item <?= (in_array($currentController, ['institution'], true)) ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=institution&action=index">
          <i data-lucide="school"></i>
          <span class="label">Instituições</span>
        </a>

        <a class="nav-item <?= (in_array($currentController, ['course','courses'], true)) ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=course&action=index">
          <i data-lucide="book-open"></i>
          <span class="label">Cursos</span>
        </a>

        <a class="nav-item <?= (in_array($currentController, ['discipline'], true)) ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=discipline&action=index">
          <i data-lucide="book"></i>
          <span class="label">Disciplinas</span>
        </a>

        <a class="nav-item <?= (in_array($currentController, ['student','aluno'], true)) ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=student&action=index">
          <i data-lucide="graduation-cap"></i>
          <span class="label">Estudantes</span>
        </a>

        <a class="nav-item <?= (in_array($currentController, ['field'], true)) ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=field&action=index">
          <i data-lucide="briefcase"></i>
          <span class="label">Campos de estágio</span>
        </a>

        <a class="nav-item <?= (in_array($currentController, ['sector'], true)) ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=sector&action=index">
          <i data-lucide="layers"></i>
          <span class="label">Setores</span>
        </a>

        <a class="nav-item <?= (in_array($currentController, ['request'], true)) ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=request&action=index">
          <i data-lucide="file-text"></i>
          <span class="label">Solicitações de estágio</span>
        </a>
         
        <a class="nav-item <?= ($currentController === 'dashboard') ? 'active' : '' ?>"
           href="<?= $baseUrl ?>/?controller=dashboard&action=index">
          <i data-lucide="bar-chart-2"></i>
          <span class="label">Dashboard</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <?php if ($userName): ?>
          <div><strong>Sessão ativa</strong><br><?= h($userName)?><br><?= h($institutionName)?></div>
          <a class="nav-item"
             href="<?= $baseUrl ?>/?controller=user&action=changePassword&id=<?= (int)($_SESSION['user_id'] ?? 0) ?>">
            <i data-lucide="key"></i>
            <span class="label">Minha senha</span>
          </a>
        <?php else: ?>
          <div><strong>Sessão convidado</strong><br>Faça login para acessar todos os recursos.</div>
        <?php endif; ?>
        <div>Health Internship &copy; <?= date('Y') ?></div>
      </div>
    </aside>

    <div class="overlay" id="overlay"></div>

    <div class="main">
      <header class="topbar">
        <button class="btn" id="btnSidebar" aria-label="Alternar menu">
          <i data-lucide="menu"></i><span class="label">Menu</span>
        </button>

        <div style="flex:1"></div>

        <button class="btn" id="btnTheme" title="Tema">
          <i data-lucide="sun"></i>
        </button>

        <?php if ($userName): ?>
          <span class="badge">
            <i data-lucide="user"></i>
            <span><?= h($userName) ?></span>
          </span>
        <?php endif; ?>

        <a class="btn btn-danger" href="<?= $baseUrl ?>/?controller=user&action=logout">
          <i data-lucide="log-out"></i><span class="label">Logout</span>
        </a>
      </header>

      <main class="content">
        <div class="container">
          <div class="page-head">
            <div>
              <h1 class="page-title"><i data-lucide="<?= h($pageIcon) ?>"></i><?= h($pageTitle) ?></h1>
              <div class="page-sub"><?= h($pageSub) ?></div>
            </div>
          </div>

<?php endif; ?>
