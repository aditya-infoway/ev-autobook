<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $policy->title }} | Policy</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/hr-policy.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">
</head>
<body class="bg-light">
<main class="container py-4">
    <div class="card mx-auto policy-preview">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div><small>{{ $policy->category }} · Text preview</small><h1 class="h4 mb-0">{{ $policy->title }}</h1></div>
            <a class="btn btn-light" title="Download" aria-label="Download original" href="{{ $downloadUrl }}"><i class="ti ti-download fs-5" aria-hidden="true"></i></a>
        </div>
        <div class="card-body policy-text">{{ $text !== '' ? $text : 'Text preview unavailable. Download the original document to view it.' }}</div>
    </div>
</main>
</body>
</html>
