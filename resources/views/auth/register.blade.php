<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pustakaku</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f8f9fb; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-12 col-md-8 col-lg-5 col-xl-4">
            
            <!-- Card dengan Shadow dan Border-Radius khas Dashboard -->
            <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 15px;">
                
                <!-- Logo & Title -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center text-white me-2" style="background-color: #7445c7; width: 40px; height: 40px; border-radius: 10px;">
                            <i class="fa-solid fa-book-bookmark"></i>
                        </div>
                        <h3 class="mb-0 fw-bold" style="color: #7445c7; letter-spacing: 1px;">PUSTAKAKU</h3>
                    </div>
                    <p class="text-muted small">Buat akun untuk mulai mengelola perpustakaan Anda.</p>
                </div>

                <!-- Form Registrasi -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small text-secondary">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Masukkan nama Anda" required autofocus 
                               style="padding: 12px; border-radius: 10px;">
                        @error('name')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="email@pustakaku.com" required 
                               style="padding: 12px; border-radius: 10px;">
                        @error('email')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small text-secondary">Kata Sandi</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" 
                               placeholder="Minimal 8 karakter" required 
                               style="padding: 12px; border-radius: 10px;">
                        @error('password')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small text-secondary">Konfirmasi Kata Sandi</label>
                        <input type="password" class="form-control shadow-none" 
                               id="password_confirmation" name="password_confirmation" 
                               placeholder="Ulangi kata sandi" required 
                               style="padding: 12px; border-radius: 10px;">
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn text-white fw-bold shadow-sm" 
                                style="background-color: #7445c7; padding: 12px; border-radius: 10px;">
                            Daftar Sekarang
                        </button>
                    </div>

                    <!-- Link Login -->
                    <div class="text-center small">
                        <span class="text-muted">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none ms-1" style="color: #7445c7;">Masuk di sini</a>
                    </div>
                </form>
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-4 text-muted small">
                &copy; 2026 PUSTAKAKU | Dibuat dengan semangat belajar.
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>