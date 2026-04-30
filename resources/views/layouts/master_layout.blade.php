<html lang="{{ $lang }}" dir="{{ $lang == 'en' ? 'ltr' : 'rtl' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta http-equiv="Content-Security-Policy"
        content="script-src 'self' 'unsafe-inline' 'unsafe-eval' cdn.jsdelivr.net code.jquery.com https://static.cloudflareinsights.com http://ajax.googleapis.com https://cdn.tiny.cloud https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' cdn.jsdelivr.net fonts.googleapis.com cdnjs.cloudflare.com https://ajax.googleapis.com https://static.cloudflareinsights.com http://ajax.googleapis.com https://cdn.tiny.cloud; object-src 'none'; connect-src 'self' https://api.aladhan.com https://api.weatherapi.com {{ url('/') }};">
    <meta http-equiv="Permissions-Policy" content="geolocation=(), camera=(), microphone=(), speaker=(), fullscreen=()">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="Strict-Transport-Security" content="max-age=31536000; includeSubDomains; preload">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    <meta name="referrer" content="no-referrer">
    <link rel="icon" type="image/x-icon" href="{{ asset('theme/media/images/favicon.png') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}" />
    <script src="{{ asset('assets/js/tailwindcss.js') }}"></script>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    @yield('styleSheet')
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @include('components.web.tailwind')
    <title>Intranet</title>
</head>

