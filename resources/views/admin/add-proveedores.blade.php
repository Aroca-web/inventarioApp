<form id="formAddProveedor" class="mt-3" action="{{ route('admin.storeProveedor') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="nombreProveedor" class="form-label">Nombre del Proveedor</label>
        <input type="text" class="form-control" id="nombreProveedor" name="name" placeholder="Ej: Amazon, PcComponentes, Orange..." required>
    </div>
    <div class="text-end">
        <button type="submit" class="btn btn-primary"><i class="bi bi-floppy"></i> Guardar Proveedor</button>
    </div>
</form>
