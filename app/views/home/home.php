<!-- Barra de navegación a lo largo de toda la pantalla -->
<nav class="navbar navbar-expand-lg navbar-dark shadow sticky-top"
     style="background-color:#0b0b0b; width:100%;">

    <div class="container-fluid">

        <!-- Logo -->
        <span class="navbar-brand d-flex align-items-center mb-0 h1 fs-5 text-uppercase text-light">
           <i class="bi bi-music-note-beamed me-3 fs-3" style="color:#ff2e88;"></i>
            <span class="ms-2">PEEP LOVERS</span>
        </span>

        <!-- Botón móvil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

            <div class="d-flex align-items-center">

                <!-- Foto -->
                <?php if (!empty($data['profile_photo'])): ?>
                    <img src="<?= htmlspecialchars($data['profile_photo']) ?>"
                        class="rounded-circle me-2"
                        style="width:38px;height:38px;border:2px solid #ff2e88;">
                <?php else: ?>
                    <div class="rounded-circle d-flex justify-content-center align-items-center me-2"
                        style="width:38px;height:38px;background:#1a1a1a;color:#ff2e88;border:2px solid #ff2e88;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                <?php endif; ?>

                <!-- Nombre -->
                <span class="navbar-text text-light fw-medium me-4">
                    hey <?= htmlspecialchars($data['first_name']) ?>
                </span>

                <!-- Perfil -->
                <a href="<?= BASE_URL ?>/profile"
                    class="btn btn-outline-light btn-sm rounded-circle d-flex justify-content-center align-items-center me-2"
                    style="width:35px;height:35px;border-color:#ff2e88;color:#ff2e88;">
                    <i class="bi bi-person-gear"></i>
                </a>

                <!-- Salir -->
                <a href="<?= BASE_URL ?>/logout"
                    class="btn btn-outline-light btn-sm rounded-circle d-flex justify-content-center align-items-center"
                    style="width:35px;height:35px;border-color:#ff2e88;color:#ff2e88;">
                    <i class="bi bi-box-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>
</nav>

<!-- Panel principal -->
<div class="container my-5 fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card border-0 shadow-lg" style="border-radius:15px;overflow:hidden;background:#111;">

                <!-- Encabezado -->
                <div class="p-5 text-white"
                    style="background:linear-gradient(135deg,#000,#ff2e88);">
                    <h2 class="fw-bold mb-2">Welcome little peep</h2>
                    <p style="opacity:.8;">"When I die, you will love me."</p>
                </div>

                <!-- Cuerpo -->
                <div class="card-body p-5">

                    <h4 class="fw-bold mb-4 text-light">¿Qué quieres hacer hoy?</h4>

                    <div class="row g-4">

                        <?php
                        $opciones = [
                            ['titulo'=>'Registrar bienes','icono'=>'bi-pc-display'],
                            ['titulo'=>'Resguardos','icono'=>'bi-file-earmark-person'],
                            ['titulo'=>'Ubicaciones','icono'=>'bi-geo-alt-fill'],
                            ['titulo'=>'Bajas','icono'=>'bi-journal-x'],
                            ['titulo'=>'Movimientos','icono'=>'bi-arrow-left-right'],
                            ['titulo'=>'Mantenimiento','icono'=>'bi-tools'],
                            ['titulo'=>'Préstamos','icono'=>'bi-calendar-check'],
                            ['titulo'=>'Reportes','icono'=>'bi-file-earmark-bar-graph']
                        ];

                        foreach ($opciones as $opcion): ?>

                        <div class="col-md-3 col-sm-6">

                            <div class="card h-100 text-center menu-card border-0 shadow"
                                style="border-radius:12px;background:#1a1a1a;color:white;cursor:pointer;transition:.3s;">

                                <div class="card-body py-4 d-flex flex-column justify-content-center align-items-center">

                                    <div class="mb-3 d-flex justify-content-center align-items-center"
                                        style="width:60px;height:60px;border-radius:50%;background:#ff2e8820;color:#ff2e88;">

                                        <i class="bi <?= htmlspecialchars($opcion['icono']) ?> fs-2"></i>

                                    </div>

                                    <h6 class="fw-bold mb-0">
                                        <?= htmlspecialchars($opcion['titulo']) ?>
                                    </h6>

                                </div>

                            </div>

                        </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>


<style>

/* efecto hover aesthetic */
.menu-card:hover{
transform:translateY(-5px);
box-shadow:0 0 20px #ff2e88;
}

/* fondo general */
body{
background:#0a0a0a;
}

</style>