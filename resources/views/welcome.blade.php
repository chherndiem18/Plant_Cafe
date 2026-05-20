<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PlantCafe Auth</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8faf7;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card-auth {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 20px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(25, 135, 84, 0.04);
        }

        .top-brand {
            background: linear-gradient(135deg, #146c43, #198754);
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        .logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            background: #ffffff;
            padding: 10px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .auth-form-container {
            min-height: 250px; 
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-control-custom {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            background-color: #fdfdfd;
            font-size: 0.95rem;
            color: #1e293b;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: #198754;
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
            outline: none;
        }

        .btn-submit {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            background: #198754;
            border: none;
            transition: background 0.2s ease;
        }

        .btn-submit:hover {
            background: #146c43;
        }

        .nav-pills-custom {
            background: #f1f5f1;
            padding: 4px;
            border-radius: 12px;
            display: flex;
            width: 100%;
        }

        .nav-pills-custom .nav-item {
            flex: 1;
        }

        .nav-pills-custom .nav-link {
            border-radius: 9px;
            font-weight: 500;
            font-size: 0.9rem;
            color: #64748b;
            padding: 8px;
            width: 100%;
            border: none;
            background: transparent;
            transition: all 0.2s ease;
        }

        .nav-pills-custom .nav-link.active {
            background: #ffffff;
            color: #198754;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .error-message {
            color: #dc3545;
            font-size: 0.825rem;
            margin-top: 4px;
            padding-left: 4px;
        }
    </style>
</head>

<body>

<div class="card card-auth">
    <div class="top-brand d-flex flex-column justify-content-center align-items-center">
        <img src="{{ asset('images/logo/plantcafelogo.jpg') }}" class="logo mb-3" alt="PlantCafe Logo">
        <h4 class="fw-bold mb-1" style="letter-spacing: -0.3px;">PlantCafe</h4>
    </div>

    <div class="p-4 bg-white">
        
        <div class="tab-content auth-form-container mb-4">
            
            <div class="tab-pane fade @if(!$errors->hasAny(['name', 'password_confirmation', 'role_id'])) show active @endif" id="login" role="tabpanel" aria-labelledby="login-tab">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control form-control-custom" placeholder="Username" required autofocus value="{{ old('username') }}">
                        @if($errors->has('username') && !$errors->has('name'))
                            <div class="error-message">{{ $errors->first('username') }}</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Password" required autocomplete="current-password">
                        @if($errors->has('password') && !$errors->has('name'))
                            <div class="error-message">{{ $errors->first('password') }}</div>
                        @endif
                    </div>
                    
                    <button class="btn btn-success btn-submit w-100 mt-2">
                        Log In
                    </button>
                </form>
            </div>

            <div class="tab-pane fade @if($errors->hasAny(['name', 'password_confirmation', 'role_id'])) show active @endif" id="register" role="tabpanel" aria-labelledby="register-tab">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control form-control-custom" placeholder="Full Name" required value="{{ old('name') }}">
                        @if($errors->has('name'))
                            <div class="error-message">{{ $errors->first('name') }}</div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control form-control-custom" placeholder="Username" required value="{{ old('username') }}">
                        @if($errors->has('username') && $errors->has('name'))
                            <div class="error-message">{{ $errors->first('username') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <select name="role_id" class="form-select form-control-custom" required>
                            <option value="" disabled {{ old('role_id') == '' ? 'selected' : '' }}>-- Select Workspace Role --</option>
                            <option value="1" {{ old('role_id') == '1' ? 'selected' : '' }}>Admin (Management)</option>
                            <option value="3" {{ old('role_id') == '3' ? 'selected' : '' }}>Cashier (POS Operations)</option>
                            <option value="4" {{ old('role_id') == '4' ? 'selected' : '' }}>Kitchen Staff (Order Tracker)</option>
                        </select>
                        @if($errors->has('role_id'))
                            <div class="error-message">{{ $errors->first('role_id') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Password" required autocomplete="new-password">
                        @if($errors->has('password') && $errors->has('name'))
                            <div class="error-message">{{ $errors->first('password') }}</div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <input type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="Confirm Password" required>
                        @if($errors->has('password_confirmation'))
                            <div class="error-message">{{ $errors->first('password_confirmation') }}</div>
                        @endif
                    </div>
                    
                    <button class="btn btn-success btn-submit w-100">
                        Create Account
                    </button>
                </form>
            </div>
            
        </div>

        <ul class="nav nav-pills nav-pills-custom" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link @if(!$errors->hasAny(['name', 'password_confirmation', 'role_id'])) active @endif" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="true">
                    Existing User
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link @if($errors->hasAny(['name', 'password_confirmation', 'role_id'])) active @endif" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab" aria-controls="register" aria-selected="false">
                    New Account
                </button>
            </li>
        </ul>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>