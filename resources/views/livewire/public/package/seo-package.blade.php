@section('meta')
    <title>SEO Packages | Affordable SEO Services for Better Rankings</title>
    <meta name="description" content="Boost your website rankings with Technonika affordable SEO packages. We offer comprehensive SEO services including keyword research, on-page optimization, and link building.">
    <meta name="keywords" content="SEO packages, affordable SEO services, search engine optimization, SEO pricing, SEO plans, website ranking">
@endsection

<div>
<section class="relative bg-black py-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 text-center relative z-10">

        <!-- Accent Glow -->
        <div class="absolute -top-24 left-1/2 -translate-x-1/2
                    w-[520px] h-[520px] bg-primary/10
                    blur-3xl rounded-full"></div>

        <!-- Small Label -->
        <span
            class="inline-flex items-center gap-2
                   px-4 py-1.5 rounded-full
                   border border-primary/30
                   text-primary uppercase tracking-widest text-xs sm:text-sm mb-6">
            SEO Services
        </span>

        <!-- Main Heading -->
        <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-[56px]
                   font-light text-white leading-tight max-w-4xl mx-auto">
            SEO Packages That Focus on
            <span class="font-semibold text-primary">
                Real, Sustainable Growth
            </span>
        </h1>

        <!-- Description -->
        <p class="mt-8 max-w-3xl mx-auto
                  text-white/80 text-base sm:text-lg leading-relaxed">
            Our SEO packages are designed for businesses that want
            steady visibility, qualified traffic, and long-term results.
            No shortcuts. No confusing jargon. Just clear strategies
            that help your business grow over time.
        </p>

        <!-- CTA Buttons -->
        <div class="mt-12 flex flex-wrap justify-center gap-4">

            <a href="#seo-packages"
               class="inline-flex items-center gap-2
                      px-9 py-4 rounded-full
                      bg-primary text-black font-semibold
                      hover:opacity-90 transition">
                View SEO Packages
                <i class="ri-arrow-right-line"></i>
            </a>

            <button @click="$dispatch('open-modal', { to: 'contact' })"
               class="inline-flex items-center gap-2
                      px-9 py-4 rounded-full
                      border border-white/20
                      text-white font-medium
                      hover:bg-white hover:text-black transition">
                Free SEO Consultation
            </button>

        </div>

        <!-- Trust Note -->
        <p class="mt-10 text-sm text-white/60">
            Trusted by local businesses, startups, and growing brands
        </p>

    </div>
