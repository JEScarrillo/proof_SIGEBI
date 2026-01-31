<?php
$menu = [
    "dashboard" => ["label" => "Dashboard","icon"  => "","url"   => "../pages/dashboard.php"],
    "Worked" => ["label" => "Area de Trabajo","icon"  => "","submenu" => [
        "Make_Report" => ["label" => "llenar Reporte","url"   => "../pages/form_report.php"],
        "Report_History" => ["label" => "Historico de Reportes","url"   => "../pages/report_history.php"]
                                                                    ]],
    "usuario" => ["label" => "Usuarios","url"   => "../pages/user.php"],
];
?>

<aside class="sidebar">
  <nav>
    <a class="logo">SIGEBI</a>
    <ul class="nav">

      <?php foreach ($menu as $key => $item): ?>
        <?php if (isset($item['submenu'])): ?>
          <!-- ITEM CON SUBMENÚ -->
          <li class="nav-group <?= (strpos($currentPage, $key) === 0) ? 'open' : '' ?>">
            <button class="nav-item has-submenu">
              <?= $item['label'] ?>
              <span class="arrow">▸</span>
            </button>

            <ul class="submenu">
              <?php foreach ($item['submenu'] as $subKey => $subItem): ?>
                <li>
                  <a href="<?= $subItem['url'] ?>"
                     class="nav-subitem <?= ($currentPage == $subKey) ? 'active' : '' ?>">
                     <?= $subItem['label'] ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>

        <?php else: ?>
          <!-- ITEM NORMAL -->
          <li>
            <a href="<?= $item['url'] ?>"
               class="nav-item <?= ($currentPage == $key) ? 'active' : '' ?>">
               <?= $item['label'] ?>
            </a>
          </li>
        <?php endif; ?>

      <?php endforeach; ?>

    </ul>
  </nav>
</aside>
