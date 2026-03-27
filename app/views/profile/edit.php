<!-- Navbar -->
<nav style="background:#000000; border-bottom:1px solid #1e1e1e; padding:.8rem 0;">
    <div class="container d-flex align-items-center justify-content-between">
        <span style="font-family:'Metal Mania',cursive; color:#e91e8c; font-size:1.3rem; letter-spacing:2px; display:flex; align-items:center; gap:.6rem;">
            <i class="bi bi-person-circle fs-4"></i>
            <span class="d-none d-md-inline">Mi perfil</span>
        </span>
        <div class="d-flex align-items-center gap-3">
            <span style="color:#aaa; font-size:.9rem; font-weight:600;">
                <?= htmlspecialchars($_SESSION['first_name']) ?>
            </span>
            <a href="<?= BASE_URL ?>/logout"
                style="width:35px; height:35px; border:1px solid #333; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#aaa; text-decoration:none; transition:border-color .2s, color .2s;"
                onmouseover="this.style.borderColor='#e91e8c';this.style.color='#e91e8c'"
                onmouseout="this.style.borderColor='#333';this.style.color='#aaa'"
                title="Cerrar sesión">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div style="border-radius:16px; overflow:hidden; box-shadow:0 8px 32px rgba(0,0,0,.6);">

                <!-- Header de la card -->
                <div style="background: linear-gradient(135deg, #1a0010, #e91e8c 200%); padding:2rem 2.5rem;">
                    <p style="color:rgba(255,255,255,.5); font-size:.75rem; letter-spacing:3px; text-transform:uppercase; margin-bottom:.3rem;">Cuenta</p>
                    <h2 style="font-family:'Metal Mania',cursive; color:#fff; font-size:1.8rem; letter-spacing:2px; margin:0;">Editar perfil</h2>
                </div>

                <!-- Body -->
                <div style="background:#1c1c1c; padding:2.5rem 2rem;">

                    <?php if (!empty($data['flash'])): ?>
                        <div style="background:rgba(233,30,140,.1); border:1px solid rgba(233,30,140,.3); color:#ff80c0; border-radius:8px; padding:.7rem 1rem; margin-bottom:1.5rem; font-size:.88rem; display:flex; justify-content:space-between; align-items:center;">
                            <?= htmlspecialchars($data['flash']['message']) ?>
                            <button onclick="this.parentElement.remove()" style="background:none; border:none; color:#ff80c0; font-size:1.1rem; cursor:pointer; padding:0 .3rem;">&times;</button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>/update_profile" method="POST" enctype="multipart/form-data">

                        <div style="margin-bottom:1.1rem;">
                            <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Nombre(s)</label>
                            <input type="text" name="first_name" required
                                value="<?= htmlspecialchars($data['user']['first_name'] ?? '') ?>"
                                style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                                onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                        </div>

                        <div style="margin-bottom:1.1rem;">
                            <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Apellidos</label>
                            <input type="text" name="last_name" required
                                value="<?= htmlspecialchars($data['user']['last_name'] ?? '') ?>"
                                style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                                onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                        </div>

                        <!-- Separador contraseña -->
                        <div style="border-top:1px solid #2a2a2a; margin:1.5rem 0;"></div>

                        <div style="margin-bottom:1.1rem;">
                            <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Contraseña actual</label>
                            <input type="password" name="current_password"
                                placeholder="Requerida solo si cambiarás la contraseña"
                                style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                                onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                        </div>

                        <div style="margin-bottom:1.1rem;">
                            <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Nueva contraseña</label>
                            <input type="password" name="password"
                                placeholder="Déjalo vacío si no deseas cambiarla"
                                style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                                onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                        </div>

                        <div style="margin-bottom:1.5rem;">
                            <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Confirmar contraseña</label>
                            <input type="password" name="password_confirm"
                                placeholder="Repite la nueva contraseña"
                                style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                                onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                        </div>

                        <!-- Separador foto -->
                        <div style="border-top:1px solid #2a2a2a; margin:1.5rem 0;"></div>

                        <div style="margin-bottom:2rem;">
                            <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.8rem;">Foto de perfil</label>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width:72px; height:72px; border-radius:50%; overflow:hidden; border:2px solid #e91e8c; flex-shrink:0; background:#242424; display:flex; align-items:center; justify-content:center;">
                                    <?php if (!empty($data['user']['profile_photo'])): ?>
                                        <img src="<?= htmlspecialchars($data['user']['profile_photo']) ?>" alt="Foto actual"
                                            style="width:100%; height:100%; object-fit:cover;">
                                    <?php else: ?>
                                        <i class="bi bi-person-fill fs-1" style="color:#e91e8c;"></i>
                                    <?php endif; ?>
                                </div>
                                <div style="flex:1;">
                                    <input type="file" name="profile_photo" accept="image/png, image/jpeg, image/webp"
                                        style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#aaa; padding:.55rem .8rem; font-family:'Nunito',sans-serif; font-size:.88rem; outline:none;">
                                    <p style="color:#555; font-size:.75rem; margin:.4rem 0 0;">Formatos: JPG, PNG, WEBP. Máx 2MB.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div style="display:flex; justify-content:flex-end; gap:.8rem;">
                            <a href="<?= BASE_URL ?>/home"
                                style="padding:.65rem 1.4rem; border:1px solid #333; border-radius:8px; color:#aaa; text-decoration:none; font-family:'Nunito',sans-serif; font-size:.9rem; transition:border-color .2s, color .2s;"
                                onmouseover="this.style.borderColor='#e91e8c';this.style.color='#e91e8c'"
                                onmouseout="this.style.borderColor='#333';this.style.color='#aaa'">
                                Cancelar
                            </a>
                            <button type="submit"
                                style="padding:.65rem 1.4rem; background:#e91e8c; border:none; border-radius:8px; color:#fff; font-family:'Metal Mania',cursive; font-size:1rem; letter-spacing:2px; cursor:pointer; box-shadow:0 4px 16px rgba(233,30,140,.35); transition:opacity .2s, transform .15s;"
                                onmouseover="this.style.opacity='.85';this.style.transform='translateY(-1px)'"
                                onmouseout="this.style.opacity='1';this.style.transform='translateY(0)'">
                                   Guardar cambios
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>