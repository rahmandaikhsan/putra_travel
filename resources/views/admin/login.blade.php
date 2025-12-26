@extends('admin.layouts.appLogin')
@section('title', 'PT. Putra Sicincin Travel')
@section('content')

    <div class="min-vh-100 d-flex align-items-center justify-content-center position-relative overflow-hidden"
        style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);">

        <!-- Animated Background Circles -->
        <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden">
            <div class="position-absolute rounded-circle"
                style="width: 400px; height: 400px; background: rgba(59, 130, 246, 0.1); filter: blur(80px); top: -200px; left: -200px; animation: pulse 4s ease-in-out infinite;">
            </div>
            <div class="position-absolute rounded-circle"
                style="width: 400px; height: 400px; background: rgba(6, 182, 212, 0.1); filter: blur(80px); bottom: -200px; right: -200px; animation: pulse 4s ease-in-out infinite 1s;">
            </div>
        </div>

        <div class="container position-relative" style="z-index: 10;">
            <div class="row justify-content-center">
                <div class="col-xl-10 col-lg-11">

                    <!-- Main Card with Glass Effect -->
                    <div class="card border-0 shadow-lg overflow-hidden"
                        style="border-radius: 24px; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2);">
                        <div class="card-body p-0">
                            <div class="row g-0">

                                <!-- Left Side - Brand & Image -->
                                <div class="col-lg-6 d-none d-lg-block position-relative"
                                    style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(6, 182, 212, 0.9)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?crop=entropy&cs=tinysrgb&fit=crop&h=800&w=600'); background-size: cover; background-position: center;">
                                    <div class="h-100 d-flex flex-column justify-content-center align-items-center text-white p-5 position-relative"
                                        style="z-index: 2;">

                                        <!-- Logo/Icon -->
                                        <div class="mb-4 p-4 rounded-4 d-inline-flex align-items-center justify-content-center"
                                            style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); width: 100px; height: 100px;">
                                            <svg width="50" height="50" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <path d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                            </svg>
                                        </div>

                                        <h2 class="fw-bold mb-3 text-center" style="font-size: 2rem;">PT. Putra Sicincin
                                            Travel</h2>
                                        <p class="text-center mb-4 opacity-90" style="font-size: 1.1rem;">Layanan
                                            transportasi terpercaya dengan kemudahan pemesanan online dan kenyamanan
                                            perjalanan Anda.</p>

                                        <!-- Feature Points -->
                                        <div class="mt-4 w-100">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="me-3 rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.2);">
                                                    <svg width="20" height="20" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                </div>
                                                <span>Pemesanan Online 24/7</span>
                                            </div>
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="me-3 rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.2);">
                                                    <svg width="20" height="20" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                </div>
                                                <span>Armada Terawat & Modern</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3 rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.2);">
                                                    <svg width="20" height="20" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                </div>
                                                <span>Perjalanan Nyaman & Aman</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Side - Login Form -->
                                <div class="col-lg-6">
                                    <div class="p-5">

                                        <!-- Mobile Logo -->
                                        <div class="d-lg-none text-center mb-4">
                                            <div class="mb-3 p-3 rounded-4 d-inline-flex align-items-center justify-content-center mx-auto"
                                                style="background: rgba(59, 130, 246, 0.1); width: 80px; height: 80px;">
                                                <svg width="40" height="40" fill="none" stroke="#3b82f6" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                    <path d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                                </svg>
                                            </div>
                                            <h3 class="fw-bold text-white">PT. Putra Sicincin Travel</h3>
                                        </div>

                                        <div class="text-center mb-4">
                                            <h1 class="h3 fw-bold mb-2" style="color: #ffffff;">Selamat Datang Admin!</h1>
                                            <p class="text-white-50">Silahkan masukkan email dan password untuk login</p>
                                        </div>

                                        <form action="{{ route('loginAdmin.proses') }}" method="POST">
                                            @csrf

                                            <!-- Email Input -->
                                            <div class="mb-4">
                                                <label for="email" class="form-label text-white fw-medium">Email
                                                    Address</label>
                                                <div class="input-group">
                                                    <span class="input-group-text border-0"
                                                        style="background: rgba(255, 255, 255, 0.1); color: rgba(255, 255, 255, 0.6);">
                                                        <svg width="20" height="20" fill="none" stroke="currentColor"
                                                            stroke-width="2" viewBox="0 0 24 24">
                                                            <path
                                                                d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                                            </path>
                                                        </svg>
                                                    </span>
                                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                                        class="form-control border-0 py-3" placeholder="admin@example.com"
                                                        style="background: rgba(255, 255, 255, 0.1); color: #ffffff; border-top-right-radius: 12px; border-bottom-right-radius: 12px;"
                                                        required>
                                                </div>
                                                @error('email')
                                                    <div class="mt-2 d-flex align-items-center" style="color: #f87171;">
                                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"
                                                            class="me-1">
                                                            <path fill-rule="evenodd"
                                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                        <small>{{ $message }}</small>
                                                    </div>
                                                @enderror
                                            </div>

                                            <!-- Password Input -->
                                            <div class="mb-4">
                                                <label for="password"
                                                    class="form-label text-white fw-medium">Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text border-0"
                                                        style="background: rgba(255, 255, 255, 0.1); color: rgba(255, 255, 255, 0.6);">
                                                        <svg width="20" height="20" fill="none" stroke="currentColor"
                                                            stroke-width="2" viewBox="0 0 24 24">
                                                            <path
                                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                            </path>
                                                        </svg>
                                                    </span>
                                                    <input type="password" name="password" id="password"
                                                        class="form-control border-0 py-3" placeholder="••••••••"
                                                        style="background: rgba(255, 255, 255, 0.1); color: #ffffff; border-top-right-radius: 12px; border-bottom-right-radius: 12px;"
                                                        required>
                                                </div>
                                                @error('password')
                                                    <div class="mt-2 d-flex align-items-center" style="color: #f87171;">
                                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"
                                                            class="me-1">
                                                            <path fill-rule="evenodd"
                                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                        <small>{{ $message }}</small>
                                                    </div>
                                                @enderror
                                            </div>

                                            <!-- Remember Me -->
                                            <div class="mb-4 form-check">
                                                <input type="checkbox" name="remember" class="form-check-input"
                                                    id="remember"
                                                    style="background: rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.3);">
                                                <label class="form-check-label text-white-50" for="remember">
                                                    Ingat saya
                                                </label>
                                            </div>

                                            <!-- Login Button -->
                                            <button type="submit"
                                                class="btn w-100 py-3 fw-semibold mb-3 position-relative overflow-hidden"
                                                style="background: linear-gradient(135deg, #3b82f6, #06b6d4); border: none; border-radius: 12px; color: white; transition: all 0.3s ease;">
                                                <span class="position-relative" style="z-index: 2;">Login</span>
                                            </button>
                                            <!-- Back to Home Button -->
                                            <a href="{{ route('guest.beranda') }}"
                                                class="btn w-100 py-3 fw-semibold mb-3 d-flex align-items-center justify-content-center position-relative overflow-hidden"
                                                style="background: linear-gradient(135deg, #3b82f6, #06b6d4); border: none; border-radius: 12px; color: white; transition: all 0.3s ease;">
                                                <i class="fas fa-arrow-left me-2" style="z-index:2;"></i>
                                                <span class="position-relative" style="z-index:2;"> Kembali ke
                                                    Beranda</span>
                                            </a>


                                        </form>

                                        <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.2);">

                                        <!-- Footer Links -->
                                        <div class="text-center">
                                            <p class="text-white-50 small mb-2">Lupa Password?</p>
                                            <a href="#" class="text-decoration-none d-inline-flex align-items-center"
                                                style="color: #06b6d4;">
                                                <svg width="16" height="16" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24" class="me-2">
                                                    <path
                                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                <small class="fw-medium">Hubungi PT. Putra Sicincin Travel</small>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Footer Copyright -->
                    <div class="text-center mt-4">
                        <p class="text-white-50 small mb-0">© 2024 PT. Putra Sicincin Travel. Semua hak dilindungi.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes pulse {

            0%,
            100% {
                opacity: 0.4;
                transform: scale(1);
            }

            50% {
                opacity: 0.6;
                transform: scale(1.05);
            }
        }

        /* Input Focus Effects */
        .form-control:focus {
            background: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.3) !important;
        }

        .input-group-text {
            border-top-left-radius: 12px !important;
            border-bottom-left-radius: 12px !important;
        }

        /* Button Hover Effect */
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.4) !important;
        }

        /* Placeholder Color */
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Link Hover */
        a:hover {
            color: #22d3ee !important;
        }
    </style>

@endsection