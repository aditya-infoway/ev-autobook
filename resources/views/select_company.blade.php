<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTOBOOK - Automobile Solution</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @php($art = \App\LoginPage::settings())
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}?v={{ filemtime(public_path('assets/css/login.css')) }}">
</head>

<body class="account-page">
    <!-- Main Wrapper -->
    <div class="main-wrapper sign-up">
        <div class="account-content">
            <div class="login-wrapper bg-img company-screen">
                <aside class="year-caption">
                    <img src="{{ \App\LoginPage::url($art, 'company') }}" alt="">
                    <h2>{{ $art['company_title'] }}</h2>
                    <p>{{ $art['company_note'] }}</p>
                </aside>
                <div class="w-lg-50 w-100 bg-white authent-content">
                    <div class="login-userset">
                        <div class="text-center py-4">
                            <img src="{{ asset('assets/img/logo-main.png') }}" alt="img">
                        </div>

                        <div class="login-userheading bg-theme text-white">
                            <h2 class="border-bottom p-3 text-white">
                                <a href="#" class="heading-link text-white">Select Company</a>
                            </h2>
                        </div>

                        <!-- SCROLLABLE LIST -->
                        <div class="company-list">
                            <!-- Sticky Header Row -->
                            <div class="d-flex justify-content-between company-header px-3 py-2">
                                <strong>Company Name</strong>
                                <strong>Date</strong>
                            </div>

                            <!-- Scrollable List Items -->
                            @forelse($usercompany as $c)
                                <div class="d-flex justify-content-between company-item px-3 py-2 company-select"
                                     data-id="{{ $c->companyyearId }}">
                                    <div>{{ $c->companyName }}</div>
                                    <div>
                                        <p>{{ \Carbon\Carbon::parse($c->startDate)->format('d/m/Y') }}
                                            To
                                            {{ \Carbon\Carbon::parse($c->endDate)->format('d/m/Y') }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center p-3 text-muted">No company found.</div>
                            @endforelse
                        </div>
                        <!-- END SCROLLABLE LIST -->

                        <!-- Sticky Bottom Buttons -->
                        <div class="bottom-btn-group w-lg-50 w-100">
                            @if(!isset($yearRoute) && $usercompany->isEmpty())
                                <button class="btn-left" onclick="window.location.href='{{ route('create-company') }}'">
                                    Create Company
                                </button>
                            @endif
                            <button class="btn-right">Change Financial Year</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /Main Wrapper -->


   <!-- JS -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>

    <script>
    $(document).on('click', '.company-select', function() {
        let companyyearId = $(this).data('id');

        $.ajax({
            url: "{{ route($yearRoute ?? 'select-year') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                companyyearId: companyyearId
            },
            success: function(res) {
                if (res.redirect) {
                    window.location.href = res.redirect;
                } else {
                    alert(res.message);
                }
            },
            error: function() {
                alert('Something went wrong. Try again.');
            }
        });
    });
    </script>
</body>

</html>