<body>
    @if (url('/'))
        <div class=" bg-[#21295B]">
    @endif
    <header class="py-6 bg-primary">
        <div class="container">
            <div class="flex justify-between  lg:flex-nowrap flex-wrap gap-2 lg:gap-0">
                <div class="flex ">
                    <div class="logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ url('assets/imgs/logo.png') }}" class="lg:max-h-14 max-h-12" alt="">
                        </a>
                    </div>
                    <div class="nav ms-12">
                        <ul class="menu order-2 lg:order-1" id="menu">
                            <li class="@if (\Request::is('/')) active @endif"><a
                                    href="{{ route('home') }}">Home</a>
                            </li>
                            <li>
                                <a>{{ __('About') }}</a>
                                <ul class="sub-menu">
                                    <li class="@if (\Request::is('organization')) active @endif"><a
                                            href="{{ route('organization') }}">{{ __('Organization') }}</a></li>
                                    <li class="@if (\Request::is('ourMission')) active @endif"><a
                                            href="{{ route('ourMission') }}">{{ __('Our Mission') }}</a></li>
                                    <li class="@if (\Request::is('boardOfDirector')) active @endif"><a
                                            href="{{ route('boardOfDirector') }}">{{ __('Board of Directors') }}</a>
                                    </li>
                                </ul>
                            </li>
                            {{-- <li class=""><a href="/request/graphic-design">Forms</a></li> --}}
                            <li class="@if (\Request::is('usefulContacts')) active @endif"><a
                                    href="{{ route('usefulContacts') }}">{{ __('Contacts') }}</a></li>

                            {{-- <li class="@if (\Request::segment(1) == 'request') active @endif"><a
                                    href="{{ route('request',['graphic-design']) }}">Request</a></li> --}}
                        </ul>

                    </div>
                </div>
                <div class="flex gap-2 btn-flex relative pl-4">
                    <a class="btn-blue" href="{{ route('downloadCenter') }}">
                        <img src="{{ url('assets/imgs/download.svg') }}" alt="">
                        <span>{{ __('Download Center') }}</span>
                    </a>


                    {{-- <div class="flex gap-1">
                            @if ($policyAndProcedure['Policies'])<a href="#policyModal" class="btn-white modal-in">{{
                                $policyAndProcedure['Policies']['titleEn'] }}</a> @endif
                            @if ($policyAndProcedure['Procedures'])<a href="#Procedure" class="btn-blue modal-in">{{
                                $policyAndProcedure['Procedures']['titleEn'] }}</a> @endif
                        </div> --}}
                    <a class="btn-white whitespace-nowrap modal-in" href="#policesProceduresModal">
                        {{ __('Policies & Procedures') }}
                    </a>
                    <div class="relative">
                        @php
                            $language = $lang == 'en' ? 'ar' : 'en';
                        @endphp
                        <a class="lang-switch gap-2" href="{{ route('switch.lang', $language) }}">
                            <svg width="34" height="34" viewBox="0 0 16 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0 8C0 3.58172 3.58172 0 8 0C12.4183 0 16 3.58172 16 8C16 12.4183 12.4183 16 8 16C3.58172 16 0 12.4183 0 8ZM7.5 1.07655C6.83057 1.28128 6.16462 1.89722 5.61275 2.93199C5.46962 3.20034 5.33735 3.49184 5.21771 3.80361C5.92288 3.9609 6.69049 4.06112 7.5 4.09055V1.07655ZM4.24852 3.53944C4.39143 3.15535 4.55268 2.79462 4.73039 2.4614C4.90911 2.1263 5.10862 1.81241 5.32726 1.52835C4.46954 1.88297 3.69766 2.40315 3.05145 3.04904C3.41294 3.23288 3.8141 3.39777 4.24852 3.53944ZM3.50845 7.49999C3.54474 6.42999 3.69684 5.41263 3.94483 4.49229C3.37532 4.30701 2.84978 4.08302 2.38046 3.82544C1.6064 4.86573 1.11439 6.1283 1.01758 7.49999H3.50845ZM4.90869 4.75884C4.68622 5.58644 4.54496 6.51299 4.50906 7.49999H7.5V5.09114C6.5902 5.06026 5.71707 4.94558 4.90869 4.75884ZM8.5 5.09114V7.49999H11.4909C11.455 6.51299 11.3138 5.58644 11.0913 4.75884C10.2829 4.94558 9.40979 5.06026 8.5 5.09114ZM4.50906 8.49999C4.54496 9.487 4.68622 10.4135 4.90869 11.2411C5.71707 11.0544 6.5902 10.9397 7.5 10.9088V8.49999H4.50906ZM8.5 8.49999V10.9088C9.40979 10.9397 10.2829 11.0544 11.0913 11.2411C11.3138 10.4135 11.455 9.487 11.4909 8.49999H8.5ZM5.21771 12.1964C5.33735 12.5081 5.46962 12.7996 5.61275 13.068C6.16462 14.1028 6.83057 14.7187 7.5 14.9234V11.9094C6.69049 11.9389 5.92288 12.0391 5.21771 12.1964ZM5.32726 14.4716C5.10863 14.1876 4.90911 13.8737 4.73039 13.5386C4.55268 13.2054 4.39143 12.8446 4.24852 12.4605C3.8141 12.6022 3.41294 12.7671 3.05145 12.9509C3.69766 13.5968 4.46954 14.117 5.32726 14.4716ZM3.94483 11.5077C3.69684 10.5874 3.54474 9.57 3.50845 8.49999H1.01758C1.11439 9.87169 1.6064 11.1343 2.38046 12.1745C2.84978 11.917 3.37532 11.693 3.94483 11.5077ZM10.6727 14.4716C11.5305 14.117 12.3023 13.5968 12.9485 12.9509C12.5871 12.7671 12.1859 12.6022 11.7515 12.4605C11.6086 12.8446 11.4473 13.2054 11.2696 13.5386C11.0909 13.8737 10.8914 14.1876 10.6727 14.4716ZM8.5 11.9094V14.9234C9.16942 14.7187 9.83537 14.1028 10.3872 13.068C10.5304 12.7996 10.6626 12.5081 10.7823 12.1964C10.0771 12.0391 9.3095 11.9389 8.5 11.9094ZM12.0552 11.5077C12.6247 11.693 13.1502 11.917 13.6195 12.1745C14.3936 11.1343 14.8856 9.87169 14.9824 8.49999H12.4915C12.4552 9.57 12.3032 10.5874 12.0552 11.5077ZM14.9824 7.49999C14.8856 6.1283 14.3936 4.86572 13.6195 3.82544C13.1502 4.08302 12.6247 4.30701 12.0552 4.49229C12.3032 5.41263 12.4552 6.42999 12.4915 7.49999H14.9824ZM11.2696 2.4614C11.4473 2.79462 11.6086 3.15535 11.7515 3.53944C12.1859 3.39777 12.5871 3.23288 12.9485 3.04904C12.3023 2.40315 11.5305 1.88297 10.6727 1.52835C10.8914 1.81241 11.0909 2.1263 11.2696 2.4614ZM10.7823 3.80361C10.6626 3.49184 10.5304 3.20034 10.3872 2.93199C9.83537 1.89722 9.16942 1.28128 8.5 1.07655V4.09055C9.3095 4.06112 10.0771 3.9609 10.7823 3.80361Z"
                                    fill="#fff"></path>
                            </svg><span class="lang-text">{{ __('العربية') }}</span>
                        </a>
                    </div>
                    <div class="search search-bar  order-1 lg:order-2 autocomplete-container">
                        <span
                            class="relative z-10 rounded-full bg-white h-11 w-11 flex items-center justify-center -left-1 top-[1px]"
                            id="search-btn">
                            {{-- <img src="{{ url('assets/imgs/search.svg') }}" alt=""> --}}
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="#000000"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11.7422 10.3439C12.5329 9.2673 13 7.9382 13 6.5C13 2.91015 10.0899 0 6.5 0C2.91015 0 0 2.91015 0 6.5C0 10.0899 2.91015 13 6.5 13C7.93858 13 9.26801 12.5327 10.3448 11.7415L10.3439 11.7422C10.3734 11.7822 10.4062 11.8204 10.4424 11.8566L14.2929 15.7071C14.6834 16.0976 15.3166 16.0976 15.7071 15.7071C16.0976 15.3166 16.0976 14.6834 15.7071 14.2929L11.8566 10.4424C11.8204 10.4062 11.7822 10.3734 11.7422 10.3439ZM12 6.5C12 9.53757 9.53757 12 6.5 12C3.46243 12 1 9.53757 1 6.5C1 3.46243 3.46243 1 6.5 1C9.53757 1 12 3.46243 12 6.5Z"
                                    fill="black"></path>
                            </svg>
                        </span>
                        {{-- class="h-[39px] w-[380px] bg-transparent pl-12 text-white border-2 border-white rounded-3xl hidden" --}}
                        <input type="text" id="autocomplete-input" placeholder="Search Directory">
                        <div id="suggestions" class="suggestions bg-white absolute top-full  w-full left-0 right-0">
                        </div>
                    </div>
                    <a href="#menu" class="nav-menu-link lg:hidden text-white text-xl">
                        <i class="fa-solid fa-bars"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>
    @yield('content')
    @include('components.web.modals', [
        'policies' => $modalData['Information Technology'][0],
        'procedures' => $modalData['Information Technology'][1],
    ])
    {{-- <footer class="py-4">
        <div class="container">
            <div class="flex flex-wrap md:flex-nowrap gap-2 sm:justify-between justify-center text-white">
                <div class="text-sm text-center md:text-left">&copy; 2024 Qatar Manpower Solutions Company (Jusour),
                    All
                    Right Reserved</div>
                <div class="flex gap-4 flex-wrap sm:flex-nowrap justify-center items-center">
                    <a href="mailto:fo@jusour.qa">
                        <i class="fa-regular fa-envelope"></i>
                        info@jusour.qa
                    </a>
                    <a href="tel:+97444011044">
                        <i class="fa-solid fa-phone"></i>
                        +974 44011044
                    </a>
                    <div class="flex text-white gap-2 text-xl">
                        <a href="https://www.facebook.com/jusourqatar" target="_blank"><i
                                class="fa-brands fa-facebook"></i></a>
                        <a href="https://x.com/Jusour_qa" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="https://www.linkedin.com/in/jusourqa" target="_blank"><i
                                class="fa-brands fa-linkedin"></i></a>
                    </div>

                </div>
            </div>
    </footer> --}}
    <footer class="footer-sec">
        <div class="container pb-3 lg:pb-5">
            <div class="grid grid-cols-1 md:grid-cols-6 lg:grid-cols-12 gap-4">
                <div class="col-span-6 text-start">
                    <div class="button-logo-wrap justify-start flex flex-col items-start">
                        <img class="footer-logo img-fluid mt-0 mt-lg-4"
                            src="https://jusour.qa/web/assets/images/logo-footer.png" alt="">
                    </div>
                </div>

                <div class="col-span-3 col-lg-2">
                    <h5 class="text-white mb-3 lg:mb-4 mt-4 lg:mt-4 font-bold text-xl">{{ __('Useful Links') }}</h5>
                    <ul class="footer-menu" id="footer-menu-list">
                        <li><a class="nav-item"
                                href="https://iaifgs.fa.ocs.oraclecloud.com/fscmUI/faces/FuseWelcome">{{ __('ERP') }}</a>
                        </li>
                        <li><a class="nav-item" href="{{ url('/') }}">{{ __('Jusour Mobile App') }}</a>
                        </li>
                        <li><a class="nav-item" href="{{ url('/') }}">{{ __('Privilege Card Mobile App') }}</a>
                        </li>
                    </ul>
                </div>
                <div class="col-12 lg:col-span-4 xl:col-span-3">
                    <h5 class="text-white mb-3 lg:mb-4 mt-4 lg:mt-4 font-bold text-xl">{{ __('Contact') }}</h5>
                    <div class="footer-address">
                        <ul>
                            <li>
                                <p class="d-flex align-items-center text-white mb-0">{{ __('Email') }} : </p><span>
                                    <a class="text-white" href="mailto:info@jusour.qa">info@jusour.qa</a></span>
                            </li>
                            <li>
                                <p class="d-flex align-items-center text-white mb-0">{{ __('Phone') }} : </p><span>
                                    <a class="text-white" dir="ltr" href="tel:+974 44011044">+974
                                        44011044</a></span>
                            </li>
                            <li>
                                <p class="d-flex align-items-center text-white mb-0">{{ __('Address') }} : </p>
                                <span><a class="text-white" target="_blank"
                                        href="https://maps.app.goo.gl/e8c1Qngf7Ak8zKZQ7">{{ __('Doha Tower') }}</a></span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="lg:col-span-6  ">
                    <ul class="footer-social" id="">
                        <li> <a class="nav-item" href="https://x.com/Jusour_qa" data-bs-toggle="tooltip"
                                data-bs-html="true" target="_blank" aria-label="&lt;b&gt;X&lt;/b&gt;">
                                <svg class="bi bi-twitter-x" xmlns="http://www.w3.org/2000/svg" width="28"
                                    height="28" fill="#ffffff" viewBox="0 0 16 16">
                                    <path
                                        d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z">
                                    </path>
                                </svg></a></li>
                        <li> <a class="nav-item" href="https://www.instagram.com/jusour_qa/" data-bs-toggle="tooltip"
                                data-bs-html="true" target="_blank" aria-label="&lt;b&gt;Instagram&lt;/b&gt;">
                                <svg class="bi bi-instagram" xmlns="http://www.w3.org/2000/svg" width="28"
                                    height="28" fill="#ffffff" viewBox="0 0 16 16">
                                    <path
                                        d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334">
                                    </path>
                                </svg></a></li>
                        <li><a class="nav-item" href="https://www.facebook.com/jusourqatar" data-bs-toggle="tooltip"
                                data-bs-html="true" target="_blank" aria-label="&lt;b&gt;Facebook&lt;/b&gt;">
                                <svg id="Layer_1" fill="#ffffff" height="29px" width="29px" version="1.1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    viewBox="0 0 310 310" xml:space="preserve" stroke="#ffffff">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <g id="XMLID_834_">
                                            <path id="XMLID_835_"
                                                d="M81.703,165.106h33.981V305c0,2.762,2.238,5,5,5h57.616c2.762,0,5-2.238,5-5V165.765h39.064 c2.54,0,4.677-1.906,4.967-4.429l5.933-51.502c0.163-1.417-0.286-2.836-1.234-3.899c-0.949-1.064-2.307-1.673-3.732-1.673h-44.996 V71.978c0-9.732,5.24-14.667,15.576-14.667c1.473,0,29.42,0,29.42,0c2.762,0,5-2.239,5-5V5.037c0-2.762-2.238-5-5-5h-40.545 C187.467,0.023,186.832,0,185.896,0c-7.035,0-31.488,1.381-50.804,19.151c-21.402,19.692-18.427,43.27-17.716,47.358v37.752H81.703 c-2.762,0-5,2.238-5,5v50.844C76.703,162.867,78.941,165.106,81.703,165.106z">
                                            </path>
                                        </g>
                                    </g>
                                </svg></a></li>
                        <li> <a class="nav-item" href="https://www.linkedin.com/company/jusourqa/"
                                data-bs-toggle="tooltip" data-bs-html="true" target="_blank"
                                aria-label="&lt;b&gt;LinkedIn&lt;/b&gt;">
                                <svg class="bi bi-linkedin" xmlns="http://www.w3.org/2000/svg" width="28"
                                    height="28" fill="#ffffff" viewBox="0 0 16 16">
                                    <path
                                        d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z">
                                    </path>
                                </svg></a></li>
                        <li> <a class="nav-item" href="https://www.youtube.com/@JusourQatar" data-bs-toggle="tooltip"
                                data-bs-html="true" target="_blank" aria-label="&lt;b&gt;LinkedIn&lt;/b&gt;">
                                <svg class="bi bi-youtube" xmlns="http://www.w3.org/2000/svg" width="31"
                                    height="31" fill="#ffffff" viewBox="0 0 16 16">
                                    <path
                                        d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z">
                                    </path>
                                </svg></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container pt-3 lg:pt-8 border-t border-white">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 d-flex justify-content-md-end">
                    <p class="text-white">© 2026 {{ __('Jusour. All Rights Reserved.') }}</p>
                </div>
            </div>
        </div>
        {{-- <div class="scroll-top" style="display: block;">
            <div class="scroll-top-wrap">
                <svg width="22px" height="22px" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 4V20M12 4L8 8M12 4L16 8" stroke="#fff" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </div>
        </div> --}}
    </footer>
    <!-- Modal for CEO Message -->
    <div class="fixed left-0 right-0 top-0 bottom-0 h-full w-full bg-black/50 overflow-x-hidden overflow-y-auto hidden"
        id="policesProceduresModal">
        <div class="overlay-modal fixed left-0 right-0 top-0 bottom-0 h-full w-full bg-black/50"></div>
        <div class="max-w-[550px] w-full mx-auto rounded-lg overflow-hidden relative ">
            <div class="bg-secondary relative text-center font-semibold text-2xl flex justify-center p-2 text-white">
                {{ __('Policies & Procedures') }}
                <a class="text-white absolute right-4 close-in" href="#policesProceduresModal"><i
                        class="fa-solid fa-xmark"></i></a>
            </div>
            <div class="bg-modal">
                <div class="px-8 py-4 content-modal">

                    @foreach ($modalData as $key => $item)
                        <div class="mb-1 mt-5 text-xl font-semibold">{{ $key }}</div>
                        <div class="flex gap-4">
                            @foreach ($item as $pp)
                                <a
                                    @if ($pp['titleEn'] == 'Policies') href="{{ route('policy', [$key]) }}" class="btn-blue"
                                @elseif($pp['titleEn'] == 'Procedures') href="{{ route('procedure', [$key]) }}"
                                class="btn-white" @endif>
                                    {{-- {{ $pp['titleEn'] }} --}}
                                    {{ lang() == 'ar' && !empty($pp['titleAr']) ? $pp['titleAr'] : $pp['titleEn'] }}
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
                <div class="border-t border-t-black/25 px-8 py-2 flex justify-end">
                    <a class="btn-white close-in" href="#policesProceduresModal">{{ __('Close') }}</a>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/slick.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('theme/js/select2.min.js') }}" nonce="intranet"></script>
    <script type="text/javascript" src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
    <script type="text/javascript" src="{{ asset('assets/js/script.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/index.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: 'Select a country'
            });
            $(document).on('click', function(e) {
                const target = $(".search-bar")[0];
                console.log(target.contains(e.target));

                if (target === e.target || target.contains(e.target)) {
                    if ($('#search').val() == '' && e.target.id != 'search') {
                        $('.search-bar').toggleClass('active');
                        $('#search-btn').attr('type', 'button')
                    } else {
                        $('.search-bar').addClass('active');
                        $('#search-btn').attr('type', 'submit')
                    }
                } else {
                    $('.search-bar').removeClass('active');
                    $('#search-btn').attr('type', 'button')
                }
            })
        });
    </script>
    @yield('javaScript')

    @if (Session::has('success'))
        <div class="success">
            <div class="toast">
                <div class="toast-header">
                    <strong>Success</strong>
                    <small>{{ now()->diffForHumans() }}</small>
                </div>
                <div class="toast-body">
                    {{ Session::get('success') }}
                </div>
            </div>
        </div>
    @endif
</body>

</html>