</section>
<section id="seo-packages" class="relative bg-black py-6 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">

        <!-- Soft Glow -->
        <div class="absolute -top-32 right-0 w-96 h-96
                    bg-primary/10 blur-3xl rounded-full"></div>

        <!-- HEADER -->
        <div class="text-center max-w-3xl mx-auto mb-24">
            <span class="inline-block text-primary uppercase tracking-widest text-sm mb-4">
                SEO Pricing
            </span>

            <h2 class="text-3xl sm:text-4xl lg:text-5xl
                       text-white font-light leading-tight">
                SEO Packages Built for
                <span class="text-primary font-semibold">Real Growth</span>
            </h2>

            <p class="mt-6 text-white/80 text-base sm:text-lg leading-relaxed">
                Transparent and practical SEO plans designed for different
                business stages — without confusion or hidden costs.
            </p>
        </div>

        <!-- PACKAGES -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            <!-- STARTER -->
            <div class="bg-white/5 border border-white/10
                        rounded-3xl p-8 flex flex-col">

                <h3 class="text-xl text-white font-semibold">
                    Starter SEO
                </h3>
                <p class="text-white/60 mt-1">
                    For small & local businesses
                </p>

                <p class="mt-6 text-4xl font-bold text-primary">
                    ₹9,999
                </p>
                <p class="text-white/50 text-sm">
                    per month
                </p>

                <ul class="mt-8 space-y-3 text-white/80 text-sm flex-1">

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Website & SEO audit
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Keyword research (local focus)
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        On-page SEO optimization
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Meta tags & URL optimization
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Google Business Profile setup
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Local citation setup
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Monthly performance report
                    </li>
                </ul>

                <button
                    @click="
                        Livewire.dispatch('setPackage', 'SEO Starter Package');
                        window.dispatchEvent(new CustomEvent('open-package-modal'));
                    "
                    class="mt-8 inline-block w-full text-center
                           py-3 rounded-full
                           border border-primary text-primary
                           hover:bg-primary hover:text-black transition">
                    Get Started
                </button>
            </div>

            <!-- GROWTH (POPULAR) -->
            <div class="relative bg-primary/5 border-2 border-primary
                        rounded-3xl p-8 flex flex-col scale-[1.03]">

                <span class="absolute -top-4 left-1/2 -translate-x-1/2
                             bg-primary text-black px-4 py-1
                             rounded-full text-sm font-semibold flex items-center gap-2">
                    <i class="ri-star-fill"></i> Most Popular
                </span>

                <h3 class="text-xl text-white font-semibold">
                    Growth SEO
                </h3>
                <p class="text-white/60 mt-1">
                    For growing businesses
                </p>

                <p class="mt-6 text-4xl font-bold text-primary">
                    ₹19,999
                </p>
                <p class="text-white/50 text-sm">
                    per month
                </p>

                <ul class="mt-8 space-y-3 text-white/80 text-sm flex-1">

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Everything in Starter SEO
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Advanced keyword research
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Technical SEO optimization
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Content optimization (blogs & pages)
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        High-quality backlink building
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Competitor SEO analysis
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Monthly strategy call & reporting
                    </li>
                </ul>

                <button
                    @click="
                        Livewire.dispatch('setPackage', 'SEO Growth Package');
                        window.dispatchEvent(new CustomEvent('open-package-modal'));
                    "
                    class="mt-8 inline-block w-full text-center
                           py-3 rounded-full
                           bg-primary text-black font-semibold
                           hover:opacity-90 transition">
                    Choose Plan
                </button>
            </div>

            <!-- ADVANCED -->
            <div class="bg-white/5 border border-white/10
                        rounded-3xl p-8 flex flex-col">

                <h3 class="text-xl text-white font-semibold">
                    Advanced SEO
                </h3>
                <p class="text-white/60 mt-1">
                    For competitive markets
                </p>

                <p class="mt-6 text-4xl font-bold text-primary">
                    Custom
                </p>
                <p class="text-white/50 text-sm">
                    tailored pricing
                </p>

                <ul class="mt-8 space-y-3 text-white/80 text-sm flex-1">

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Complete SEO growth strategy
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Authority link building
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Ongoing content creation
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Conversion rate optimization
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Dedicated SEO manager
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="ri-check-line text-primary text-lg"></i>
                        Priority support & monitoring
                    </li>
                </ul>

                <button
                    @click="
                        Livewire.dispatch('setPackage', 'SEO Advanced Package');
                        window.dispatchEvent(new CustomEvent('open-package-modal'));
                    "
                    class="mt-8 inline-block w-full text-center
                           py-3 rounded-full
                           border border-primary text-primary
                           hover:bg-primary hover:text-black transition">
                    Talk to Us
                </button>
            </div>

        </div>
    </div>
</section>

