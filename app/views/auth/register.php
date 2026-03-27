<div class="container d-flex justify-content-center align-items-center flex-grow-1 py-4">
    <div style="width:100%; max-width:550px; background:#1c1c1c; border-radius:16px; padding:2.5rem 2rem; box-shadow:0 8px 32px rgba(0,0,0,.6);">

        <div class="text-center mb-4">
            <img src="<?= BASE_URL ?>/public/img/f1_logo.jpg?v=<?= time() ?>" alt="Logo UPA" class="img-fluid mb-3"
                style="max-height:180px; border-radius:10px;">
            <h3 style="font-family:'Metal Mania',cursive; color:#e91e8c; font-size:2rem; letter-spacing:2px; margin-bottom:.2rem;">
                Registro de usuario
            </h3>
            <p style="color:#666; font-size:.78rem; letter-spacing:3px; text-transform:uppercase; margin:0;">LIL PEEP</p>
        </div>

        <?php if (!empty($data['error'])): ?>
            <div style="background:rgba(233,30,140,.1); border:1px solid rgba(233,30,140,.3); color:#ff80c0; border-radius:8px; padding:.7rem 1rem; margin-bottom:1.2rem; text-align:center; font-size:.88rem;">
                <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/process_register" method="POST" id="formRegistro" onsubmit="return validarRegistro()">

            <div class="row">
                <div class="col-md-6" style="margin-bottom:1.1rem;">
                    <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Nombre(s)</label>
                    <input type="text" name="first_name" id="first_name" required
                        class="text-uppercase"
                        style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                        onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                </div>
                <div class="col-md-6" style="margin-bottom:1.1rem;">
                    <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Apellidos</label>
                    <input type="text" name="last_name" id="last_name" required
                        class="text-uppercase"
                        style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                        onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                </div>
            </div>

            <div style="margin-bottom:1.1rem;">
                <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Correo electrónico</label>
                <input type="email" name="email" id="email" required placeholder="correo@upatlacomulco.edu.mx"
                    style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                    onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
            </div>

            <div style="margin-bottom:1.8rem;">
                <label style="display:block; color:#aaa; font-size:.78rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:.5rem;">Contraseña</label>
                <input type="password" name="password" id="password" required
                    style="width:100%; background:#242424; border:1px solid #333; border-radius:8px; color:#fff; padding:.65rem 1rem; font-family:'Nunito',sans-serif; font-size:.95rem; outline:none; transition:border-color .2s;"
                    onfocus="this.style.borderColor='#e91e8c'" onblur="this.style.borderColor='#333'">
                <p style="color:#555; font-size:.78rem; margin:.5rem 0 0;">Mínimo 6 caracteres, una mayúscula, una minúscula y un número.</p>
            </div>

            <button type="submit"
                style="width:100%; background:#e91e8c; border:none; border-radius:10px; color:#fff; padding:.8rem; font-family:'Metal Mania',cursive; font-size:1.1rem; letter-spacing:3px; cursor:pointer; box-shadow:0 4px 20px rgba(233,30,140,.4); transition:opacity .2s, transform .15s;"
                onmouseover="this.style.opacity='.85';this.style.transform='translateY(-1px)'"
                onmouseout="this.style.opacity='1';this.style.transform='translateY(0)'">
                Crear cuenta
            </button>
        </form>

        <div style="text-align:center; margin-top:1.5rem;">
            <p style="color:#555; font-size:.88rem; margin:0;">
                ¿Ya tienes cuenta?
                <a href="<?= BASE_URL ?>/login" style="color:#e91e8c; font-weight:700; text-decoration:none;">
                    Inicia sesión
                </a>
            </p>
        </div>

    </div>
</div>