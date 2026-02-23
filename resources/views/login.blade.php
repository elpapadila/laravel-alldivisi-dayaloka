<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | Web Bafidz CPA</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📊</text></svg>">

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            /* Background gradasi yang lebih soft dan modern */
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-login {
            border-radius: 1.5rem;
            overflow: hidden;
            border: none;
        }
        .login-header {
            background-color: #f8f9fc;
            padding: 2.5rem 2rem 1.5rem;
        }
        .btn-login {
            background: linear-gradient(to right, #4e73df, #224abe);
            border: none;
            border-radius: 50px;
            padding: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .form-control-user {
            border-radius: 50px !important;
            padding: 1.5rem 1.25rem !important;
        }
        .logo-icon {
            font-size: 3rem;
            color: #4e73df;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card card-login shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <div class="logo-icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <h1 class="h4 text-gray-900 font-weight-bold">Portal Internal</h1>
                                <p class="mb-4 text-muted">Silakan masukkan akun Anda untuk masuk ke sistem.</p>
                            </div>

                            <form class="user" action="{{ route('login.post') }}" method="POST">
                                @csrf

                                @if(session('error'))
                                    <div class="alert alert-danger border-0 small shadow-sm text-center mb-4" style="border-radius: 10px;">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                                    </div>
                                @endif

                                <div class="form-group">
                                    <label class="ml-3 small font-weight-bold text-dark">Email Address</label>
                                    <input type="email" class="form-control form-control-user" name="email"
                                        placeholder="contoh: nama@email.com" required>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="ml-3 small font-weight-bold text-dark">Password</label>
                                    <input type="password" class="form-control form-control-user" name="password"
                                        placeholder="••••••••" required>
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block btn-login">
                                    Masuk Sekarang <i class="fas fa-sign-in-alt ml-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="text-center text-white mt-2">
                    <small>&copy; {{ date('Y') }} Web Bafidz CPA - Systems & Technology</small>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
</body>
</html>