<section class="relative bg-black py-28 overflow-hidden border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6 relative z-10">

        <!-- Subtle Glow -->
        <div class="absolute -top-32 left-0 w-[420px] h-[420px]
                    bg-primary/10 blur-3xl rounded-full"></div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT CONTENT -->
            <div>
                <span class="inline-block mb-4
                             text-primary uppercase tracking-widest text-sm">
                    Why SEO Matters
                </span>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl
                           font-light leading-tight text-white">
                    Why SEO Is Important for
                    <span class="font-semibold text-primary">
                        Your Business
                    </span>
                </h2>

                <p class="mt-8 text-white/80 text-base sm:text-lg leading-relaxed">
                    SEO helps your business appear exactly when people are
                    searching for your services. Unlike paid ads,
                    SEO builds long-term visibility, credibility,
                    and consistent traffic that does not stop overnight.
                </p>

                <p class="mt-5 text-white/80 text-base sm:text-lg leading-relaxed">
                    With the right SEO strategy, your website becomes a
                    <span class="text-white font-medium">
                        24/7 digital asset
                    </span>
                    that attracts qualified leads naturally and supports
                    steady business growth.
                </p>

                <!-- CTA -->
                <a href="#seo-packages"
                   class="inline-flex items-center gap-2 mt-10
                          px-8 py-3.5 rounded-full
                          bg-primary text-black font-semibold
                          hover:opacity-90 transition">
                    Explore SEO Packages
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>

            <!-- RIGHT BENEFITS -->
            <div class="relative bg-white/5 border border-white/10
                        rounded-3xl p-8 sm:p-10 backdrop-blur-md">

                <h3 class="text-xl font-medium text-white mb-6">
                    Key Benefits of SEO
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <!-- ITEM -->
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full
                                    bg-primary/20 text-primary
                                    flex items-center justify-center">
                            <i class="ri-line-chart-line"></i>
                        </div>
                        <p class="text-white/80">
                            Higher Google visibility
                        </p>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full
                                    bg-primary/20 text-primary
                                    flex items-center justify-center">
                            <i class="ri-user-search-line"></i>
                        </div>
                        <p class="text-white/80">
                            Better quality leads
                        </p>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full
                                    bg-primary/20 text-primary
                                    flex items-center justify-center">
                            <i class="ri-time-line"></i>
                        </div>
                        <p class="text-white/80">
                            Long-term traffic growth
                        </p>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full
                                    bg-primary/20 text-primary
                                    flex items-center justify-center">
                            <i class="ri-map-pin-line"></i>
                        </div>
                        <p class="text-white/80">
                            Strong local presence
                        </p>
                    </div>

                    <div class="flex items-start gap-4 sm:col-span-2">
                        <div class="w-10 h-10 rounded-full
                                    bg-primary/20 text-primary
                                    flex items-center justify-center">
                            <i class="ri-shield-check-line"></i>
                        </div>
                        <p class="text-white/80">
                            Improved trust and brand credibility
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<section class="px-[2%] md:px-[8%]">
          <section class="py-10 bg-black overflow-hidden">
            <div class="max-w-7xl mx-auto px-6">

                <!-- Heading -->
                <div class="mb-14">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl
                       font-semibold tracking-wide leading-tight text-white">
                        Our
                        <span class="font-bold text-primary">Clientele</span>
                    </h2>

                    <p class="mt-6 max-w-3xl text-white/80 sm:text-lg leading-relaxed">
                        We proudly collaborate with startups, growing brands, and established
                        businesses across industries. Our long-term partnerships are built
                        on trust, consistency, and real results.
                    </p>
                </div>

                <!-- SLIDER WRAPPER -->
                <div class="space-y-10">

                    <!-- ROW 1 (LEFT) -->
                    <div class="relative overflow-hidden">
                        <div
                            x-data="{ pause: false }"
                            class="flex w-max gap-16 animate-marquee-left"
                            :class="{ 'pause-marquee': pause }"
                            @mouseenter="pause = true"
                            @mouseleave="pause = false">

                            <!-- Logos -->
                            <template x-for="i in 2">
                                <div class="flex gap-16">
                                    <img width="300" height="150" src="/clients/6.webp" class="client-logo" alt="AppleExperts logo">
                                    <img width="300" height="150" src="/clients/7.webp" class="client-logo" alt="Aidinfos Private Limited logo">
                                    <img width="300" height="150" src="/clients/8.webp" class="client-logo" alt="Apple Device Repair logo">
                                    <img width="300" height="150" src="/clients/9.webp" class="client-logo" alt="Archeo logo">
                                    <img width="300" height="150" src="/clients/10.webp" class="client-logo" alt="AR Finance Room logo">
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- ROW 2 (RIGHT) -->
                    <div class="relative overflow-hidden">
                        <div
                            x-data="{ pause: false }"
                            class="flex w-max gap-16 animate-marquee-right"
                            :class="{ 'pause-marquee': pause }"
                            @mouseenter="pause = true"
                            @mouseleave="pause = false">

                            <template x-for="i in 2">
                                <div class="flex gap-16">
                                    <img width="300" height="150" src="/clients/11.webp" class="client-logo" alt="Asian Salon logo">
                                    <img width="300" height="150" src="/clients/12.webp" class="client-logo" alt="Basketierz logo">
                                    <img width="300" height="150" src="/clients/13.webp" class="client-logo" alt="BrandbaaZaaaXtion logo">
                                    <img width="300" height="150" src="/clients/14.webp" class="client-logo" alt="Brij Honey Laboratory logo">
                                    <img width="300" height="150" src="/clients/6.webp" class="client-logo" alt="AppleExperts logo">
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- ROW 3 (LEFT) -->
                    <div class="relative overflow-hidden">
                        <div
                            x-data="{ pause: false }"
                            class="flex w-max gap-16 animate-marquee-left"
                            :class="{ 'pause-marquee': pause }"
                            @mouseenter="pause = true"
                            @mouseleave="pause = false">

                            <template x-for="i in 2">
                                <div class="flex gap-16">
                                    <img width="300" height="150" src="/clients/7.webp" class="client-logo" alt="Aidinfos Private Limited logo">
                                    <img width="300" height="150" src="/clients/8.webp" class="client-logo" alt="Apple Device Repair logo">
                                    <img width="300" height="150" src="/clients/9.webp" class="client-logo" alt="Archeo logo">
                                    <img width="300" height="150" src="/clients/10.webp" class="client-logo" alt="AR Finance Room logo">
                                    <img width="300" height="150" src="/clients/11.webp" class="client-logo" alt="Asian Salon logo">
                                </div>
                            </template>
                        </div>
                    </div>

                </div>
            </div>

            <!-- STYLES -->
            <style>
                .client-logo {
                    height: 56px;
                    width: auto;
                    opacity: 0.75;
                    filter: grayscale(100%);
                    transition: all 0.3s ease;
                }

                .client-logo:hover {
                    opacity: 1;
                    filter: grayscale(0%);
                }

                @media (min-width: 640px) {
                    .client-logo {
                        height: 90px;
                    }
                }

                @keyframes marquee-left {
                    0% {
                        transform: translateX(0);
                    }

                    100% {
                        transform: translateX(-50%);
                    }
                }

                @keyframes marquee-right {
                    0% {
                        transform: translateX(-50%);
                    }

                    100% {
                        transform: translateX(0);
                    }
                }

                .animate-marquee-left {
                    animation: marquee-left 28s linear infinite;
                }

                .animate-marquee-right {
                    animation: marquee-right 32s linear infinite;
                }

                .pause-marquee {
                    animation-play-state: paused;
                }
            </style>
        </section>
