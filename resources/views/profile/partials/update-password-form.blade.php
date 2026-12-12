<div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100">
    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-key me-2 text-secondary"></i>Cambiar contraseña</h5>
    <p class="small text-muted">Usá una contraseña larga, de 8 caracteres como mínimo.</p>

    @if (session('status') === 'password-updated')
        <div class="alert alert-success small py-2">Contraseña actualizada.</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="current_password" class="form-label small fw-semibold">Contraseña actual</label>
            <input id="current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
            @error('current_password', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Nueva contraseña</label>
            <input id="password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
            @error('password', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label small fw-semibold">Repetir nueva contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 fw-bold">Actualizar contraseña</button>
    </form>
</div>
