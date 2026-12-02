<footer class="foot">
    <div class="wrap">
        <div class="foot-g">
            <div>
                <a class="logo" href="{{ url('/') }}">
                    <img src="{{ asset('themes-assets/img/logo-white.webp') }}" alt="{{ $setting->site_name }}"
                        width="640" height="140">
                </a>
                <p class="about">{{ $setting->welcome_title }}</p>
                <p class="supp">{{ $setting->welcome_text }}</p>
                @php
                    $socialLinks = [
                        'facebook_link' => ['icon' => 'fa-facebook-f', 'name' => 'Facebook'],
                        'linkedin_link' => ['icon' => 'fa-linkedin-in', 'name' => 'LinkedIn'],
                        'instagram_link' => ['icon' => 'fa-instagram', 'name' => 'Instagram'],
                        'twitter_link' => ['icon' => 'fa-x-twitter', 'name' => 'X'],
                        'youtube_link' => ['icon' => 'fa-youtube', 'name' => 'YouTube'],
                        'google_plus' => ['icon' => 'fa-google-plus-g', 'name' => 'Google Plus'],
                    ];
                @endphp

                <div class="footer-socials">
                    @foreach ($socialLinks as $field => $social)
                        @if (!empty($setting->$field))
                            <a href="{{ $setting->$field }}" target="_blank" rel="noopener noreferrer"
                                aria-label="{{ $social['name'] }}" title="{{ $social['name'] }}">
                                <i class="fa-brands {{ $social['icon'] }}"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
            <div>
                <h4>Solutions</h4>
                @foreach ($services->take(2) as $service)
                    <a href="{{ route('page.pagedetail', ['parent' => 'services', 'uri' => $service->uri]) }}">{{ $service->post_title }}</a>
                @endforeach
                <a href="{{ route('page.pagedetail', ['parent' => 'why-nepreva', 'uri' => 'how-we-work']) }}">How we work</a>
            </div>
            <div>
                <h4>Services</h4>
                @foreach ($services->skip(2) as $service)
                    <a href="{{ route('page.pagedetail', ['parent' => 'services', 'uri' => $service->uri]) }}">{{ $service->post_title }}</a>
                @endforeach
            </div>
            <div>
                <h4>Company</h4>
                @foreach ($navigations as $navmenu)
                    <a href="{{ url(posttype_url($navmenu->uri)) }}">{{ $navmenu->post_type }}</a>
                @endforeach
                <a href="{{ route('page.pagedetail', ['parent' => 'why-nepreva', 'uri' => 'faq']) }}">FAQ</a>
                <a href="{{ url(posttype_url('careers')) }}">Careers</a>
                <p class="small" style="color:#A8B3D3;margin-top:14px">
                    <a href="mailto: {{ $setting->email_primary }}">{{ $setting->email_primary }}</a>
                    {{ $setting->address }}
                </p>
            </div>
        </div>
        <div class="foot-b">
            <span>&copy; {{ date('Y') }} {{ $setting->copyright_text }}</span>
            <span class="footer-credit">
                Design and Developed by&nbsp;    
                <a href="https://cyberlink.com.np/" target="_blank"> Cyberlink Pvt. Ltd.</a>
            </span>
            <span>
                <a href="{{ url(posttype_url('privacy-policy')) }}" style="display:inline">Privacy Policy</a>
                &nbsp;&nbsp;
                <a href="{{ url(posttype_url('terms-of-use')) }}" style="display:inline">Terms of Use</a>
            </span>
        </div>
    </div>
</footer>

<?php if (isset($show_mcta) && $show_mcta): ?>
<div class="mcta" id="mcta">
    <a class="btn btn-primary" href="#start">Build your delivery team</a>
</div>
<?php endif; ?>

<script src="{{ asset('themes-assets/js/scripts.js') }}"></script>
<!-- Success Toast -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://www.google.com/recaptcha/api.js?render={{ env('SITE_KEY') }}"></script>
<script>
    grecaptcha.ready(function() {
        function executeRecaptcha() {
            grecaptcha.execute('<?php echo env('SITE_KEY'); ?>', {
                action: 'homepage'
            }).then(function(token) {
                document.getElementById('g_recaptcha_response').value = token;
            });
        }
        // Initial execution of reCAPTCHA
        executeRecaptcha();
        // Refresh the reCAPTCHA token every 100 seconds (less than 2 minutes)
        setInterval(executeRecaptcha, 900000);
    });
</script>
@stack('scripts')

@if (session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#1f2937',
            iconColor: '#11497B',
        });
    </script>
@endif

@if (session('message'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'info',
            title: "{{ session('message') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#1f2937',
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#1f2937',
        });
    </script>
@endif

@if ($errors->any())
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: 'Please fix the highlighted fields and try again.',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#1f2937',
        });
    </script>
@endif

</body>

</html>