</section>

<section class="relative bg-black py-28 border-t border-white/10 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">

        <!-- Soft Accent Glow -->
        <div class="absolute -top-24 -left-24 w-96 h-96
                    bg-primary/10 blur-3xl rounded-full"></div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT CONTENT -->
            <div>
                <span class="inline-block mb-4
                             text-primary uppercase tracking-widest text-sm">
                    SEO Benefits
                </span>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl
                           font-light leading-tight text-white">
                    Why SEO Is Important for
                    <span class="font-semibold text-primary">
                        Your Business
                    </span>
                </h2>

                <p class="mt-8 text-white/80 text-base sm:text-lg leading-relaxed">
                    SEO helps your business appear exactly when people are
                    actively searching for your services.
                    Unlike ads, SEO builds long-term visibility,
                    trust, and consistent traffic that compounds over time.
                </p>

                <p class="mt-5 text-white/80 text-base sm:text-lg leading-relaxed">
                    With the right SEO strategy, your website becomes a
                    <span class="text-white font-medium">
                        24/7 digital asset
                    </span>
                    that attracts qualified leads naturally and
                    supports steady business growth.
                </p>
            </div>

            <!-- RIGHT CARD -->
            <div class="relative bg-white/5 border border-white/10
                        rounded-3xl p-8 sm:p-10 backdrop-blur-md">

                <h3 class="text-xl font-medium text-white mb-6">
                    What SEO Helps You Achieve
                </h3>

                <ul class="space-y-5">

                    <li class="flex items-start gap-4">
                        <span class="text-primary text-lg mt-1">✓</span>
                        <span class="text-white/80">
                            Higher visibility on Google and search engines
                        </span>
                    </li>

                    <li class="flex items-start gap-4">
                        <span class="text-primary text-lg mt-1">✓</span>
                        <span class="text-white/80">
                            Better quality leads with stronger intent
                        </span>
                    </li>

                    <li class="flex items-start gap-4">
                        <span class="text-primary text-lg mt-1">✓</span>
                        <span class="text-white/80">
                            Long-term traffic growth without ad dependency
                        </span>
                    </li>

                    <li class="flex items-start gap-4">
                        <span class="text-primary text-lg mt-1">✓</span>
                        <span class="text-white/80">
                            Stronger local presence in your target area
                        </span>
                    </li>

                    <li class="flex items-start gap-4">
                        <span class="text-primary text-lg mt-1">✓</span>
                        <span class="text-white/80">
                            Increased trust and brand credibility
                        </span>
                    </li>

                </ul>
            </div>

        </div>
    </div>
