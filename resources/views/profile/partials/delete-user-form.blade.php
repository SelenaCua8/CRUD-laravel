<div class="card border-0 shadow-sm rounded-3 bg-white p-4 border-start border-danger border-4">
    <h5 class="fw-bold text-danger mb-1"><i class="bi bi-person-x me-2"></i>Eliminar mi cuenta</h5>
    <p class="small text-muted">Se borran tu cuenta y todo lo que hayas publicado o comentado. No se puede deshacer.</p>

    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('¿Seguro que querés eliminar tu cuenta?');">
        @csrf
        @method('DELETE')

        <div class="mb-3">
            <label for="delete_password" class="form-label small fw-semibold">Confirmá con tu contraseña</label>
            <input id="delete_password" name="password" type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" required>
            @error('password', 'userDeletion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold">Eliminar cuenta</button>
    </form>
</div>
