<footer class="login-support">
    <strong>{{ $page['heading'] }}</strong>
    <div class="support-options">
        <a href="tel:{{ $page['phone'] }}"><i class="ti ti-phone" aria-hidden="true"></i>{{ $page['call_label'] }}</a>
        <a href="mailto:{{ $page['email'] }}"><i class="ti ti-mail" aria-hidden="true"></i>{{ $page['email_label'] }}</a>
        <a href="https://wa.me/{{ ltrim($page['whatsapp'], '+') }}" target="_blank" rel="noopener noreferrer"><i class="ti ti-brand-whatsapp" aria-hidden="true"></i>{{ $page['chat_label'] }}</a>
    </div>
    <div class="support-credit">
        @if($page['website'])<a href="{{ $page['website'] }}" target="_blank" rel="noopener noreferrer">@endif
        <span>{{ $page['brand'] }} <b>{{ $page['credit'] }}</b></span>
        @if($page['website'])</a>@endif
        <span>{{ $page['copyright'] }}</span>
    </div>
</footer>