</section>

<section class="bg-black py-28 border-t border-white/10">
    <div class="max-w-5xl mx-auto px-6">

        <!-- HEADER -->
        <div class="text-center mb-20">
            <span class="inline-block text-primary uppercase tracking-widest text-sm mb-4">
                SEO FAQs
            </span>

            <h2 class="text-3xl sm:text-4xl lg:text-5xl
                       font-light text-white leading-tight">
                Frequently Asked
                <span class="font-semibold text-primary">
                    SEO Questions
                </span>
            </h2>

            <p class="mt-6 max-w-2xl mx-auto
                      text-white/80 text-base sm:text-lg">
                Clear answers to common questions about SEO,
                timelines, results, and how we work.
            </p>
        </div>

        <!-- FAQ LIST -->
        <div x-data="{ active: null }" class="space-y-4">

            <!-- ITEM -->
            <div class="border border-white/10 rounded-2xl bg-white/5 overflow-hidden">
                <button
                    @click="active === 1 ? active = null : active = 1"
                    class="w-full flex items-center justify-between
                           px-6 py-5 text-left">

                    <span class="text-white font-medium">
                        How long does SEO take to show results?
                    </span>

                    <i class="ri-add-line text-primary text-xl transition-transform"
                       :class="active === 1 && 'rotate-45'"></i>
                </button>

                <div x-show="active === 1" x-collapse
                     class="px-6 pb-6 text-white/80 leading-relaxed">
                    SEO is a long-term strategy. Most businesses start
                    seeing noticeable improvements within
                    <strong class="text-white">3 to 6 months</strong>,
                    depending on competition, website condition,
                    and consistency of work.
                </div>
            </div>

            <!-- ITEM -->
            <div class="border border-white/10 rounded-2xl bg-white/5 overflow-hidden">
                <button
                    @click="active === 2 ? active = null : active = 2"
                    class="w-full flex items-center justify-between
                           px-6 py-5 text-left">

                    <span class="text-white font-medium">
                        Is SEO better than paid ads?
                    </span>

                    <i class="ri-add-line text-primary text-xl transition-transform"
                       :class="active === 2 && 'rotate-45'"></i>
                </button>

                <div x-show="active === 2" x-collapse
                     class="px-6 pb-6 text-white/80 leading-relaxed">
                    SEO and ads serve different purposes.
                    SEO builds long-term visibility and trust,
                    while ads deliver quicker but temporary results.
                    For sustainable growth, SEO is essential.
                </div>
            </div>

            <!-- ITEM -->
            <div class="border border-white/10 rounded-2xl bg-white/5 overflow-hidden">
                <button
                    @click="active === 3 ? active = null : active = 3"
                    class="w-full flex items-center justify-between
                           px-6 py-5 text-left">

                    <span class="text-white font-medium">
                        Do you guarantee first-page rankings?
                    </span>

                    <i class="ri-add-line text-primary text-xl transition-transform"
                       :class="active === 3 && 'rotate-45'"></i>
                </button>

                <div x-show="active === 3" x-collapse
                     class="px-6 pb-6 text-white/80 leading-relaxed">
                    No ethical SEO company can guarantee rankings.
                    What we guarantee is
                    <strong class="text-white">
                        honest strategy, best practices, and steady improvement
                    </strong>
                    that aligns with Google’s guidelines.
                </div>
            </div>

            <!-- ITEM -->
            <div class="border border-white/10 rounded-2xl bg-white/5 overflow-hidden">
                <button
                    @click="active === 4 ? active = null : active = 4"
                    class="w-full flex items-center justify-between
                           px-6 py-5 text-left">

                    <span class="text-white font-medium">
                        Is SEO useful for local businesses?
                    </span>

                    <i class="ri-add-line text-primary text-xl transition-transform"
                       :class="active === 4 && 'rotate-45'"></i>
                </button>

                <div x-show="active === 4" x-collapse
                     class="px-6 pb-6 text-white/80 leading-relaxed">
                    Yes. Local SEO helps your business appear in
                    Google searches and Maps when nearby customers
                    are actively looking for your services.
                    It’s one of the most cost-effective strategies for local growth.
                </div>
            </div>

            <!-- ITEM -->
            <div class="border border-white/10 rounded-2xl bg-white/5 overflow-hidden">
                <button
                    @click="active === 5 ? active = null : active = 5"
                    class="w-full flex items-center justify-between
                           px-6 py-5 text-left">

                    <span class="text-white font-medium">
                        What does your SEO package include?
                    </span>

                    <i class="ri-add-line text-primary text-xl transition-transform"
                       :class="active === 5 && 'rotate-45'"></i>
                </button>

                <div x-show="active === 5" x-collapse
                     class="px-6 pb-6 text-white/80 leading-relaxed">
                    Our SEO packages typically include website audits,
                    keyword research, on-page optimization,
                    technical improvements, content guidance,
                    link building, and clear monthly reporting.
                </div>
            </div>

            <!-- ITEM -->
            <div class="border border-white/10 rounded-2xl bg-white/5 overflow-hidden">
                <button
                    @click="active === 6 ? active = null : active = 6"
                    class="w-full flex items-center justify-between
                           px-6 py-5 text-left">

                    <span class="text-white font-medium">
                        Will I receive SEO reports?
                    </span>

                    <i class="ri-add-line text-primary text-xl transition-transform"
                       :class="active === 6 && 'rotate-45'"></i>
                </button>

                <div x-show="active === 6" x-collapse
                     class="px-6 pb-6 text-white/80 leading-relaxed">
                    Yes. We share simple, easy-to-understand reports
                    that show traffic growth, keyword movement,
                    and what actions were taken — without confusing jargon.
                </div>
            </div>

        </div>
    </div>
</section>
<livewire:model.package-modal />
</div>