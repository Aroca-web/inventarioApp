<form id="formAddEquipo" class="mt-3" action="{{ route('admin.storeEquipo') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="tipoEquipo" class="form-label">Tipo de Equipo</label>
        <input type="text" class="form-control" id="tipoEquipo" name="name" placeholder="Ej: Portátil, Sobremesa, Monitor..." required>
    </div>
    <div class="text-end">
        <button type="submit" class="btn btn-primary"><i class="bi bi-floppy"></i> Guardar Equipo</button>
    </div>
</form>
