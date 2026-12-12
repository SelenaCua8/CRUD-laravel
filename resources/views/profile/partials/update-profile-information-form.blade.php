<div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100">
    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-person-vcard me-2 text-secondary"></i>Mis datos</h5>
    <p class="small text-muted">Actualizá tu nombre y tu email.</p>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success small py-2">Datos guardados.</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">Nombre</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 fw-bold">Guardar</button>
    </form>
</div>
