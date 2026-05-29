<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Login - Texas Travels Portal</title>
    
    <link rel="shortcut icon" type="image/png" href="{{ asset('admin/images/favicon.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #886CC0;
            --primary-hover: #7356b0;
            --bg-color: #f1f2f7;
            --text-dark: #3e4b5b;
            --text-muted: #888;
        }
        
        body {
            background-color: var(--bg-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', 'Roboto', Helvetica, Arial, sans-serif;
        }
        
        .login-wrapper {
            width: 100%;
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.05);
            background: #ffffff;
            padding: 40px;
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* Logo Styling */
        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .logo-icon {
            width: 55px;
            height: 55px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 900;
            font-size: 30px;
            margin-right: 15px;
        }
        
        .logo-text h2 {
            font-weight: 800;
            color: #3f4254;
            margin: 0;
            font-size: 24px; /* Adjusted size for longer text */
            line-height: 1;
            text-transform: uppercase;
        }
        
        .logo-text p {
            font-size: 11px;
            color: #999;
            margin: 4px 0 0 0;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h3 {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 22px;
        }

        /* Form Styling */
        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
            font-size: 15px;
        }
        
        .form-control {
            height: 55px;
            border-radius: 10px;
            border: 1px solid #e1e1e1;
            background: #fff;
            font-size: 15px;
            padding: 10px 20px;
            color: #555;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: none;
            background: #fff;
        }
        
        .form-control::placeholder {
            color: #b5b5b5;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            height: 55px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 18px;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }
        
        /* Checkbox and Links */
        .form-check-input {
            width: 20px;
            height: 20px;
            border: 1px solid #d1d1d1;
            border-radius: 4px;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .form-check-label {
            color: #888;
            font-size: 15px;
            padding-left: 5px;
            padding-top: 1px;
        }
        
        .forgot-link {
            color: #888;
            text-decoration: none;
            font-size: 15px;
        }
        
        .forgot-link:hover {
            color: var(--primary-color);
        }

        /* Password Toggle */
        .password-group {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            background: none;
            border: none;
            cursor: pointer;
            z-index: 10;
        }

        /* Footer */
        .auth-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
            color: #888;
        }
        
        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="login-wrapper">
            <div class="card">
                <div class="logo-area">
                    <div class="logo-icon">
                        <span>T</span>
                    </div>
                    <div class="logo-text">
                        <h2>TEXAS TRAVELS</h2>
                        <p>Operational Portal</p>
                    </div>
                </div>

                <div class="login-header">
                    <h3>Sign in your account</h3>
                </div>

                @if (session('status'))
                    <div class="alert alert-success mb-4">
                        {{ session('status') }}
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="email" class="form-label">Username</label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autocomplete="email" 
                               autofocus
                               placeholder="Enter username">
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="password-group">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password"
                                   placeholder="••••••">
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Remember my preference
                            </label>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Forgot Password?
                            </a>
                        @endif
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary" id="loginButton">
                            <span id="loginText">Sign In</span>
                            <span id="loginSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </div>
                </form>

                </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Password visibility toggle
            $('#togglePassword').click(function() {
                const passwordInput = $('#password');
                const icon = $(this).find('i');
                
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                }
            });
            
            // Loading state
            $('#loginForm').submit(function() {
                const button = $('#loginButton');
                const text = $('#loginText');
                const spinner = $('#loginSpinner');
                
                button.prop('disabled', true);
                text.text('');
                spinner.removeClass('d-none');
            });
        });
    </script>
</body>
</html>