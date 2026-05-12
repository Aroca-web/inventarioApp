<form id="formAddLocalidad" class="mt-3" action="{{ route('admin.storeLocalidad') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nombreLocalidad" class="form-label">Nombre de Localidad</label>
        <input type="text" class="form-control" id="nombreLocalidad" name="name" placeholder="Ej: Automares Bellavista, Vialsur..." required>
    </div>
    <div class="mb-3">
        <label for="provinciaLocalidad" class="form-label">Provincia</label>
        <select class="form-select" id="provinciaLocalidad" name="provincia" required>
            <option value="" selected disabled>Selecciona provincia...</option>
            <option value="Sevilla">Sevilla</option>
            <option value="Madrid">Madrid</option>
            <option value="Almería">Almería</option>
            <option value="Otra">Otra</option>
        </select>
    </div>
    <div class="text-end">
        <button type="submit" class="btn btn-primary"><i class="bi bi-floppy"></i> Guardar Localidad</button>
    </div>
</form>
