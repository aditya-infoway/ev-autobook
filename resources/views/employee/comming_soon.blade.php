@extends('employee.layouts.app')

@section('title', 'Coming Soon')

@section('content')
<style>
    .coming-soon-wrapper {
        min-height: 75vh;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        flex-direction: column;
        background: linear-gradient(135deg, #153470, #003399);
        color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .coming-title {
        font-size: 60px;
        font-weight: 800;
        margin-bottom: 10px;
        animation: fadeInDown 1s ease-in-out;
        letter-spacing: 2px;
    }

    .coming-sub {
        font-size: 20px;
        margin-bottom: 20px;
        animation: fadeInUp 1.2s ease-in-out;
    }

    .loader {
        width: 70px;
        height: 70px;
        border: 6px solid rgba(255,255,255,0.2);
        border-top: 6px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-top: 20px;
    }

    @keyframes spin {
        100% { transform: rotate(360deg); }
    }

    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="coming-soon-wrapper">
            <div class="coming-title">🚧 Coming Soon</div>
            <div class="coming-sub">
                We are working hard to bring this feature live. Stay tuned!
            </div>
            <div class="loader"></div>
        </div>
    </div>
</div>
@endsection