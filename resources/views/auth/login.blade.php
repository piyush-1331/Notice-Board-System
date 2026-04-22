<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In | College Notice Board</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    
    <!-- Load jQuery from CDN for explicit jQuery functionality -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-light d-flex align-items-center py-5 min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5 col-xl-4">
                
                <!-- Notice Board Logo & Header -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex bg-primary text-white p-3 rounded-circle shadow-sm mb-3" style="width: 60px; height: 60px; align-items: center; justify-content: center;">
                        <span class="fs-2 fw-bold">N</span>
                    </div>
                    <h1 class="h3 fw-bold text-dark mb-1">Welcome Back</h1>
                    <p class="text-muted">Sign in to the Notice Board</p>
                </div>

                <!-- Login Card -->
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            
                            <!-- Email Input -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold text-dark">Institutional Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                       class="form-control form-control-lg @error('email') is-invalid @enderror"
                                       placeholder="student@college.edu">
                                @error('email') 
                                    <div class="invalid-feedback fw-semibold">{{ $message }}</div> 
                                @enderror
                            </div>

                            <!-- Password Input -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold text-dark">Password</label>
                                <input type="password" name="password" id="password" required
                                       class="form-control form-control-lg @error('password') is-invalid @enderror"
                                       placeholder="••••••••">
                                @error('password') 
                                    <div class="invalid-feedback fw-semibold">{{ $message }}</div> 
                                @enderror
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label text-muted small" for="remember">
                                        Remember me
                                    </label>
                                </div>
                                <a href="#" id="forgotPasswordLink" class="text-primary text-decoration-none small fw-semibold" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password?</a>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3">
                                    Sign In
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

               
                <!-- Footer -->
                <div class="text-center mt-5">
                    <p class="text-muted small">&copy; {{ date('Y') }} College Networks. All rights reserved.</p>
                </div>

            </div>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="forgotPasswordModalLabel">Reset Your Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-4">Enter your institutional email address and we'll send the password of the account to this email.</p>
                    <form id="forgotPasswordForm">
                        <div class="mb-4">
                            <label for="forgotEmail" class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control form-control-lg" id="forgotEmail" required placeholder="student@college.edu">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3">
                                Send Password
                            </button>
                        </div>
                    </form>
                    <div id="forgotPasswordAlertArea" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- jQuery logic for Fake Forgot Password -->
    <script>
        $(document).ready(function() {
            $('#forgotPasswordForm').on('submit', function(e) {
                e.preventDefault();
                
                let email = $('#forgotEmail').val();
                let alertHtml = `
                    <div class="alert alert-success alert-dismissible fade show fw-semibold" role="alert">
                        <strong>Success!</strong> The password of the account has been sent to ${email}.
                    </div>
                `;
                
                if(email) {
                    // Show alert inside the modal
                    $('#forgotPasswordAlertArea').html(alertHtml);
                    
                    // Reset the form input
                    $(this)[0].reset();
                    
                    // Automatically close the modal after 3 seconds
                    setTimeout(function() {
                        $('#forgotPasswordModal .btn-close').click();
                        // Clear the alert area for next time
                        setTimeout(() => $('#forgotPasswordAlertArea').empty(), 500);
                    }, 3000);
                }
            });
            
            // Clear alert if modal is manually closed
            $('#forgotPasswordModal').on('hidden.bs.modal', function () {
                $('#forgotPasswordAlertArea').empty();
                $('#forgotPasswordForm')[0].reset();
            });
        });
    </script>
</body>
</html>
