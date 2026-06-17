<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Quiz Application</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.perfect-scrollbar/1.5.5/perfect-scrollbar.min.js" integrity="sha512-X41/A5OSxoi5uqtS6Krhqz8QyyD8E/ZbN7B4IaBSgqPLRbWVuXJXr9UwOujstj71SoVxh5vxgy7kmtd17xrJRw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://unpkg.com/@popperjs/core@2" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <link rel="stylesheet" href="{{ asset('assets/css/library/material.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
   
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f4ff, #f3e8ff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden;
        }
        .login-wrapper {
            width: 95%;
            max-width: 1080px;
            height: 580px;
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            display: flex;
            overflow: hidden;
        }
        .login-form-side {
            width: 52%;
            padding: 70px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form-side h1 {
            font-size: 2.6rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }
        .login-form-side .subtitle {
            color: #6b7280;
            font-size: 1.1rem;
            margin-bottom: 40px;
        }
        .form-control {
            height: 58px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 0 20px;
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
            outline: none;
        }

        /* ✅ PASSWORD TOGGLE WRAPPER */
        .password-wrapper {
            position: relative;
        }
        .password-wrapper .form-control {
            padding-right: 52px;
        }
        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            background: none;
            border: none;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }
        .toggle-password:hover {
            color: #6d28d9;
        }

        .btn-signin {
            height: 58px;
            background: linear-gradient(135deg, #6d28d9, #a855f7);
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            margin-top: 10px;
            transition: all 0.4s ease;
        }
        .btn-signin:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(109, 40, 217, 0.4);
        }
        .links {
            margin-top: 25px;
            text-align: center;
            font-size: 0.98rem;
        }
        .links a {
            color: #6d28d9;
            text-decoration: none;
        }
        .links a:hover {
            text-decoration: underline;
        }
        .login-image-side {
            width: 50%;
            display: flex;
            padding: 40px;
        }
        .login-image-side img {
            max-width: 100%;
            max-height: 520px;
            object-fit: contain;
            animation: floatAnimation 6s ease-in-out infinite;
        }
        @keyframes floatAnimation {
            0%, 100% { transform: translateY(0) rotate(1deg); }
            50% { transform: translateY(-30px) rotate(-1deg); }
        }
        @media (max-width: 992px) {
            .login-wrapper {
                flex-direction: column;
                height: auto;
                min-height: 620px;
            }
            .login-form-side, .login-image-side {
                width: 100%;
            }
            .login-form-side {
                padding: 50px 30px;
            }
            .login-image-side {
                padding: 40px 20px;
                min-height: 280px;
            }
        }
        .login-right {
            width: 50%;
            display: flex;
            padding: 10px;
        }
        @keyframes floatImg {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .login-content h1 {
            font-size: 48px;
            font-weight: 600;
            color: #111;
            margin-bottom: 15px;
        }
        .tagline {
            font-size: 16px;
            color: #6c757d;
            letter-spacing: 0.5px;
        }
        .tagline span {
            margin: 0 4px;
        }
    </style>
</head>
<body class="mt-0">

    @include('toaster')

    <div class="login-wrapper">
        
        <!-- LEFT: Form Side -->
        <div class="login-form-side">
            <h1>Welcome to Quiz Application</h1>
            <p class="tagline">
                Assess Skills<span>•</span>Evaluate Talent <span>•</span>Hire Smart
            </p>
            
            <form id="login_user_form" method="POST">
                @csrf
                <div class="mb-4">
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email Address"
                           required>
                </div>
                <small class="text-danger error-text email_error"></small>

                {{-- ✅ Password with Show/Hide Toggle --}}
                <div class="mb-4 password-wrapper">
                    <input type="password"
                           name="password"
                           id="passwordField"
                           class="form-control"
                           placeholder="Password"
                           required>
                    <button type="button" class="toggle-password" id="togglePassword">
                        {{-- Eye Icon (password hidden) --}}
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        {{-- Eye-Off Icon (password visible) --}}
                        <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             style="display:none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                <small class="text-danger error-text password_error"></small>

                <button type="button" class="btn btn-signin w-100 login_user">
                    Sign In
                </button>

                <div class="links">
                    <a href="{{ route('showRegistration') }}">Create Account</a> |
                    <a href="{{ route('showForgotPassword') }}">Forgot Password?</a>
                </div>
            </form>
        </div>

        <!-- RIGHT: Image Side -->
        <div class="login-image-side">
            <img src="{{ asset('assets/images/login.png') }}"
                 alt="Register Illustration"
                 style="max-width: 85%; height: auto;">
        </div>

    </div>

    <script src="{{ asset('assets/js/library/material.js') }}"></script>

    <script>
    $(document).ready(function() {

        // ✅ Password Show/Hide Toggle
        $('#togglePassword').on('click', function() {
            let $field = $('#passwordField');
            let type = $field.attr('type') === 'password' ? 'text' : 'password';
            $field.attr('type', type);

            if (type === 'text') {
                $('#eyeIcon').hide();
                $('#eyeOffIcon').show();
            } else {
                $('#eyeIcon').show();
                $('#eyeOffIcon').hide();
            }
        });

        $(document).on('click', '.login_user', function () {
            let formData = $('#login_user_form').serialize();
            $('.error-text').text('');
            
            $.ajax({
                url: "{{ route('ajax.login') }}",
                type: "POST",
                data: formData,
                beforeSend: function () {
                    $('.login_user').text('Please wait...').prop('disabled', true);
                },
                success: function (response) {
                    if (response.status) {
                        showToaster('success', response.message);
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    }
                },
                complete: function () {
                    $('.login_user').text('Sign In').prop('disabled', false);
                }
            });
        });
    });
    </script>

</body>
</html>