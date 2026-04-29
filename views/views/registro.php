<?php include 'modules/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 shadow p-4 rounded bg-light">
            <h2 class="text-center mb-4">Registro de Suscriptor</h2>
            <form action="../controllers/UsuarioController.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre Completo</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Crear Cuenta</button>
            </form>
        </div>
    </div>
</div>

<?php include 'modules/footer.php'; ?>
