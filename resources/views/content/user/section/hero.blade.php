<!-- ========================= HERO SECTION START ========================= -->
<div class="rs-banner-section2 relative overflow-hidden">
    <!-- Green Notice Bar -->
    <div class="top-notice-bar absolute top-0 left-0 w-full z-50">
        <div class="container d-flex align-items-center">
            <div class="latest-label">
                <a href="{{ url('user/notices') }}" class="text-white text-decoration-none">
                    <i class="fa fa-bullhorn me-1"></i> সর্বশেষ নোটিশ
                </a>
            </div>

            <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
                @if ($notices->count() > 0)
                    @foreach ($notices as $notice)
                        <span class="notice-item">
                            <span class="bullet"></span>
                            <a href="{{ url('notice/' . $notice->id) }}">{{ $notice->description }}</a>
                            @if ($notice->created_at->isToday())
                                <span class="new-blink">New</span>
                            @endif
                        </span>
                    @endforeach
                @else
                    <span class="notice-item">Hanif English Academy-তে আপনাকে স্বাগতম! নতুন সব খবরের জন্য চোখ
                        রাখুন।</span>
                @endif
            </marquee>
        </div>
    </div>

    <!-- Hero Image -->
    <div class="hero-image-wrapper">
        <img src="{{ asset('storage/' . $page->hero_img) }}" alt="hero" class="w-full h-auto" />
        <div class="hero-overlay"></div> <!-- হালকা গ্রিন ওভারলে যাতে টেক্সট ভালো দেখা যায় -->
    </div>

    <!-- Banner Content -->
    <div class="banner-inner">
        <div class="container">
            <div class="banner-text">
                <div class="sl-sub-title">Inspiring Excellence</div>
                <h2 class="banner-title">
                    <span class="text-edu-light">{{ $page->hero_title }}</span>
                    <p class="hero-desc">{{ $page->hero_description }}</p>
                </h2>
                <div class="btn-area pt-20">
                    <a href="{{ url('admission/contact') }}" class="readon-green">
                        Admission Now <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Decorative Elements -->
    <div class="animate">
        <div class="circle1"><img src="{{ asset('images/circle.png') }}" alt=""></div>
        <div class="circle2"><img src="{{ asset('images/circle.png') }}" alt=""></div>
    </div>
</div>

<style>
    :root {
        --edu-green-dark: #1b4332;
        --edu-green-mid: #2d6a4f;
        --edu-green-light: #40916c;
        --edu-accent: #95d5b2;
    }

    /* Notice Bar styling */
    .top-notice-bar {
        background: rgba(27, 67, 50, 0.9);
        /* Dark Green Semi-transparent */
        backdrop-filter: blur(8px);
        color: #ffffff;
        padding: 8px 0;
        border-bottom: 3px solid var(--edu-accent);
    }

    .latest-label {
        background: #f59e0b;
        /* Golden Yellow for visibility */
        color: #000;
        padding: 5px 18px;
        font-weight: 800;
        font-size: 13px;
        border-radius: 50px 0 50px 0;
        margin-right: 20px;
        white-space: nowrap;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .notice-item {
        margin-right: 60px;
        font-size: 15px;
        font-weight: 500;
    }

    .notice-item a {
        color: #e2e8f0;
        text-decoration: none;
        transition: 0.3s;
    }

    .notice-item a:hover {
        color: var(--edu-accent);
    }

    .bullet {
        height: 10px;
        width: 10px;
        background-color: var(--edu-accent);
        border-radius: 50%;
        display: inline-block;
        margin-right: 10px;
    }

    .new-blink {
        background: #ef4444;
        color: white;
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 20px;
        margin-left: 5px;
        font-weight: bold;
        animation: blink 1.2s infinite;
    }

    /* Hero Text Adjustments */
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(27, 67, 50, 0.7), transparent);
    }

    .sl-sub-title {
        color: var(--edu-accent);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }

    .text-edu-light {
        color: #ffffff;
        display: block;
        font-size: 1.2em;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero-desc {
        color: #f0fdf4;
        font-size: 18px;
        margin-top: 15px;
        max-width: 600px;
        line-height: 1.6;
    }

    /* Green Button */
    .readon-green {
        background: var(--edu-green-mid);
        color: white !important;
        padding: 12px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        transition: 0.4s;
        border: 2px solid var(--edu-green-mid);
    }

    .readon-green:hover {
        background: transparent;
        color: white !important;
        border-color: #fff;
        transform: translateY(-3px);
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }
    }

    @media (max-width: 768px) {
        .hero-desc {
            font-size: 14px;
        }

        .latest-label {
            padding: 4px 10px;
            font-size: 11px;
        }
    }
</style>
<!-- ========================= HERO SECTION END ========================= -->
