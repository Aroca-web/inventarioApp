<form action="{{ route('admin.storeUsuario') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="userName" class="form-label">Nombre del Usuario</label>
        <input type="text" class="form-control" id="userName" name="name" placeholder="Ej. Juan Pérez" required>
    </div>
    <div class="mb-3">
        <label for="userEmail" class="form-label">Correo Electrónico</label>
        <input type="email" class="form-control" id="userEmail" name="email" placeholder="Ej. juan@empresa.com" required>
    </div>
    <div class="mb-3">
        <label for="userPassword" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="userPassword" name="password" required>
    </div>
    <div class="mb-3">
        <label for="userRole" class="form-label">Tipo de Perfil</label>
        <select class="form-select" id="userRole" name="role" required>
            <option value="user">Usuario normal</option>
            <option value="super_admin">Super Administrador</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-person-plus"></i> Añadir Usuario</button>
</form>
