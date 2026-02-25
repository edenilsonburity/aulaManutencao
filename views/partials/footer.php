<?php
// $isAuthPage, usamos para fechar o HTML corretamente.
// Caso não exista, assumimos "false" para não quebrar.
$isAuthPage = $isAuthPage ?? false;
?>

<?php if ($isAuthPage): ?>
      </div><!-- .auth-card -->
  </div><!-- .auth-wrap -->
<?php else: ?>
        </div><!-- .container (se existir no header) -->
      </main><!-- fecha .content -->
    </div><!-- fecha .main -->
  </div><!-- fecha .layout -->
<?php endif; ?>

<footer style="
    text-align:center;
    padding:18px;
    font-size:13px;
    color:var(--muted);
    border-top:1px solid var(--border);
    background:var(--surface);
    margin-top:20px;">
  <div style="margin-bottom:4px; color:var(--fg); font-weight:600;">
    Health Internship v1.0 © <?= date('Y') ?>
  </div>
</footer>

<script src="https://unpkg.com/imask"></script>

<script>
  // ===== THEME ENGINE =====
  const THEME_KEY = 'nh_theme';
  const mm = window.matchMedia('(prefers-color-scheme: dark)');

  function applyTheme(pref) {
    const root = document.documentElement;
    const btnTheme = document.getElementById('btnTheme');

    root.classList.remove('theme-dark', 'theme-light');

    let effective = pref;
    if (pref === 'system') effective = mm.matches ? 'dark' : 'light';

    root.classList.add(effective === 'dark' ? 'theme-dark' : 'theme-light');

    if (btnTheme) {
      btnTheme.innerHTML =
        (pref === 'system')
          ? (mm.matches ? '<i data-lucide="moon-star"></i>' : '<i data-lucide="sun-medium"></i>')
          : (pref === 'dark')
              ? '<i data-lucide="moon"></i>'
              : '<i data-lucide="sun"></i>';
    }

    if (window.lucide) lucide.createIcons();
  }

  function cycleTheme() {
    const cur = localStorage.getItem(THEME_KEY) || 'light';
    const next = cur === 'light' ? 'dark' : cur === 'dark' ? 'system' : 'light';
    localStorage.setItem(THEME_KEY, next);
    applyTheme(next);
  }

  mm.addEventListener('change', () => {
    const pref = localStorage.getItem(THEME_KEY) || 'light';
    if (pref === 'system') applyTheme('system');
  });

  document.addEventListener('DOMContentLoaded', () => {
    // aplica tema
    applyTheme(localStorage.getItem(THEME_KEY) || 'light');

    // lucide
    if (window.lucide) lucide.createIcons();

    // sidebar (só se existir)
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('overlay');
    const btnOpen  = document.getElementById('btnSidebar');
    const btnClose = document.getElementById('btnSidebarClose');
    const btnTheme = document.getElementById('btnTheme');

    function isDesktop() {
      return window.matchMedia('(min-width:1024px)').matches;
    }
    function openMobile() {
      if (!sidebar || !overlay) return;
      sidebar.classList.add('open');
      overlay.classList.add('visible');
      document.body.classList.add('sidebar-open');
    }
    function closeMobile() {
      if (!sidebar || !overlay) return;
      sidebar.classList.remove('open');
      overlay.classList.remove('visible');
      document.body.classList.remove('sidebar-open');
    }

    btnOpen && btnOpen.addEventListener('click', () => {
      if (!sidebar) return;
      if (isDesktop()) {
        document.documentElement.classList.toggle('sidebar-collapsed');
      } else {
        sidebar.classList.contains('open') ? closeMobile() : openMobile();
      }
    });

    btnClose && btnClose.addEventListener('click', closeMobile);
    overlay && overlay.addEventListener('click', closeMobile);

    if (sidebar) {
      sidebar.querySelectorAll('a').forEach(a =>
        a.addEventListener('click', () => { if (!isDesktop()) closeMobile(); })
      );
    }

    btnTheme && btnTheme.addEventListener('click', cycleTheme);

    // ===== PHONE MASK (padrao BR): (11) 99999-9999 ou (11) 9999-9999 =====
    // Aplica em inputs com:
    // - name="phone" ou name="cellphone"
    // - name que termina com "_phone"
    // - class="phone-mask"
    // - data-mask="phone"
    function attachPhoneMask(input) {
      if (!input || input.dataset.phoneMasked === '1') return;
      input.dataset.phoneMasked = '1';

      IMask(input, {
        mask: [
          { mask: '(00) 0000-0000' },
          { mask: '(00) 00000-0000' }
        ],
        dispatch: function (appended, dynamicMasked) {
          const number = (dynamicMasked.value + appended).replace(/\D/g, '');
          // 11 digitos => celular (9 na frente), 10 digitos => fixo
          return number.length > 10
            ? dynamicMasked.compiledMasks[1]
            : dynamicMasked.compiledMasks[0];
        }
      });
    }

    document
      .querySelectorAll(
        "input[name='phone'], input[name='cellphone'], input[name$='_phone'], input.phone-mask, input[data-mask='phone']"
      )
      .forEach(attachPhoneMask);


    function attachCpfMask(input) {
      if (!input || input.dataset.cpfMasked === '1') return;
      input.dataset.cpfMasked = '1';

      IMask(input, { mask: '000.000.000-00' });
    }

    document
      .querySelectorAll("input[name='cpf'], input[name$='_cpf'], input.cpf-mask, input[data-mask='cpf']")
      .forEach(attachCpfMask);

  });
</script>

</body>
</html>
