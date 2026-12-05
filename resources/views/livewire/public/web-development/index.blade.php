@section('meta')
<title>Website Development Company in Noida | Custom Web Solutions </title>
<meta name="description" content="Looking for the best website development company in Noida? Technonika offers custom website development, responsive web design, and scalable web solutions for your business.">
<meta name="keywords" content="website development company Noida, custom website development, responsive web design, website development services, website design company">
@endsection

<div>

    <section class="bg-black text-white mt-24 md:mt-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

                <!-- LEFT CONTENT -->
                <div class="text-center lg:text-left">

                    <!-- H1 -->
                    <h1 class="font-bold leading-tight mb-6
                    text-[clamp(28px,6vw,52px)]">
                        Build a High-Performing Website
                        <span class="block text-primary mt-2">
                            Best Website Development Company in Noida
                        </span>
                    </h1>

                    <!-- Sub-headline -->
                    <p class="text-white/80 text-base sm:text-lg md:text-xl
                    leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                        Fast, responsive, SEO-friendly websites that grow
                        traffic, leads, and sales.
                    </p>

                    <!-- Bullet Points -->
                    <ul class="space-y-4 mb-8 text-white/80
                    max-w-xl mx-auto lg:mx-0">

                        <li class="flex items-start gap-3 text-left">
                            <i class="ri-checkbox-circle-line text-primary text-xl mt-1"></i>
                            <span>
                                Custom website development tailored to your business goals
                            </span>
                        </li>

                        <li class="flex items-start gap-3 text-left">
                            <i class="ri-checkbox-circle-line text-primary text-xl mt-1"></i>
                            <span>
                                E-commerce, WordPress, SaaS & enterprise website solutions
                            </span>
                        </li>

                        <li class="flex items-start gap-3 text-left">
                            <i class="ri-checkbox-circle-line text-primary text-xl mt-1"></i>
                            <span>
                                Optimized for Google rankings, speed, and engagement
                            </span>
                        </li>

                    </ul>

                    <!-- Supporting Line -->
                    <p class="text-white/70 leading-relaxed mb-10
                    max-w-xl mx-auto lg:mx-0">
                        As a trusted website development company in Noida, we help startups,
                        SMEs, and enterprises build websites that not only look great
                        but are strategically developed to rank on Google and convert
                        visitors into customers.
                    </p>

                    <!-- CTA -->
                    <a href="{{ route('portfolio') }}"
                        class="inline-flex items-center gap-2 text-primary
                          font-semibold hover:underline transition">
                        <i class="ri-arrow-right-line"></i>
                        View Our Portfolio
                    </a>

                </div>

                <!-- RIGHT FORM -->
                <div class="bg-white/5 backdrop-blur border border-white/15
                        rounded-xl p-6 shadow-lg
                        max-w-md w-full mx-auto lg:ml-auto">

                    <h3 class="text-lg font-semibold mb-1 text-center lg:text-left">
                        Get a <span class="text-primary">Free Quote</span>
                    </h3>

                    <p class="text-white/60 text-sm mb-5
                          text-center lg:text-left">
                        Tell us about your project and we’ll get back shortly.
                    </p>

                    @if($successTop)
                    <div class="bg-green-500/10 border border-green-500/30 rounded-lg p-4 mb-4">
                        <p class="text-green-400 text-sm text-center font-medium flex items-center justify-center gap-2">
                            <i class="ri-checkbox-circle-line text-lg"></i>
                            Thanks! We will contact you shortly.
                        </p>
                    </div>
                    @endif

                    <form wire:submit.prevent="submitTop" class="space-y-4">

                        <input type="text" placeholder="Full Name"
                            wire:model.defer="topName"
                            class="w-full bg-transparent border border-white/20
                               rounded-md px-3 py-2.5 text-sm text-white
                               placeholder-white/40 focus:outline-none
                               focus:border-primary transition">
                        @error('topName') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                        <input type="email" placeholder="Email Address (optional)"
                            wire:model.defer="topEmail"
                            class="w-full bg-transparent border border-white/20
                               rounded-md px-3 py-2.5 text-sm text-white
                               placeholder-white/40 focus:outline-none
                               focus:border-primary transition">
                        @error('topEmail') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                        <input type="tel" placeholder="Phone Number (required)"
                            required aria-required="true"
                            wire:model.defer="topPhone"
                            class="w-full bg-transparent border border-white/20
                               rounded-md px-3 py-2.5 text-sm text-white
                               placeholder-white/40 focus:outline-none
                               focus:border-primary transition">
                        @error('topPhone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                        <select wire:model.defer="topService"
                            class="w-full bg-transparent border border-white/20
                               rounded-md px-3 py-2.5 text-sm text-white
                               focus:outline-none focus:border-primary">
                            <option value="">Select Service</option>
                            <option value="Website Development">Website Development</option>
                            <option value="E-commerce Website">E-commerce Website</option>
                            <option value="WordPress Development">WordPress Development</option>
                            <option value="Custom Web Application">Custom Web Application</option>
                        </select>

                        <textarea rows="3" placeholder="Project details (optional)"
                            wire:model.defer="topMessage"
                            class="w-full bg-transparent border border-white/20
                               rounded-md px-3 py-2.5 text-sm text-white
                               placeholder-white/40 focus:outline-none
                               focus:border-primary transition"></textarea>
                        @error('topMessage') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                        <!-- Turnstile Captcha -->
                        <!-- Top Form -->
                        <div wire:ignore
                            class="cf-turnstile"
                            data-sitekey="{{ config('services.turnstile.site_key') }}"
                            data-callback="onTurnstileSuccessTop">
                        </div>
                        @error('turnstileTokenTop') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                        <button type="submit"
                            wire:loading.attr="disabled"
                            class="w-full bg-primary text-black
                               font-medium py-2.5 rounded-md
                               hover:opacity-90 transition">
                            <span wire:loading.remove>Get Free Quote</span>
                            <span wire:loading>Sending...</span>
                        </button>

                        <p class="text-[11px] text-white/50 text-center">
                            No spam. Your information is safe with us.
                        </p>

                    </form>
                </div>

            </div>

        </div>
    </section>

    <section class="bg-black py-16 sm:py-20 lg:py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <!-- Section Heading -->
            <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-16">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl
                       font-bold text-white leading-tight">
                    Work <span class="text-primary">We’ve Delivered</span>
                </h2>
                <p class="mt-4 text-white/70 text-base sm:text-lg leading-relaxed">
                    Numbers that reflect our experience, trust,
                    and long-term partnerships.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6 lg:gap-8">

                <!-- Stat Card -->
                <div class="group bg-white/5 border border-white/15 backdrop-blur
                        rounded-xl p-5 sm:p-6 text-center
                        hover:border-primary/60 transition-all">

                    <h3 class="text-3xl sm:text-4xl font-bold text-primary mb-2">
                        80+
                    </h3>
                    <p class="text-white/70 text-xs sm:text-sm leading-snug">
                        Projects Delivered
                    </p>
                </div>

                <div class="group bg-white/5 border border-white/15 backdrop-blur
                        rounded-xl p-5 sm:p-6 text-center
                        hover:border-primary/60 transition-all">

                    <h3 class="text-3xl sm:text-4xl font-bold text-primary mb-2">
                        80+
                    </h3>
                    <p class="text-white/70 text-xs sm:text-sm leading-snug">
                        Clients Served
                    </p>
                </div>

                <div class="group bg-white/5 border border-white/15 backdrop-blur
                        rounded-xl p-5 sm:p-6 text-center
                        hover:border-primary/60 transition-all">

                    <h3 class="text-3xl sm:text-4xl font-bold text-primary mb-2">
                        15+
                    </h3>
                    <p class="text-white/70 text-xs sm:text-sm leading-snug">
                        Ongoing Client Engagements
                    </p>
                </div>

                <div class="group bg-white/5 border border-white/15 backdrop-blur
                        rounded-xl p-5 sm:p-6 text-center
                        hover:border-primary/60 transition-all">

                    <h3 class="text-3xl sm:text-4xl font-bold text-primary mb-2">
                        10+
                    </h3>
                    <p class="text-white/70 text-xs sm:text-sm leading-snug">
                        Expert Professionals
                    </p>
                </div>

                <div class="group bg-white/5 border border-white/15 backdrop-blur
                        rounded-xl p-5 sm:p-6 text-center
                        hover:border-primary/60 transition-all
                        sm:col-span-3 lg:col-span-1">

                    <h3 class="text-3xl sm:text-4xl font-bold text-primary mb-2">
                        7+
                    </h3>
                    <p class="text-white/70 text-xs sm:text-sm leading-snug">
                        Years of Proven Experience
                    </p>
                </div>

            </div>

        </div>

        <!-- Subtle Glow -->
        <div class="absolute top-1/2 left-0 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/2 right-0 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
    </section>

    @if(isset($webDevelopmentPortfolios) && $webDevelopmentPortfolios->isNotEmpty())
        <x-portfolio.horizontal-slider :items="$webDevelopmentPortfolios" />
    @endif

    <section class="bg-black text-white py-6 md:py-16 sm:py-20 lg:py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-2 md:px-6">

            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

                <!-- LEFT CONTENT -->
                <div class="text-center lg:text-left max-w-xl mx-auto lg:mx-0">

                    <h2 class="font-bold leading-tight mb-6
                    text-[clamp(26px,5vw,48px)]">
                        Why a
                        <span class="text-primary block sm:inline">
                            Professionally Developed Website
                        </span>
                        Matters Today
                    </h2>

                    <p class="text-white/80 text-base sm:text-lg
                    leading-relaxed mb-5">
                        Your website is often the first interaction a potential
                        customer has with your brand. A slow, outdated, or poorly
                        optimized site can push users away within seconds.
                    </p>

                    <p class="text-white/80 text-base sm:text-lg
                    leading-relaxed">
                        A well-structured, SEO-friendly website builds trust,
                        improves visibility on search engines, and increases
                        conversions over time.
                    </p>

                </div>

                <!-- RIGHT FEATURE CARD -->
                <div class="bg-white/5 backdrop-blur border border-white/15
                        rounded-2xl p-6 sm:p-8 lg:p-10 shadow-lg
                        max-w-xl mx-auto lg:mx-0">

                    <p class="text-white/70 leading-relaxed mb-6">
                        As a trusted Noida website development company, we build
                        websites focused on performance, growth, and long-term
                        success.
                    </p>

                    <h3 class="text-lg sm:text-xl font-semibold
                           mb-5 text-primary">
                        Our Development Focus
                    </h3>

                    <ul class="space-y-5 text-white/80">

                        <li class="flex items-start gap-4">
                            <i class="ri-smartphone-line text-primary text-xl mt-1"></i>
                            <span>
                                Mobile-first and fully responsive layouts for
                                all devices
                            </span>
                        </li>

                        <li class="flex items-start gap-4">
                            <i class="ri-speed-line text-primary text-xl mt-1"></i>
                            <span>
                                Fast loading speed with Core Web Vitals
                                optimization
                            </span>
                        </li>

                        <li class="flex items-start gap-4">
                            <i class="ri-code-s-slash-line text-primary text-xl mt-1"></i>
                            <span>
                                Clean, structured code for better crawlability
                                and SEO
                            </span>
                        </li>

                        <li class="flex items-start gap-4">
                            <i class="ri-user-heart-line text-primary text-xl mt-1"></i>
                            <span>
                                User-centric design focused on engagement
                                and conversions
                            </span>
                        </li>

                    </ul>

                </div>

            </div>

        </div>
    </section>

    <section class="bg-black text-white py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold">
                    Our <span class="text-primary">Website Development Services</span> in Noida
                </h2>
                <p class="mt-5 text-white/70 text-lg">
                    Technology-driven website solutions built for performance, scalability,
                    and long-term business growth.
                </p>
            </div>

            <!-- Services Grid -->
            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8 md:gap-5">

                <!-- Website Development -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/html.webp') }}" alt="Website Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Website Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        High-performance business websites designed for speed, security, and scalability. Ideal for
                        startups, SMEs, and enterprises looking to build a strong online presence.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- Ecommerce Development -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/woocommerce.webp') }}" alt="Ecommerce Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Ecommerce Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Conversion-focused eCommerce websites with secure payment integration, smooth checkout,
                        and scalable architecture to grow online sales.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- PHP Development -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/php.webp') }}" alt="PHP Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">PHP Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Robust PHP-based web solutions built for performance, flexibility, and long-term
                        maintainability across business applications.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- WordPress -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/wordpress.webp') }}" alt="WordPress Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">WordPress Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        SEO-friendly and easy-to-manage WordPress websites customized for business growth, lead
                        generation, and content scalability.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- Magento -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/magento.webp') }}" alt="Magento Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Magento Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Enterprise-grade Magento eCommerce solutions designed for large catalogs, advanced
                        integrations, and high-traffic online stores.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/nodejs.webp') }}" alt="MERN Stack Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>

                    <h3 class="text-lg font-semibold mb-3">MERN Stack Development</h3>

                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Scalable and high-performance web applications using MongoDB, Express,
                        React, and Node.js — ideal for modern, real-time, and data-driven platforms.
                    </p>

                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="285" height="177" src="{{ asset('images/tech/wix.webp') }}" alt="Magento Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Wix Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Modern Wix websites built for small businesses and professionals who need quick deployment
                        with clean design and functionality.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/codeigniter.webp') }}" alt="Magento Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Codeigniter Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Lightweight and high-performance web applications developed using CodeIgniter for faster
                        execution and clean architecture.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- Shopify -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="171" height="128" src="{{ asset('images/tech/shopify.webp') }}" alt="Shopify Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Shopify Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Fast and scalable Shopify stores optimized
                        for mobile experience and conversions.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="800" height="600" src="{{ asset('images/tech/symfonypng.webp') }}" alt="Symfony Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Symfony Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Enterprise-level Symfony solutions for complex, high-performance web applications with long-
                        term scalability.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- Laravel -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="128" height="128" src="{{ asset('images/tech/laravel.webp') }}" alt="Laravel Development"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Laravel Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        Secure and scalable Laravel applications
                        for custom and enterprise solutions.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- Frameworks -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-7 hover:border-primary transition group">
                    <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white/10 mb-5 group-hover:bg-white/15 transition">
                        <img width="202" height="249" src="{{ asset('images/tech/yii.webp') }}" alt="Symfony Yii CakePHP"
                            class="max-h-7 w-auto object-contain opacity-90 group-hover:opacity-100 transition">
                    </div>
                    <h3 class="text-lg font-semibold mb-3">Yii Development</h3>
                    <p class="text-white/70 text-sm leading-relaxed mb-5">
                        High-speed Yii framework development for complex web applications requiring efficiency,
                        security, and scalability.
                    </p>
                    <a href="#" class="text-primary text-sm font-medium inline-flex items-center gap-2">
                        Learn more <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

            </div>

        </div>
    </section>
    <section>
        <div class="bg-black text-white py-12 px-[2%] md:px-[9%] bg-black">
            <div class="container mx-auto flex flex-col my-12 md:my-24">

                <!-- LEFT INFO -->
                <div class="flex flex-col w-full md:sticky md:top-36 lg:w-2/3 px-4 mb-12 md:mb-0">
                    <div class="max-w-3xl mb-16">

                        <h2 class="text-3xl md:text-4xl lg:text-5xl font-semibold leading-tight text-white mb-4">
                            Our <span class="text-primary font-bold">Process</span>
                        </h2>

                        <p class="text-sm md:text-justify text-white/80 leading-relaxed">
                            We follow a simple and transparent process that keeps everything clear
                            and comfortable for you from start to finish. Each step is designed
                            to reduce confusion, save time, and support your business goals.
                        </p>
                    </div>

                    <button @click="$dispatch('open-modal', { to: 'contact' })"
                        class="mr-auto px-6 py-2.5 rounded-full
                          border border-primary text-primary
                          hover:bg-primary hover:text-black transition">
                        Start Your Project
                    </button>
                </div>

                <!-- RIGHT TIMELINE -->
                <div class="w-full justify-center flex">
                    <div class="md:ml-12 lg:w-2/3">
                        <div class="relative overflow-hidden p-6 md:p-10">

                            <!-- CENTER LINE -->
                            <div class="absolute h-full border-l border-primary left-1/2"></div>

                            <!-- STEP 01 -->
                            <div class="mb-14 flex justify-between flex-row-reverse items-center w-full relative">

                                <div class="absolute left-1/2 -translate-x-1/2
                                        w-12 h-12 rounded-full bg-primary text-black
                                        flex items-center justify-center shadow-lg z-20">
                                    <i class="ri-chat-3-line text-xl"></i>
                                </div>

                                <div class="w-5/12"></div>

                                <div class="w-5/12 text-right">
                                    <p class="text-primary font-semibold mb-1">Step 01</p>
                                    <h4 class="font-bold text-lg md:text-2xl mb-2">Discuss & Agree</h4>
                                    <p class="text-xs md:text-sm text-white/80 leading-relaxed md:text-justify">
                                        We understand your ideas, goals, and expectations clearly so
                                        everyone starts on the same page.
                                    </p>
                                </div>
                            </div>

                            <!-- STEP 02 -->
                            <div class="mb-14 flex justify-between items-center w-full relative">

                                <div class="absolute left-1/2 -translate-x-1/2
                                        w-12 h-12 rounded-full bg-primary text-black
                                        flex items-center justify-center shadow-lg z-20">
                                    <i class="ri-road-map-line text-xl"></i>
                                </div>

                                <div class="w-5/12"></div>

                                <div class="w-5/12 text-left">
                                    <p class="text-primary font-semibold mb-1">Step 02</p>
                                    <h4 class="font-bold text-lg md:text-2xl mb-2">Planning</h4>
                                    <p class="text-xs md:text-sm text-white/80 leading-relaxed md:text-justify">
                                        We create a clear roadmap explaining tasks, timelines, and
                                        execution so everything stays organized.
                                    </p>
                                </div>
                            </div>

                            <!-- STEP 03 -->
                            <div class="mb-14 flex justify-between flex-row-reverse items-center w-full relative">

                                <div class="absolute left-1/2 -translate-x-1/2
                                        w-12 h-12 rounded-full bg-primary text-black
                                        flex items-center justify-center shadow-lg z-20">
                                    <i class="ri-pencil-ruler-2-line text-xl"></i>
                                </div>

                                <div class="w-5/12"></div>

                                <div class="w-5/12 text-right">
                                    <p class="text-primary font-semibold mb-1">Step 03</p>
                                    <h4 class="font-bold text-lg md:text-2xl mb-2">Designing</h4>
                                    <p class="text-xs md:text-sm text-white/80 leading-relaxed md:text-justify">
                                        We turn ideas into clear, user-friendly designs and refine them
                                        until they match your vision.
                                    </p>
                                </div>
                            </div>

                            <!-- STEP 04 -->
                            <div class="mb-14 flex justify-between items-center w-full relative">

                                <div class="absolute left-1/2 -translate-x-1/2
                                        w-12 h-12 rounded-full bg-primary text-black
                                        flex items-center justify-center shadow-lg z-20">
                                    <i class="ri-code-box-line text-xl"></i>
                                </div>

                                <div class="w-5/12"></div>

                                <div class="w-5/12 text-left">
                                    <p class="text-primary font-semibold mb-1">Step 04</p>
                                    <h4 class="font-bold text-lg md:text-2xl mb-2">Development</h4>
                                    <p class="text-xs md:text-sm text-white/80 leading-relaxed md:text-justify">
                                        We build the solution step by step with secure, scalable,
                                        and high-performance code.
                                    </p>
                                </div>
                            </div>

                            <!-- STEP 05 -->
                            <div class="mb-14 flex justify-between flex-row-reverse items-center w-full relative">

                                <div class="absolute left-1/2 -translate-x-1/2
                                        w-12 h-12 rounded-full bg-primary text-black
                                        flex items-center justify-center shadow-lg z-20">
                                    <i class="ri-bug-line text-xl"></i>
                                </div>

                                <div class="w-5/12"></div>

                                <div class="w-5/12 text-right">
                                    <p class="text-primary font-semibold mb-1">Step 05</p>
                                    <h4 class="font-bold text-lg md:text-2xl mb-2">Testing</h4>
                                    <p class="text-xs md:text-sm text-white/80 leading-relaxed md:text-justify">
                                        We test performance, usability, and reliability to ensure
                                        a smooth and stable experience.
                                    </p>
                                </div>
                            </div>

                            <!-- STEP 06 -->
                            <div class="mb-14 flex justify-between items-center w-full relative">

                                <div class="absolute left-1/2 -translate-x-1/2
                                        w-12 h-12 rounded-full bg-primary text-black
                                        flex items-center justify-center shadow-lg z-20">
                                    <i class="ri-rocket-line text-xl"></i>
                                </div>

                                <div class="w-5/12"></div>

                                <div class="w-5/12 text-left">
                                    <p class="text-primary font-semibold mb-1">Step 06</p>
                                    <h4 class="font-bold text-lg md:text-2xl mb-2">Final Launch</h4>
                                    <p class="text-xs md:text-sm text-white/80 leading-relaxed md:text-justify">
                                        We launch carefully and continue supporting you as your
                                        business grows.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="bg-black text-white py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold">
                    Our <span class="text-primary">Proven Web Development Process</span>
                </h2>
                <p class="mt-5 text-white/70 text-lg">
                    We follow a structured and transparent development process
                    to deliver consistent, measurable results.
                </p>
            </div>

            <!-- Process Steps -->
            <div class="max-w-5xl mx-auto space-y-8">

                <!-- Step 1 -->
                <div class="flex gap-6 bg-white/5 border border-white/15
                        rounded-2xl p-6 md:p-8 hover:border-primary transition">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full
                            bg-primary/15 text-primary
                            flex items-center justify-center text-xl font-semibold">
                        1
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2 flex items-center gap-2">
                            <i class="ri-search-line text-primary"></i>
                            Discovery & Requirement Analysis
                        </h3>
                        <p class="text-white/80 leading-relaxed">
                            We understand your business, target audience, competitors,
                            and project goals to ensure the right strategic foundation
                            before development begins.
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex gap-6 bg-white/5 border border-white/15
                        rounded-2xl p-6 md:p-8 hover:border-primary transition">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full
                            bg-primary/15 text-primary
                            flex items-center justify-center text-xl font-semibold">
                        2
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2 flex items-center gap-2">
                            <i class="ri-layout-masonry-line text-primary"></i>
                            UI/UX Strategy & Wireframing
                        </h3>
                        <p class="text-white/80 leading-relaxed">
                            We design intuitive layouts and wireframes that guide
                            users toward action while maintaining clarity,
                            usability, and brand consistency.
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex gap-6 bg-white/5 border border-white/15
                        rounded-2xl p-6 md:p-8 hover:border-primary transition">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full
                            bg-primary/15 text-primary
                            flex items-center justify-center text-xl font-semibold">
                        3
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2 flex items-center gap-2">
                            <i class="ri-code-box-line text-primary"></i>
                            Development & Quality Testing
                        </h3>
                        <p class="text-white/80 leading-relaxed">
                            Our developers build fast, secure, and SEO-friendly websites,
                            thoroughly tested across devices, browsers, and screen sizes
                            for consistent performance.
                        </p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="flex gap-6 bg-white/5 border border-white/15
                        rounded-2xl p-6 md:p-8 hover:border-primary transition">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full
                            bg-primary/15 text-primary
                            flex items-center justify-center text-xl font-semibold">
                        4
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2 flex items-center gap-2">
                            <i class="ri-speed-line text-primary"></i>
                            SEO & Performance Optimization
                        </h3>
                        <p class="text-white/80 leading-relaxed">
                            Before launch, we optimize page speed, on-page SEO elements,
                            and technical factors to ensure strong search engine
                            visibility and Core Web Vitals readiness.
                        </p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="flex gap-6 bg-white/5 border border-white/15
                        rounded-2xl p-6 md:p-8 hover:border-primary transition">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full
                            bg-primary/15 text-primary
                            flex items-center justify-center text-xl font-semibold">
                        5
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2 flex items-center gap-2">
                            <i class="ri-rocket-line text-primary"></i>
                            Launch & Post-Launch Support
                        </h3>
                        <p class="text-white/80 leading-relaxed">
                            After deployment, we monitor performance, handle updates,
                            and provide continuous support to ensure your website
                            remains secure, optimized, and future-ready.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="bg-black text-white py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold">
                    Industries <span class="text-primary">We Serve</span>
                </h2>
                <p class="mt-5 text-white/70 text-lg">
                    We work with businesses across multiple industries, delivering
                    websites tailored to specific user behavior and business goals.
                </p>
            </div>

            <!-- Industries Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Startups -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-rocket-2-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Startups & New Businesses
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Fast, scalable websites that support early growth,
                        validate ideas, and improve investor readiness.
                    </p>
                </div>

                <!-- SMEs -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-building-4-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Small & Medium Enterprises (SMEs)
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Lead-focused websites designed to improve visibility,
                        engagement, and consistent conversions.
                    </p>
                </div>

                <!-- Ecommerce -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-shopping-cart-2-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        E-commerce Brands
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Performance-driven online stores optimized for
                        user experience, speed, and higher sales.
                    </p>
                </div>

                <!-- Corporate -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-shield-star-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Corporate & Enterprise Clients
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Secure, scalable platforms with advanced integrations,
                        compliance, and enterprise-level performance.
                    </p>
                </div>

                <!-- Service Businesses -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-customer-service-2-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Service-Based Businesses
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Websites structured to generate inquiries,
                        capture leads, and improve local visibility.
                    </p>
                </div>

                <!-- Custom Solutions -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-settings-3-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Custom Industry Solutions
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Industry-specific website solutions aligned with
                        real-world workflows, users, and business needs.
                    </p>
                </div>

            </div>

            <!-- Bottom Line -->
            <div class="max-w-4xl mx-auto text-center mt-20">
                <p class="text-white/70 leading-relaxed">
                    This industry-focused approach allows us to build website solutions
                    that align with real-world business needs, user expectations,
                    and long-term growth objectives.
                </p>
            </div>

        </div>
    </section>
    <section class="bg-black text-white py-18 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold">
                    Custom Website <span class="text-primary">vs</span> Template Website
                    <br class="hidden sm:block">
                    <span class="text-white/80 text-2xl md:text-3xl">
                        What’s Better?
                    </span>
                </h2>

                <p class="mt-6 text-white/70 text-lg leading-relaxed">
                    Choosing the right website approach can directly impact
                    your performance, user experience, and SEO success.
                </p>
            </div>

            <!-- Comparison Grid -->
            <div class="grid lg:grid-cols-2 gap-10 items-stretch">

                <!-- Template Website -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-white/30 transition">

                    <div class="flex items-center gap-3 mb-6">
                        <i class="ri-layout-line text-3xl text-white/60"></i>
                        <h3 class="text-2xl font-semibold">
                            Template Website
                        </h3>
                    </div>

                    <p class="text-white/70 leading-relaxed mb-6">
                        Template websites are pre-designed layouts that allow
                        businesses to launch quickly with minimal setup.
                        While they may seem cost-effective initially, they
                        often come with long-term limitations.
                    </p>

                    <ul class="space-y-4 text-white/70 text-sm">
                        <li class="flex gap-3">
                            <i class="ri-time-line text-white/50"></i>
                            Faster launch but limited flexibility
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-brush-line text-white/50"></i>
                            Generic design shared with many businesses
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-speed-line text-white/50"></i>
                            Slower performance due to unused code
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-search-eye-line text-white/50"></i>
                            Limited SEO structure and optimization control
                        </li>
                    </ul>

                </div>

                <!-- Custom Website -->
                <div class="bg-white/5 border border-primary/40 rounded-2xl p-8
                        shadow-lg shadow-primary/10 hover:border-primary transition">

                    <div class="flex items-center gap-3 mb-6">
                        <i class="ri-code-box-line text-3xl text-primary"></i>
                        <h3 class="text-2xl font-semibold">
                            Custom Website
                        </h3>
                    </div>

                    <p class="text-white/80 leading-relaxed mb-6">
                        Custom websites are designed and developed specifically
                        for your business goals, users, and growth strategy.
                        They provide complete control, performance, and scalability.
                    </p>

                    <ul class="space-y-4 text-white/80 text-sm">
                        <li class="flex gap-3">
                            <i class="ri-expand-up-down-line text-primary"></i>
                            Scalable architecture built for future growth
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-flashlight-line text-primary"></i>
                            Faster load times with optimized code
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-seo-line text-primary"></i>
                            SEO-friendly structure for stronger Google visibility
                        </li>
                        <li class="flex gap-3">
                            <i class="ri-fingerprint-line text-primary"></i>
                            Unique brand identity and user experience
                        </li>
                    </ul>

                </div>

            </div>

            <!-- Bottom Recommendation -->
            <div class="max-w-4xl mx-auto text-center mt-20">
                <p class="text-white/70 text-lg leading-relaxed">

                    As an experienced <span class="text-white font-medium">website development company in Noida</span>,
                    we recommend <span class="text-white font-medium">custom website development</span>
                    for businesses focused on long-term growth, higher Google visibility,
                    and improved conversion potential not just a quick launch.
                </p>
            </div>



        </div>
    </section>
    <section class="bg-black py-18 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <!-- Section Header -->
            <div class="text-center max-w-4xl mx-auto mb-20">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                    Why Choose Us as the
                    <span class="text-primary">Best Website Development Company in Noida</span>
                </h2>
                <p class="mt-6 text-white/70 text-lg leading-relaxed">
                    Businesses choose us because we focus on outcomes, not just design.
                </p>
            </div>

            <!-- Feature Cards -->
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

                <!-- Card -->
                <div class="group bg-white/5 backdrop-blur
                        border border-white/15 rounded-2xl p-8
                        hover:border-primary/60 hover:bg-white/10
                        transition-all duration-300">

                    <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/10 text-primary mb-6
                            group-hover:bg-primary/20 transition">
                        <i class="ri-team-line text-2xl"></i>
                    </div>

                    <h3 class="text-xl font-semibold text-white mb-3">
                        Highly Skilled Development Team
                    </h3>

                    <p class="text-white/70 leading-relaxed">
                        Our experienced developers build customized website solutions
                        aligned with your business goals, industry requirements,
                        and long-term growth strategy.
                    </p>
                </div>

                <!-- Card -->
                <div class="group bg-white/5 backdrop-blur
                        border border-white/15 rounded-2xl p-8
                        hover:border-primary/60 hover:bg-white/10
                        transition-all duration-300">

                    <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/10 text-primary mb-6
                            group-hover:bg-primary/20 transition">
                        <i class="ri-search-eye-line text-2xl"></i>
                    </div>

                    <h3 class="text-xl font-semibold text-white mb-3">
                        SEO-Focused Development from Day One
                    </h3>

                    <p class="text-white/70 leading-relaxed">
                        Every website is built with clean code, fast loading speed,
                        and SEO best practices to support strong Google rankings
                        and long-term visibility.
                    </p>
                </div>

                <!-- Card -->
                <div class="group bg-white/5 backdrop-blur
                        border border-white/15 rounded-2xl p-8
                        hover:border-primary/60 hover:bg-white/10
                        transition-all duration-300">

                    <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/10 text-primary mb-6
                            group-hover:bg-primary/20 transition">
                        <i class="ri-price-tag-3-line text-2xl"></i>
                    </div>

                    <h3 class="text-xl font-semibold text-white mb-3">
                        Transparent Pricing & Clear Deliverables
                    </h3>

                    <p class="text-white/70 leading-relaxed">
                        We follow a clear pricing structure with defined scope,
                        timelines, and deliverables — no hidden costs,
                        no surprises.
                    </p>
                </div>

                <!-- Card -->
                <div class="group bg-white/5 backdrop-blur
                        border border-white/15 rounded-2xl p-8
                        hover:border-primary/60 hover:bg-white/10
                        transition-all duration-300">

                    <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/10 text-primary mb-6
                            group-hover:bg-primary/20 transition">
                        <i class="ri-user-settings-line text-2xl"></i>
                    </div>

                    <h3 class="text-xl font-semibold text-white mb-3">
                        Dedicated Project Manager
                    </h3>

                    <p class="text-white/70 leading-relaxed">
                        You get a single point of contact who ensures smooth
                        coordination, regular updates, and clear communication
                        throughout the project lifecycle.
                    </p>
                </div>

                <!-- Card -->
                <div class="group bg-white/5 backdrop-blur
                        border border-white/15 rounded-2xl p-8
                        hover:border-primary/60 hover:bg-white/10
                        transition-all duration-300">

                    <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/10 text-primary mb-6
                            group-hover:bg-primary/20 transition">
                        <i class="ri-time-line text-2xl"></i>
                    </div>

                    <h3 class="text-xl font-semibold text-white mb-3">
                        Timely Delivery & Consistent Communication
                    </h3>

                    <p class="text-white/70 leading-relaxed">
                        Our structured workflows and regular progress updates
                        help us deliver projects on time without compromising
                        quality or performance.
                    </p>
                </div>

                <!-- Card -->
                <div class="group bg-white/5 backdrop-blur
                        border border-white/15 rounded-2xl p-8
                        hover:border-primary/60 hover:bg-white/10
                        transition-all duration-300">

                    <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/10 text-primary mb-6
                            group-hover:bg-primary/20 transition">
                        <i class="ri-line-chart-line text-2xl"></i>
                    </div>

                    <h3 class="text-xl font-semibold text-white mb-3">
                        Competitive Advantage by Design
                    </h3>

                    <p class="text-white/70 leading-relaxed">
                        By combining design, development, and SEO,
                        we create websites that stand out, perform better,
                        and deliver measurable business results.
                    </p>
                </div>

            </div>
        </div>

        <!-- Subtle Background Glow -->
        <div class="absolute top-1/3 left-0 w-72 h-72 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/3 right-0 w-72 h-72 bg-primary/10 rounded-full blur-3xl"></div>
    </section>

    <section class="bg-black text-white py-18 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold">
                    Security, Performance &
                    <span class="text-primary">Compliance Standards</span>
                </h2>
                <p class="mt-6 text-white/70 text-lg leading-relaxed">
                    We follow industry best practices to ensure your website
                    remains secure, fast, reliable, and compliant as your
                    business grows.
                </p>
            </div>

            <!-- Standards Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

                <!-- Secure Coding -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-shield-keyhole-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Secure Coding & HTTPS
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        We follow secure coding standards and implement HTTPS
                        across all websites to protect user data and ensure
                        safe communication.
                    </p>
                </div>

                <!-- Security Updates -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-bug-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Regular Security Updates
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Continuous vulnerability checks and updates help
                        prevent threats and keep your website protected
                        against emerging risks.
                    </p>
                </div>

                <!-- Performance -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-speed-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Core Web Vitals Optimization
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        We optimize websites for speed, responsiveness, and
                        stability to meet Google’s Core Web Vitals standards.
                    </p>
                </div>

                <!-- Scalability -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-expand-up-down-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Scalable Architecture
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Our systems are built to scale smoothly, supporting
                        future growth, higher traffic, and expanding features
                        without performance loss.
                    </p>
                </div>

                <!-- GDPR -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-file-shield-2-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        GDPR-Ready Development
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        We follow privacy-first development practices,
                        ensuring data handling, consent, and compliance
                        with GDPR standards.
                    </p>
                </div>

                <!-- SEO Stability -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-line-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Long-Term SEO Stability
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Secure, fast, and compliant websites help improve
                        search engine trust and maintain consistent SEO
                        performance over time.
                    </p>
                </div>

            </div>

            <!-- Bottom Note -->
            <div class="max-w-4xl mx-auto text-center mt-20">
                <p class="text-white/70 leading-relaxed">
                    These standards protect your business, enhance user trust,
                    and support long-term SEO stability — ensuring your website
                    remains reliable, future-ready, and competitive.
                </p>
            </div>

        </div>
    </section>
    <section class="py-18 bg-black">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Heading -->
            <div class="mb-16 text-center max-w-3xl mx-auto">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl
                       font-semibold tracking-wide leading-tight text-white">
                    Technology
                    <span class="font-bold text-primary">Stack We Work With</span>
                </h2>

                <p class="mt-6 text-white/80 sm:text-lg leading-relaxed">
                    We use modern, reliable, and scalable technologies to build
                    high-performing, future-ready digital solutions.
                </p>
            </div>

            <!-- MARQUEE VIEWPORT -->
            <div class="relative overflow-hidden w-full">

                <!-- MARQUEE TRACK -->
                <div
                    x-data="{ pause: false }"
                    class="flex w-max gap-16 animate-tech-marquee"
                    :class="{ 'pause-tech-marquee': pause }"
                    @mouseenter="pause = true"
                    @mouseleave="pause = false">

                    <!-- LOGOS (FIRST SET) -->
                    <img width="171" height="128" src="{{ asset('images/tech/html.webp') }}" class="tech-logo" alt="HTML">
                    <img width="800" height="600" src="{{ asset('images/tech/css.webp') }}" class="tech-logo" alt="CSS">
                    <img width="800" height="600" src="{{ asset('images/tech/javascript.webp') }}" class="tech-logo" alt="JavaScript">
                    <img width="171" height="128" src="{{ asset('images/tech/react.webp') }}" class="tech-logo" alt="React">
                    <img width="171" height="128" src="{{ asset('images/tech/angular.webp') }}" class="tech-logo" alt="Angular">
                    <img width="171" height="128" src="{{ asset('images/tech/php.webp') }}" class="tech-logo" alt="PHP">
                    <img width="171" height="128" src="{{ asset('images/tech/python.webp') }}" class="tech-logo" alt="Python">
                    <img width="171" height="128" src="{{ asset('images/tech/nodejs.webp') }}" class="tech-logo" alt="Node.js">
                    <img width="128" height="128" src="{{ asset('images/tech/laravel.webp') }}" class="tech-logo" alt="Laravel">
                    <img width="171" height="128" src="{{ asset('images/tech/wordpress.webp') }}" class="tech-logo" alt="WordPress">
                    <img width="171" height="128" src="{{ asset('images/tech/shopify.webp') }}" class="tech-logo" alt="Shopify">
                    <img width="800" height="600" src="{{ asset('images/tech/mysql.webp') }}" class="tech-logo" alt="MySQL">
                    <img width="800" height="600" src="{{ asset('images/tech/mongodb.webp') }}" class="tech-logo" alt="MongoDB">
                    <img width="171" height="128" src="{{ asset('images/tech/codeigniter.webp') }}" class="tech-logo" alt="CodeIgniter">
                    <img width="202" height="249" src="{{ asset('images/tech/yii.webp') }}" class="tech-logo" alt="Yii">


                    <!-- DUPLICATE SET (FOR LOOP) -->
                    <img width="171" height="128" src="{{ asset('images/tech/html.webp') }}" class="tech-logo" alt="HTML">
                    <img width="800" height="600" src="{{ asset('images/tech/css.webp') }}" class="tech-logo" alt="CSS">
                    <img width="800" height="600" src="{{ asset('images/tech/javascript.webp') }}" class="tech-logo" alt="JavaScript">
                    <img width="171" height="128" src="{{ asset('images/tech/react.webp') }}" class="tech-logo" alt="React">
                    <img width="171" height="128" src="{{ asset('images/tech/angular.webp') }}" class="tech-logo" alt="Angular">
                    <img width="171" height="128" src="{{ asset('images/tech/php.webp') }}" class="tech-logo" alt="PHP">
                    <img width="171" height="128" src="{{ asset('images/tech/python.webp') }}" class="tech-logo" alt="Python">
                    <img width="171" height="128" src="{{ asset('images/tech/nodejs.webp') }}" class="tech-logo" alt="Node.js">
                    <img width="128" height="128" src="{{ asset('images/tech/laravel.webp') }}" class="tech-logo" alt="Laravel">
                    <img width="171" height="128" src="{{ asset('images/tech/wordpress.webp') }}" class="tech-logo" alt="WordPress">
                    <img width="171" height="128" src="{{ asset('images/tech/shopify.webp') }}" class="tech-logo" alt="Shopify">
                    <img width="800" height="600" src="{{ asset('images/tech/mysql.webp') }}" class="tech-logo" alt="MySQL">
                    <img width="171" height="128" src="{{ asset('images/tech/codeigniter.webp') }}" class="tech-logo" alt="CodeIgniter">
                    <img width="202" height="249" src="{{ asset('images/tech/yii.webp') }}" class="tech-logo" alt="Yii">

                </div>

            </div>
        </div>

        <!-- Styles -->
        <style>
            .tech-logo {
                height: 44px;
                width: auto;
                opacity: 0.7;
                filter: grayscale(100%);
                transition: all 0.3s ease;
            }

            .tech-logo:hover {
                opacity: 1;
                filter: grayscale(0%);
                transform: scale(1.1);
            }

            @media (min-width: 640px) {
                .tech-logo {
                    height: 64px;
                }
            }

            @keyframes tech-marquee {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            .animate-tech-marquee {
                animation: tech-marquee 28s linear infinite;
            }

            .pause-tech-marquee {
                animation-play-state: paused;
            }
        </style>
    </section>

    <section class="bg-black text-white py-18 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold">
                    How Our Websites Support
                    <span class="text-primary">SEO & Lead Generation</span>
                </h2>
                <p class="mt-6 text-white/70 text-lg leading-relaxed">
                    Our development process is aligned with SEO and marketing goals
                    from the very beginning ensuring visibility, engagement,
                    and consistent lead generation.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

                <!-- Clean URLs -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-links-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Clean URL Structure & Site Architecture
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        We build logical site structures with clean URLs,
                        making it easier for search engines to crawl,
                        index, and understand your content.
                    </p>
                </div>

                <!-- Heading Structure -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-hashtag"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Optimized Headings & Internal Linking
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Proper heading hierarchy and strategic internal links
                        improve content relevance, keyword focus,
                        and overall SEO performance.
                    </p>
                </div>

                <!-- Mobile First -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-smartphone-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Mobile-First Design Approach
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Mobile-first layouts ensure better user experience
                        and improved rankings, as mobile usability is a
                        critical Google ranking factor.
                    </p>
                </div>

                <!-- Performance -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-speed-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Fast-Loading Pages
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        Optimized page speed reduces bounce rates,
                        improves user engagement, and supports
                        higher rankings through Core Web Vitals.
                    </p>
                </div>

                <!-- Conversion Focus -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-cursor-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        Conversion-Focused Layouts
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        We design layouts with clear calls-to-action (CTAs)
                        that guide visitors toward inquiries, signups,
                        and business conversions.
                    </p>
                </div>

                <!-- Lead Growth -->
                <div class="bg-white/5 border border-white/15 rounded-2xl p-8
                        hover:border-primary transition">
                    <div class="text-primary text-3xl mb-4">
                        <i class="ri-line-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">
                        SEO-Driven Lead Growth
                    </h3>
                    <p class="text-white/70 text-sm leading-relaxed">
                        By combining SEO best practices with
                        conversion optimization, your website
                        attracts qualified traffic and turns
                        visitors into customers.
                    </p>
                </div>

            </div>

            <!-- Bottom Statement -->
            <div class="max-w-4xl mx-auto text-center mt-20">
                <p class="text-white/70 text-lg leading-relaxed">
                    This integrated approach ensures your website not only
                    ranks higher on search engines but also converts
                    visitors into real business opportunities.
                </p>
            </div>

        </div>
    </section>

    <section class="w-full bg-black py-18 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4  lg:px-4">

            <!-- SECTION TITLE -->
            <h2 class=" text-3xl sm:text-4xl lg:text-5xl font-semibold text-white mb-6">
                Real Results That Build Trust <span class="text-primary">Testimonials</span>
            </h2>
            <p class="text-sm mb-20 md:text-justify text-white/80 leading-relaxed">Our clients value us for reliability, clarity, and measurable growt
            </p>
            <!-- SLIDER -->
            <div
                x-data="{
                active: 0,
                interval: null,
                cardWidth: 340,
                pause: false,
                              cards: @js($testimonials->map(fn($t) => ['name' => $t->data['name'] ?? '', 'role' => $t->data['company'] ?? '', 'text' => $t->data['message'] ?? '', 'verified' => $t->data['verified'] ?? false])->values()),

                start() {
                    this.interval = setInterval(() => {
                        if (!this.pause) {
                            this.active = (this.active + 1) % this.cards.length
                        }
                    }, 4000)
                }
            }"
                x-init="start()"
                class="relative"
                @mouseenter="pause = true"
                @mouseleave="pause = false">

                <!-- VIEWPORT -->
                <div class="overflow-hidden">
                    <div
                        class="flex gap-6 transition-transform duration-700 ease-out"
                        :style="`transform: translateX(-${active * cardWidth}px)`">

                        <template x-for="(card, index) in cards" :key="index">
                            <div
                                class="min-w-[300px] sm:min-w-[320px] max-w-[320px]
                            bg-gradient-to-b from-[#1a1a1a] to-[#111]
                            rounded-2xl p-6 shadow-xl
                            border border-white/5">

                                <!-- HEADER (NO IMAGE) -->
                                <div class="flex items-center gap-4 mb-4">
                                    <!-- INITIAL BADGE -->
                                    <div
                                        class="w-12 h-12 flex items-center justify-center
                                    rounded-full bg-primary/20 text-primary
                                    font-semibold uppercase">
                                        <span x-text="card.name.charAt(0)"></span>
                                    </div>

                                    <div>
                                        <h4 class="text-white font-semibold text-sm"
                                            x-text="card.name"></h4>
                                        <p class="text-gray-400 text-xs"
                                            x-text="card.role"></p>
                                    </div>
                                </div>

                                <!-- TEXT -->
                                <p class="text-gray-300 text-sm leading-relaxed mb-4 line-clamp-6"
                                    x-text="card.text"></p>

                                <span class="text-primary text-xs font-medium">
                                    Verified Client
                                </span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- DOTS -->
                <div class="flex justify-center gap-3 mt-10">
                    <template x-for="(dot, i) in cards" :key="i">
                        <button
                            @click="active = i"
                            class="w-2.5 h-2.5 rounded-full transition"
                            :class="active === i ? 'bg-primary' : 'bg-gray-600'">
                        </button>
                    </template>
                </div>


            </div>
    </section>
    <section class="bg-black text-white py-18 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Header -->
            <div class="max-w-4xl mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold leading-tight mb-6">
                    How Our Websites Support
                    <span class="text-primary">SEO & Lead Generation</span>
                </h2>
                <p class="text-white/70 text-lg leading-relaxed">
                    Our development process is aligned with SEO and marketing goals
                    from the start ensuring better visibility, stronger engagement,
                    and consistent lead generation.
                </p>
            </div>

            <!-- Feature Rows -->
            <div class="grid lg:grid-cols-2 gap-x-20 gap-y-14">

                <!-- Item 1 -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-links-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Clean URL Structures & Logical Architecture
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            We create clean, readable URLs and a logical site structure
                            that helps search engines crawl, index, and understand
                            your website more effectively.
                        </p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-hashtag"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Optimized Headings & Internal Linking
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            Proper heading hierarchy and strategic internal linking
                            improve keyword relevance, content flow,
                            and overall SEO performance.
                        </p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-smartphone-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Mobile-First Layouts for Better Rankings
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            We design mobile-first experiences to ensure
                            faster load times, better usability,
                            and stronger rankings on mobile search results.
                        </p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-speed-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Fast-Loading Pages That Reduce Bounce Rate
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            Optimized performance improves Core Web Vitals,
                            keeps users engaged,
                            and reduces bounce rates significantly.
                        </p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-cursor-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Conversion-Focused Layouts & CTAs
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            We design layouts with clear calls-to-action
                            that guide users toward inquiries,
                            signups, and business conversions.
                        </p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-line-chart-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            SEO-Driven Traffic That Converts
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            By aligning SEO strategy with conversion optimization,
                            your website attracts qualified traffic
                            and converts visitors into customers.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Bottom Statement -->
            <div class="max-w-4xl mt-20">
                <p class="text-white/70 text-lg leading-relaxed">
                    This integrated approach ensures your website not only
                    ranks higher on search engines but also delivers
                    measurable business growth through consistent leads.
                </p>
            </div>

        </div>
    </section>
    <section class="bg-black text-white py-10 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Section Header -->
            <div class="max-w-4xl mb-20">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold leading-tight mb-6">
                    Why Local <span class="text-primary">Noida Businesses</span> Choose Us
                </h2>
                <p class="text-white/70 text-lg leading-relaxed">
                    Being based in Noida allows us to understand the local business
                    landscape, competition, and customer behavior helping us
                    deliver solutions that work in the real market.
                </p>
            </div>

            <!-- Reasons -->
            <div class="grid lg:grid-cols-3 gap-14">

                <!-- Local Market Understanding -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-map-pin-2-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Local Market & Industry Understanding
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            We deliver sector-specific website solutions tailored to
                            businesses operating in Noida and the Delhi NCR region,
                            aligned with local customer expectations and market demand.
                        </p>
                    </div>
                </div>

                <!-- Faster Communication -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-chat-3-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Faster Communication & Coordination
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            Local presence enables quicker discussions,
                            smoother project coordination,
                            and faster turnaround without time-zone delays.
                        </p>
                    </div>
                </div>

                <!-- Local SEO -->
                <div class="flex gap-5 items-start">
                    <div class="text-primary text-3xl mt-1">
                        <i class="ri-google-line"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2">
                            Strong Local SEO & Google Business Focus
                        </h3>
                        <p class="text-white/70 leading-relaxed">
                            We understand local SEO trends, location-based keywords,
                            and Google My Business optimization to help Noida businesses
                            improve visibility and attract nearby customers.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Bottom Line -->
            <div class="max-w-4xl mt-20">
                <p class="text-white/70 text-lg leading-relaxed">
                    This local-first approach allows us to build websites and digital
                    strategies that connect better with regional audiences and
                    deliver faster, more measurable results.
                </p>
            </div>

        </div>
    </section>
    <section class="bg-black text-white py-10">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Heading -->
            <div class=" mb-16">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-5">
                    Serving <span class="text-primary">Noida & Nearby Areas</span>
                </h2>
                <p class="text-white/70 text-lg leading-relaxed">
                    We proudly provide professional website development services in Noida, covering major business and IT
                    hubs such as Sector 2, Sector 3, Sector 15, Sector 18, Sector 62, Sector 63, and Greater Noida, along
                    with the wider Delhi NCR region.
                    Our strong local market understanding helps businesses build high-performing, SEO-ready websites
                    that improve regional search visibility, attract nearby customers, and compete effectively in local
                    Google search results.
                </p>
            </div>


        </div>
    </section>
    <section class="bg-black mb-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <!-- CARD -->
            <div
                class="bg-white/5 border border-white/15 rounded-3xl
                   p-6 sm:p-8 md:p-12 lg:p-16">

                <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

                    <!-- LEFT CONTENT -->
                    <div>

                        <h2
                            class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl
                               font-bold leading-tight mb-5 text-white">
                            Let’s Build a Website That
                            <span class="text-primary">Grows Your Business</span>
                        </h2>

                        <p
                            class="text-white/70 text-sm sm:text-base lg:text-lg
                               leading-relaxed mb-8 max-w-xl">
                            If you’re looking for a reliable website development company
                            in Noida that understands performance, SEO, and user
                            behavior, we’re here to help you build a website that
                            delivers real business results.
                        </p>

                        <ul class="space-y-3 sm:space-y-4 text-white/70 text-sm sm:text-base">
                            <li class="flex items-start gap-3">
                                <i class="ri-check-line text-primary text-lg mt-0.5"></i>
                                Performance-first development approach
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ri-check-line text-primary text-lg mt-0.5"></i>
                                SEO-ready structure from day one
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ri-check-line text-primary text-lg mt-0.5"></i>
                                Conversion-focused user experience
                            </li>
                        </ul>

                    </div>

                    <!-- RIGHT FORM -->
                    <div
                        class="bg-black/40 border border-white/15
                           rounded-2xl p-6 sm:p-8
                           max-w-full sm:max-w-md
                           mx-auto lg:ml-auto">

                        <h3 class="text-lg sm:text-xl font-semibold text-white mb-6">
                            Get a <span class="text-primary">Free Quote</span>
                        </h3>

                        @if($successBottom)
                        <div class="bg-green-500/10 border border-green-500/30 rounded-lg p-4 mb-4">
                            <p class="text-green-400 text-sm text-center font-medium flex items-center justify-center gap-2">
                                <i class="ri-checkbox-circle-line text-lg"></i>
                                Thanks! We will contact you shortly.
                            </p>
                        </div>
                        @endif

                        <form wire:submit.prevent="submitBottom" class="space-y-4">

                            <input type="text" placeholder="Your Name"
                                wire:model.defer="bottomName"
                                class="w-full bg-transparent border border-white/20
                                   rounded-md px-4 py-2.5 text-sm text-white
                                   placeholder-white/50 focus:outline-none
                                   focus:border-primary">
                            @error('bottomName') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror


                            <input type="email" placeholder="Email Address (optional)"
                                wire:model.defer="bottomEmail"
                                class="w-full bg-transparent border border-white/20
                                   rounded-md px-4 py-2.5 text-sm text-white
                                   placeholder-white/50 focus:outline-none
                                   focus:border-primary">
                            @error('bottomEmail') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                            <input type="tel" placeholder="Phone Number (required)"
                                required aria-required="true"
                                wire:model.defer="bottomPhone"
                                class="w-full bg-transparent border border-white/20
                                   rounded-md px-4 py-2.5 text-sm text-white
                                   placeholder-white/50 focus:outline-none
                                   focus:border-primary">
                            @error('bottomPhone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                            <select wire:model.defer="bottomService"
                                class="w-full bg-transparent border border-white/20
                                   rounded-md px-4 py-2.5 text-sm text-white
                                   focus:outline-none focus:border-primary">
                                <option value="">Select Service</option>
                                <option value="Website Development">Website Development</option>
                                <option value="E-commerce Development">E-commerce Development</option>
                                <option value="Custom Web Application">Custom Web Application</option>
                            </select>

                            <!-- Turnstile Captcha -->
                            <div wire:ignore
                                class="cf-turnstile"
                                data-sitekey="{{ config('services.turnstile.site_key') }}"
                                data-callback="onTurnstileSuccessBottom">
                            </div>
                            @error('turnstileTokenBottom') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                            <button type="submit"
                                wire:loading.attr="disabled"
                                class="w-full bg-primary text-black
                                   font-semibold py-2.5 rounded-md
                                   hover:opacity-90 transition
                                   flex items-center justify-center gap-2">
                                <i class="ri-send-plane-line"></i>
                                <span wire:loading.remove>Get a Free Quote</span>
                                <span wire:loading>Sending...</span>
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="bg-black text-white py-18">
        <div class="max-w-5xl mx-auto px-6">

            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold">
                    Frequently Asked <span class="text-primary">Questions</span>
                </h2>
                <p class="mt-5 text-white/70 text-lg">
                    Clear answers to common questions about our website development services.
                </p>
            </div>

            <!-- FAQ Wrapper -->
            <div x-data="{ open: null }" class="space-y-4">

                <!-- FAQ Item -->
                <div class="border border-white/15 rounded-xl overflow-hidden">
                    <button @click="open === 1 ? open = null : open = 1"
                        class="w-full flex justify-between items-center
                               px-6 py-5 text-left">
                        <span class="font-medium text-lg">
                            How long does it take to develop a website?
                        </span>
                        <i :class="open === 1 ? 'ri-subtract-line' : 'ri-add-line'"
                            class="text-primary text-xl"></i>
                    </button>

                    <div x-show="open === 1" x-collapse
                        class="px-6 pb-5 text-white/70 leading-relaxed">
                        The timeline depends on project scope. A standard business
                        website usually takes 4–6 weeks, while complex web
                        applications may require additional time.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="border border-white/15 rounded-xl overflow-hidden">
                    <button @click="open === 2 ? open = null : open = 2"
                        class="w-full flex justify-between items-center
                               px-6 py-5 text-left">
                        <span class="font-medium text-lg">
                            Do you build SEO-friendly websites?
                        </span>
                        <i :class="open === 2 ? 'ri-subtract-line' : 'ri-add-line'"
                            class="text-primary text-xl"></i>
                    </button>

                    <div x-show="open === 2" x-collapse
                        class="px-6 pb-5 text-white/70 leading-relaxed">
                        Yes. Every website we develop follows on-page SEO best
                        practices, fast loading standards, mobile-first design,
                        and clean code structure.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="border border-white/15 rounded-xl overflow-hidden">
                    <button @click="open === 3 ? open = null : open = 3"
                        class="w-full flex justify-between items-center
                               px-6 py-5 text-left">
                        <span class="font-medium text-lg">
                            Do you provide support after website launch?
                        </span>
                        <i :class="open === 3 ? 'ri-subtract-line' : 'ri-add-line'"
                            class="text-primary text-xl"></i>
                    </button>

                    <div x-show="open === 3" x-collapse
                        class="px-6 pb-5 text-white/70 leading-relaxed">
                        Absolutely. We offer website maintenance, updates,
                        security monitoring, performance optimization,
                        and ongoing technical support after launch.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="border border-white/15 rounded-xl overflow-hidden">
                    <button @click="open === 4 ? open = null : open = 4"
                        class="w-full flex justify-between items-center
                               px-6 py-5 text-left">
                        <span class="font-medium text-lg">
                            Can you redesign an existing website?
                        </span>
                        <i :class="open === 4 ? 'ri-subtract-line' : 'ri-add-line'"
                            class="text-primary text-xl"></i>
                    </button>

                    <div x-show="open === 4" x-collapse
                        class="px-6 pb-5 text-white/70 leading-relaxed">
                        Yes. We revamp existing websites to improve design,
                        speed, SEO performance, usability, and overall
                        user experience.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="border border-white/15 rounded-xl overflow-hidden">
                    <button @click="open === 5 ? open = null : open = 5"
                        class="w-full flex justify-between items-center
                               px-6 py-5 text-left">
                        <span class="font-medium text-lg">
                            Do you work with businesses outside Noida?
                        </span>
                        <i :class="open === 5 ? 'ri-subtract-line' : 'ri-add-line'"
                            class="text-primary text-xl"></i>
                    </button>

                    <div x-show="open === 5" x-collapse
                        class="px-6 pb-5 text-white/70 leading-relaxed">
                        Yes. While we are based in Noida, we work with
                        clients across India and globally.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="border border-white/15 rounded-xl overflow-hidden">
                    <button @click="open === 6 ? open = null : open = 6"
                        class="w-full flex justify-between items-center
                               px-6 py-5 text-left">
                        <span class="font-medium text-lg">
                            What technologies do you use for website development?
                        </span>
                        <i :class="open === 6 ? 'ri-subtract-line' : 'ri-add-line'"
                            class="text-primary text-xl"></i>
                    </button>

                    <div x-show="open === 6" x-collapse
                        class="px-6 pb-5 text-white/70 leading-relaxed">
                        We work with HTML, CSS, JavaScript, PHP, Python,
                        Node.js, WordPress, WooCommerce, React, Angular,
                        MySQL, and MongoDB.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="border border-white/15 rounded-xl overflow-hidden">
                    <button @click="open === 7 ? open = null : open = 7"
                        class="w-full flex justify-between items-center
                               px-6 py-5 text-left">
                        <span class="font-medium text-lg">
                            How much does a custom website cost?
                        </span>
                        <i :class="open === 7 ? 'ri-subtract-line' : 'ri-add-line'"
                            class="text-primary text-xl"></i>
                    </button>

                    <div x-show="open === 7" x-collapse
                        class="px-6 pb-5 text-white/70 leading-relaxed">
                        Costs vary based on features, complexity, and
                        project requirements. We provide transparent
                        quotes after understanding your business needs.
                    </div>
                </div>

            </div>

        </div>
    </section>
    <script>
        /**
         * Top form success
         */
        function onTurnstileSuccessTop(token) {
            Livewire.dispatch('turnstile-top-solved', {
                token
            });
        }

        /**
         * Bottom form success
         */
        function onTurnstileSuccessBottom(token) {
            Livewire.dispatch('turnstile-bottom-solved', {
                token
            });
        }
    </script>




</div>
