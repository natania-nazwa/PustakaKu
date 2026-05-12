<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pustakaku</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f8f9fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-12 col-md-8 col-lg-5 col-xl-4">
            
            <!-- Card Login -->
            <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 15px;">
                
                <!-- Logo & Title -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center text-white me-2" style="background-color: #7445c7; width: 40px; height: 40px; border-radius: 10px;">
                            <i class="fa-solid fa-book-bookmark"></i>
                        </div>
                        <h3 class="mb-0 fw-bold" style="color: #7445c7; letter-spacing: 1px;">PUSTAKAKU</h3>
                    </div>
                    <p class="text-muted small">Selamat datang kembali! Silakan masuk ke akun Anda.</p>
                </div>

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="email@pustakaku.com" required autofocus 
                               style="padding: 12px; border-radius: 10px;">
                        @error('email')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label for="password" class="form-label fw-semibold small text-secondary">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="small text-decoration-none" style="color: #7445c7;">Lupa sandi?</a>
                            @endif
                        </div>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" 
                               placeholder="Masukkan kata sandi" required 
                               style="padding: 12px; border-radius: 10px;">
                        @error('password')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                        <label class="form-check-label small text-muted" for="remember_me">Ingat saya</label>
                    </div>

                    <!-- Tombol Masuk -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn text-white fw-bold shadow-sm" 
                                style="background-color: #7445c7; padding: 12px; border-radius: 10px;">
                            Masuk
                        </button>
                    </div>

                    <!-- Link Register -->
                    <div class="text-center small">
                        <span class="text-muted">Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none ms-1" style="color: #7445c7;">Daftar di sini</a>
                    </div>
                </form>
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-4 text-muted small">
                &copy; 2026 PUSTAKAKU | Kelola buku jadi lebih mudah.
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>