<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTOBOOK - Automobile Solution</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/custom.css">


    @php($page = \App\LoginPage::settings())
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v={{ filemtime(public_path('assets/css/login.css')) }}">
</head>

<body class="account-page">


    <!-- Main Wrapper -->
    <div class="main-wrapper sign-up">
        <div class="account-content">
            <div class="login-wrapper bg-img auth-screen">
                <div class="login-art" aria-hidden="true">
                    <img src="{{ \App\LoginPage::url($page, 'background') }}" @class(['split-art' => !isset($page['images']['background'])]) alt="">
                </div>
                <div class="login-content authent-content">
                    <form id="myForm" action="{{ route('signin.submit') }}" method="POST">
                        @csrf
                        <div class="login-userset mt-0">
                            @include('partials.login_brand')
                            <div class="bd-5px mb-4 mt-3">

                            </div>
                            <div class="login-userheading">
                                <h3>Log In</h3>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Select Role<span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <select class="form-select require-feild" name="roleName" id="roleName">
                                        <option value="Super Admin">Super Admin</option>
                                        <option value="Branch">Branch</option>
                                        <option value="Employee">Employee</option>
                                        <option value="Broker">Broker</option>
                                        <option value="Finance">Finance</option>
                                    </select>
                                    <span class="input-group-text border-start-0 border-dark">
                                        <i class="ti ti-user-shield"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">User ID <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="text" value="" name="gmail" class="form-control border-end-0 border-dark" required>
                                    <span class="input-group-text border-start-0 border-dark">
                                        <i class="ti ti-user"></i>
                                    </span>
                                </div>
                                <div>
                                    {{-- per-field server-side error --}}
                                    @if ($errors->has('gmail'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('gmail') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password <span class="text-danger"> *</span></label>
                                <div class="pass-group">
                                    <input type="password" name="password" class="pass-input form-control border-dark" required>
                                    <span class="ti toggle-password ti-eye-off text-gray-9 border-dark"></span>
                                </div>
                                <div>
                                      {{-- per-field server-side error --}}
                                    @if ($errors->has('password'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('password') }}</div>
                                    @endif
                                </div>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-primary w-100">Sign In</button>
                            </div>
                        </div>
                    </form>
                    @include('partials.login_footer')
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->


    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>

    <!-- Feather Icon JS -->
    <script src="assets/js/feather.min.js" type="49a1f584c703ec30d415304c-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="49a1f584c703ec30d415304c-text/javascript"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js" type="49a1f584c703ec30d415304c-text/javascript"></script>

    <script src="../../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
        data-cf-settings="49a1f584c703ec30d415304c-|49" defer=""></script>

   <!-- Your toggle password script last -->
    <script>
        $(document).on('click', '.toggle-password', function() {
            const passwordInput = $(this).siblings('.pass-input');
            const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
            passwordInput.attr('type', type);
            $(this).toggleClass('ti-eye ti-eye-off');
        });
    </script>

</body>

</html>
