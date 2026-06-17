<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Quiz Application</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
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
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            display: flex;
            overflow: hidden;
        }
        .login-form-side {
            width: 52%;
            padding: 40px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
            max-height: 100vh;
        }
        .login-form-side h1 {
            font-size: 2.4rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 6px;
        }
        .login-form-side .tagline {
            color: #6b7280;
            font-size: 1.05rem;
            margin-bottom: 24px;
        }
        .form-control {
            height: 50px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 0 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        .form-control:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
            outline: none;
        }
        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 44px;
            color: #6b7280;
            cursor: pointer;
        }
        select.form-control.selected {
            color: #1f2937;
        }
        select.form-control option {
            color: #1f2937;
        }
        select.form-control option:first-child {
            color: #9ca3af;
        }
        .mb-3 {
            margin-bottom: 16px !important;
        }

        /* Two-column grid for phone+age */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 0;
        }

        .btn-signup {
            height: 52px;
            background: linear-gradient(135deg, #6d28d9, #a855f7);
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            margin-top: 8px;
            transition: all 0.4s ease;
            width: 100%;
        }
        .btn-signup:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(109, 40, 217, 0.4);
        }
        .links {
            margin-top: 18px;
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
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .login-image-side img {
            max-width: 85%;
            height: auto;
            animation: floatAnimation 6s ease-in-out infinite;
        }
        @keyframes floatAnimation {
            0%, 100% { transform: translateY(0) rotate(1deg); }
            50% { transform: translateY(-30px) rotate(-1deg); }
        }
        .error-text {
            display: block;
            margin-top: -10px;
            margin-bottom: 6px;
            font-size: 0.82rem;
        }
        @media (max-width: 992px) {
            body { overflow: auto; }
            .login-wrapper {
                flex-direction: column;
                height: auto;
            }
            .login-form-side, .login-image-side {
                width: 100%;
            }
            .login-form-side {
                padding: 40px 30px;
                max-height: none;
            }
            .login-image-side {
                padding: 30px 20px;
                min-height: 250px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        .tagline span {
            margin: 0 4px;
        }

        /* ✅ PASSWORD TOGGLE WRAPPER */
        .password-wrapper {
            position: relative;
        }
        .password-wrapper .form-control {
            padding-right: 50px;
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

        /* Searchable Education Dropdown */
        .custom-select-wrapper {
            position: relative;
        }
        .custom-select-wrapper .form-control.dropdown-trigger {
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 44px;
            color: #6b7280;
        }
        .custom-select-wrapper .form-control.dropdown-trigger.selected-val {
            color: #1f2937;
        }
        .edu-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: white;
            border: 2px solid #8b5cf6;
            border-radius: 12px;
            z-index: 999;
            box-shadow: 0 10px 30px rgba(109,40,217,0.15);
            overflow: hidden;
        }
        .edu-dropdown.open {
            display: block;
        }
        .edu-search-wrap {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .edu-search-wrap svg {
            flex-shrink: 0;
            color: #9ca3af;
        }
        .edu-search-input {
            border: none;
            outline: none;
            font-size: 0.95rem;
            width: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1f2937;
        }
        .edu-options {
            max-height: 200px;
            overflow-y: auto;
        }
        .edu-option {
            padding: 10px 16px;
            font-size: 0.95rem;
            color: #1f2937;
            cursor: pointer;
            transition: background 0.15s;
        }
        .edu-option:hover, .edu-option.highlighted {
            background: #f3e8ff;
            color: #6d28d9;
        }
        .edu-option.no-results {
            color: #9ca3af;
            cursor: default;
        }
        .edu-option.no-results:hover {
            background: none;
            color: #9ca3af;
        }
    </style>
</head>
<body class="mt-0">
    @include('toaster')
    
    <div class="login-wrapper">
       
        <!-- LEFT: Form Side -->
        <div class="login-form-side">
            <h1>Create Account</h1>
            <p class="tagline">
                Join Us <span>•</span> Assess Skills <span>•</span> Grow Together
            </p>
           
            <form class="register_new_user_form">
                @csrf
                <input type="hidden" name="id" value="">

                {{-- Full Name --}}
                <div class="mb-3">
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Full Name"
                           required>
                </div>
                <small class="text-danger error-text name_error"></small>

                {{-- Email --}}
                <div class="mb-3">
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email Address"
                           required>
                </div>
                <small class="text-danger error-text email_error"></small>

                {{-- ✅ Password with Show/Hide Toggle --}}
                <div class="mb-3 password-wrapper">
                    <input type="password"
                           name="password"
                           id="passwordField"
                           class="form-control"
                           placeholder="Password (Min 6 characters)"
                           required>
                    <button type="button" class="toggle-password" id="togglePassword">
                        {{-- Eye Icon (show) --}}
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        {{-- Eye-Off Icon (hide) --}}
                        <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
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

                <div class="form-row mb-3">
                    <div>
                        <input type="text"
                               name="phone_number"
                               class="form-control numbers-only"
                               placeholder="Phone Number"
                               maxlength="15"
                               inputmode="numeric"
                               required>
                        <small class="text-danger error-text phone_number_error" style="margin-top:4px; display:block;"></small>
                    </div>
                    <div>
                        <input type="text"
                               name="age"
                               class="form-control numbers-only"
                               placeholder="Age"
                               maxlength="3"
                               inputmode="numeric"
                               required>
                        <small class="text-danger error-text age_error" style="margin-top:4px; display:block;"></small>
                    </div>
                </div>

                <div class="mb-3 custom-select-wrapper">
                    <input type="text"
                           class="form-control dropdown-trigger"
                           id="eduTrigger"
                           placeholder="Highest Education"
                           readonly>
                    <input type="hidden" name="highest_education" id="educationValue" required>

                    <div class="edu-dropdown" id="eduDropdown">
                        <div class="edu-search-wrap">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" class="edu-search-input" id="eduSearch" placeholder="Search education...">
                        </div>
                        <div class="edu-options" id="eduOptions">
                            <div class="edu-option" data-value="matric">Matric (10th)</div>
                            <div class="edu-option" data-value="intermediate">Intermediate (12th)</div>
                            <div class="edu-option" data-value="diploma">Diploma / Certificate</div>
                            <div class="edu-option" data-value="btech">B.Tech / B.E.</div>
                            <div class="edu-option" data-value="bachelors">Bachelor's Degree (BCA/BA/BSc/BCom)</div>
                            <div class="edu-option" data-value="masters">Master's Degree (MCA/MA/MSc/MCom)</div>
                            <div class="edu-option" data-value="mtech">M.Tech / M.E.</div>
                            <div class="edu-option" data-value="phd">PhD / Doctorate</div>
                            <div class="edu-option" data-value="other">Other</div>
                        </div>
                    </div>
                </div>
                <small class="text-danger error-text highest_education_error"></small>

                {{-- ✅ Work Experience with Fresher added --}}
                <div class="mb-3">
                    <select name="work_experience" class="form-control" id="experienceSelect" required>
                        <option value="" disabled selected>Work Experience</option>
                        <option value="fresher">Fresher</option>
                        <option value="3_months">3 Months</option>
                        <option value="6_months">6 Months</option>
                        <option value="1_year">1 Year</option>
                        <option value="2_years">2 Years</option>
                        <option value="2_years_plus">2 Years +</option>
                    </select>
                </div>
                <small class="text-danger error-text work_experience_error"></small>

                {{-- Category --}}
                <div class="mb-3">
                    <select name="category_id" class="form-control" id="categorySelect" required>
                        <option value="" disabled selected>Select Your Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <small class="text-danger error-text category_error"></small>

                <button type="button" class="btn btn-signup w-100 create_new_user">
                    Sign Up
                </button>

                <div class="links">
                    Already have an account? 
                    <a href="{{ route('showLogin') }}">Sign In</a>
                </div>
            </form>
        </div>

        <!-- RIGHT: Image Side -->
        <div class="login-image-side">
            <img src="{{ asset('assets/images/login.png') }}"
                 alt="Register Illustration">
        </div>
    </div>

    <script src="{{ asset('assets/js/library/material.js') }}"></script>
    
    <script>
    $(document).ready(function() {

        $(document).on('input', '.numbers-only', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        $(document).on('keypress', '.numbers-only', function(e) {
            if (!/[0-9]/.test(String.fromCharCode(e.which))) {
                e.preventDefault();
            }
        });
        $(document).on('paste', '.numbers-only', function(e) {
            let paste = (e.originalEvent.clipboardData || window.clipboardData).getData('text');
            if (!/^\d+$/.test(paste)) {
                e.preventDefault();
                this.value += paste.replace(/[^0-9]/g, '');
            }
        });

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

        const $trigger   = $('#eduTrigger');
        const $dropdown  = $('#eduDropdown');
        const $search    = $('#eduSearch');
        const $options   = $('#eduOptions');
        const $hiddenVal = $('#educationValue');

        $trigger.on('click', function(e) {
            e.stopPropagation();
            $dropdown.toggleClass('open');
            if ($dropdown.hasClass('open')) {
                $search.val('').trigger('input').focus();
            }
        });

        $search.on('input', function() {
            let q = $(this).val().toLowerCase();
            let found = 0;
            $options.find('.edu-option').each(function() {
                let txt = $(this).text().toLowerCase();
                let match = txt.includes(q);
                $(this).toggle(match);
                if (match) found++;
            });
            $options.find('.no-results').remove();
            if (found === 0) {
                $options.append('<div class="edu-option no-results">No results found</div>');
            }
        });

        $options.on('click', '.edu-option:not(.no-results)', function() {
            let val  = $(this).data('value');
            let text = $(this).text();
            $hiddenVal.val(val);
            $trigger.val(text).addClass('selected-val');
            $dropdown.removeClass('open');
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.custom-select-wrapper').length) {
                $dropdown.removeClass('open');
            }
        });

        $('#categorySelect, #experienceSelect').on('change', function() {
            $(this).addClass('selected');
        });

        $(document).on('click', '.create_new_user', function () {
            let formData = $('.register_new_user_form').serialize();
            $('.error-text').text('');
           
            $.ajax({
                url: "{{ route('ajax.register') }}",
                type: "POST",
                data: formData,
                beforeSend: function () {
                    $('.create_new_user').text('Please wait...').prop('disabled', true);
                },
                success: function (response) {
                    if (response.status) {
                        showToaster('success', response.message);
                        $('.register_new_user_form')[0].reset();
                        $('#categorySelect, #experienceSelect').removeClass('selected');
                        $trigger.val('').removeClass('selected-val');
                        $hiddenVal.val('');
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
                    $('.create_new_user').text('Sign Up').prop('disabled', false);
                }
            });
        });
    });
    </script>
</body>
</html>