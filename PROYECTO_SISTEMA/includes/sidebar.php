        <?php require_once "../includes/autoh.php"; ?>
        
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="../pages/dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                AREA DE TRABAJO
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <!-- SECCIÓN: GENERAR REPORTES -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseReportes" aria-expanded="false" aria-controls="collapseReportes">
                                        GENERAR REPORTES
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>

                                    <div class="collapse" id="collapseReportes" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="../pages/form_reporte.php">REPORTE DE MTTO</a>
                                            <a class="nav-link" href="../pages/li_reportes.php">REALIZADOS</a>
                                            <a class="nav-link" href="../pages/li_reportes_firmados.php">FIRMADOS</a>
                                            <a class="nav-link" href="../pages/historico_reportes.php">HISTORICO</a>
                                        </nav>
                                    </div>

                                    <!-- SECCIÓN: EQUIPOS -->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" 
                                    data-bs-target="#collapseEquipos" aria-expanded="false" aria-controls="collapseEquipos">
                                        EQUIPOS
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>

                                    <div class="collapse" id="collapseEquipos" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="../pages/edit_bd.php">EDIT BD</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            
                            <div class="sb-sidenav-menu-heading">Addons</div>
                            <!--<a class="nav-link" href="charts.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Charts
                            </a>
                            <a class="nav-link" href="tables.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Tables
                            </a>-->
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Start Bootstrap
                    </div>
                </nav>
            </div>