@section('meta')
    <title>Professional Graphic Designing Services | Creative Design Solutions</title>
    <meta name="description" content="Technonika offers professional graphic designing services including logo design, branding, marketing materials, and creative design solutions for your business.">
    <meta name="keywords" content="graphic designing services, logo design, branding services, creative design, graphic design company, marketing materials design">
@endsection

<div>
    <section class="relative bg-black overflow-hidden">

    <!-- Ambient glow -->
    <div class="absolute -top-40 -left-40 w-[520px] h-[520px]
                bg-primary/15 rounded-full blur-[140px]"></div>

    <div class="absolute bottom-0 right-0 w-[420px] h-[420px]
                bg-primary/10 rounded-full blur-[140px]"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-24 md:py-32">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

            <!-- LEFT CONTENT -->
            <div class="max-w-xl">

                <!-- label -->
                <div class="inline-flex items-center gap-2 mb-6
                            px-4 py-1.5 rounded-full
                            bg-white/5 border border-white/10">
                    <i class="ri-palette-line text-primary text-sm"></i>
                    <span class="text-primary uppercase tracking-widest text-xs">
                        Graphic Design Company in Noida
                    </span>
                </div>

                <!-- headline -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl
                           font-light leading-tight text-white">
                    Design That Feels
                    <span class="block font-semibold text-primary mt-3">
                        Clear, Calm & Trustworthy
                    </span>
                </h1>

                <!-- sub text -->
                <p class="mt-6 text-lg text-white/70 leading-relaxed">
                    Focused on visual clarity and brand perception —
                    not decoration, not noise.
                </p>

                <!-- divider -->
                <div class="mt-8 h-px w-20 bg-primary/60"></div>

                <!-- description -->
                <div class="mt-8 space-y-5 text-white/80
                            text-base sm:text-lg leading-relaxed">

                    <p>
                        Design is often the first experience people have with your brand.
                        Before they read your words, they form trust through visuals.
                    </p>

                    <p>
                        At <span class="text-white font-medium">Techonika</span>,
                        we create visual systems that feel balanced,
                        familiar, and easy to understand.
                    </p>

                    <p>
                        We design with intention —
                        so your brand is remembered for the right reasons.
                    </p>
                </div>

                <!-- CTA -->
                <div class="mt-12 flex flex-wrap gap-4">
                    <button @click="$dispatch('open-modal', { to: 'contact' })"
                       class="inline-flex items-center gap-2
                              bg-primary text-black
                              px-8 py-3.5 rounded-full
                              font-semibold hover:brightness-110 transition">
                        Start Your Design Project
                        <i class="ri-arrow-right-line"></i>
                    </button>

                    <a href="{{route('portfolio')}}"
                       class="inline-flex items-center gap-2
                              px-8 py-3.5 rounded-full
                              border border-white/20
                              text-white/80
                              hover:border-primary hover:text-primary transition">
                        View Our Work
                        <i class="ri-eye-line"></i>
                    </a>
                </div>

            </div>

            <!-- RIGHT IMAGE -->
            <div class="relative flex justify-center lg:justify-end">

                <!-- subtle frame glow -->
                <div class="absolute inset-0 flex justify-center lg:justify-end">
                    <div class="w-[260px] sm:w-[320px] lg:w-[360px]
                                h-full bg-primary/10 blur-3xl rounded-full"></div>
                </div>

                <!-- glass card -->
                <div class="relative bg-white/5 backdrop-blur-md
                            border border-white/15
                            rounded-3xl p-5 shadow-xl">

                    <img width="740" height="740"
                        src="{{ asset('images/ui-ux-designer-with-tablet_272430-631.webp') }}"
                        alt="Graphic Design Illustration"
                        class="w-[260px] sm:w-[320px] lg:w-[360px]
                               object-cover rounded-2xl" />
                </div>

            </div>

        </div>

    </div>
</section>
    <section class="relative bg-black py-12 overflow-hidden">

    <!-- soft ambient glow -->
    <div class="absolute -top-24 right-0 w-[420px] h-[420px]
                bg-primary/10 rounded-full blur-[140px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT CONTENT -->
            <div>

                <!-- section label -->
                <span class="inline-flex items-center gap-2
                             px-4 py-1.5 rounded-full
                             bg-white/5 border border-white/10
                             text-primary uppercase tracking-widest text-xs">
                    Visual Psychology
                </span>

                <!-- heading -->
                <h2 class="mt-6 text-3xl sm:text-4xl lg:text-5xl
                           font-light leading-tight text-white">
                    Why Graphic Design Shapes
                    <span class="block font-semibold text-primary mt-2">
                        Trust Before Words Do
                    </span>
                </h2>

                <!-- intro -->
                <p class="mt-6 text-lg text-white/75 leading-relaxed max-w-xl">
                    People rarely read everything.
                    They scan. They observe. They feel.
                </p>

                <!-- explanation -->
                <p class="mt-4 text-white/80 leading-relaxed max-w-xl">
                    Before engaging with your message,
                    people subconsciously judge your brand
                    through visual structure and balance.
                </p>

            </div>

            <!-- RIGHT VISUAL LIST -->
            <div class="bg-white/5 backdrop-blur-md
                        border border-white/15
                        rounded-3xl p-8 shadow-xl">

                <ul class="space-y-6 text-white/80">

                    <li class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center
                                    rounded-full bg-primary/15 text-primary">
                            <i class="ri-palette-line text-lg"></i>
                        </div>
                        <span>Color harmony</span>
                    </li>

                    <li class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center
                                    rounded-full bg-primary/15 text-primary">
                            <i class="ri-text-spacing text-lg"></i>
                        </div>
                        <span>Text placement</span>
                    </li>

                    <li class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center
                                    rounded-full bg-primary/15 text-primary">
                            <i class="ri-layout-line text-lg"></i>
                        </div>
                        <span>Spacing and balance</span>
                    </li>

                    <li class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center
                                    rounded-full bg-primary/15 text-primary">
                            <i class="ri-shapes-line text-lg"></i>
                        </div>
                        <span>Visual consistency</span>
                    </li>

                </ul>

            </div>

        </div>

        <!-- BOTTOM STATEMENT -->
        <div class="mt-16 max-w-4xl">

            <p class="text-white/80 text-base sm:text-lg leading-relaxed">
                If these elements feel chaotic, your message feels unreliable.
                If they feel calm and structured, your brand feels confident.
            </p>

            <p class="mt-4 text-white/80 text-base sm:text-lg leading-relaxed">
                As a
                <span class="text-white font-medium">graphic design company in Noida</span>,
                Techonika focuses on how visuals make people feel —
                because emotion drives attention long before logic does.
            </p>

        </div>
    </div>
</section>
<section class="relative bg-black py-12 overflow-hidden">

    <!-- Soft ambient glow -->
    <div class="absolute top-1/2 -right-40 w-[420px] h-[420px]
                bg-primary/10 rounded-full blur-[140px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT CONTENT -->
            <div>

                <span class="inline-block mb-5
                             text-primary uppercase tracking-widest text-xs">
                    Brand Recognition
                </span>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl
                           font-light leading-tight text-white">
                    Design That Helps People
                    <span class="block font-semibold text-primary mt-2">
                        Recognize You Faster
                    </span>
                </h2>

                <p class="mt-6 text-white/80 text-base sm:text-lg leading-relaxed max-w-xl">
                    Many businesses struggle with recognition — not quality.
                    Their designs change tone across platforms,
                    which quietly creates confusion instead of familiarity.
                </p>

                <p class="mt-4 text-white/80 text-base sm:text-lg leading-relaxed max-w-xl">
                    We help brands build visual familiarity
                    so people recognize you without effort.
                </p>

            </div>

            <!-- RIGHT CARD -->
            <div class="bg-white/5 backdrop-blur-md
                        border border-white/15
                        rounded-3xl p-10 shadow-xl">

                <p class="text-white font-medium mb-6">
                    When your designs:
                </p>

                <ul class="space-y-5">

                    <li class="flex items-center gap-4">
                        <span class="flex items-center justify-center
                                     w-10 h-10 rounded-full
                                     bg-primary/15 text-primary">
                            <i class="ri-checkbox-circle-line text-lg"></i>
                        </span>
                        <span class="text-white/80">
                            Look consistent
                        </span>
                    </li>

                    <li class="flex items-center gap-4">
                        <span class="flex items-center justify-center
                                     w-10 h-10 rounded-full
                                     bg-primary/15 text-primary">
                            <i class="ri-brush-line text-lg"></i>
                        </span>
                        <span class="text-white/80">
                            Follow a clear visual style
                        </span>
                    </li>

                    <li class="flex items-center gap-4">
                        <span class="flex items-center justify-center
                                     w-10 h-10 rounded-full
                                     bg-primary/15 text-primary">
                            <i class="ri-layout-masonry-line text-lg"></i>
                        </span>
                        <span class="text-white/80">
                            Use predictable visual patterns
                        </span>
                    </li>

                </ul>

                <div class="mt-8 pt-6 border-t border-white/10">
                    <p class="text-white/80 leading-relaxed">
                        People start recognizing your brand without effort.
                        That recognition builds trust quietly over time.
                    </p>
                </div>

            </div>

        </div>

        <!-- Bottom Statement -->
        <div class="mt-16 max-w-4xl">
            <p class="text-white/80 text-base sm:text-lg leading-relaxed">
                This is where thoughtful graphic design makes a real difference —
                not by being louder, but by being familiar.
            </p>
        </div>

    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Subtle background glow -->
        <div class="absolute -top-40 -right-40 w-[500px] h-[500px]
                    bg-primary/20 blur-[160px] rounded-full"></div>

        <!-- Header -->
        <div class="max-w-3xl mb-20">
            <span class="inline-block mb-4 px-4 py-1.5 text-sm font-medium
                         rounded-full bg-white/10 text-white/80">
                Our Design Philosophy
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                Calm. Clear.
                <span class="text-primary">Consistent.</span>
            </h2>

            <p class="mt-6 text-lg text-white/70 leading-relaxed">
                We don’t chase trends or overload visuals. Every design decision
                is rooted in clarity and long-term brand recognition.
            </p>
        </div>

        <!-- Content Grid -->
        <div class="grid md:grid-cols-3 gap-8">

            <!-- Card 1 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-8 transition hover:border-primary/40">
                <div class="mb-6 w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/20 text-primary text-xl">
                    01
                </div>

                <h3 class="text-xl font-semibold text-white mb-4">
                    Calm Visual Language
                </h3>

                <p class="text-white/65 leading-relaxed">
                    Design should never feel noisy. Balanced layouts and breathing
                    space allow the message to stand out naturally.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-8 transition hover:border-primary/40">
                <div class="mb-6 w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/20 text-primary text-xl">
                    02
                </div>

                <h3 class="text-xl font-semibold text-white mb-4">
                    Clear Message Flow
                </h3>

                <p class="text-white/65 leading-relaxed">
                    The eye should know where to look first, second, and last.
                    We design layouts that guide attention gently.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-8 transition hover:border-primary/40">
                <div class="mb-6 w-12 h-12 flex items-center justify-center
                            rounded-xl bg-primary/20 text-primary text-xl">
                    03
                </div>

                <h3 class="text-xl font-semibold text-white mb-4">
                    Consistent Brand Feel
                </h3>

                <p class="text-white/65 leading-relaxed">
                    Every visual belongs to the same brand story. Consistency
                    builds familiarity, and familiarity builds trust.
                </p>
            </div>

        </div>

        <!-- Bottom Statement -->
        <div class="max-w-4xl mt-20 border-t border-white/10 pt-10">
            <p class="text-lg text-white/75 leading-relaxed">
                As a <span class="text-white font-medium">design-first graphic design company in Noida</span>,
                Techonika treats every design as part of a larger visual system —
                not a standalone piece.
            </p>
        </div>

    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Soft background accent -->
        <div class="absolute -bottom-40 -left-40 w-[480px] h-[480px]
                    bg-primary/20 blur-[160px] rounded-full"></div>

        <!-- Top Content -->
        <div class="grid lg:grid-cols-2 gap-16 items-start mb-24">

            <!-- Left -->
            <div>
                <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                    Graphic Design That
                    <span class="text-primary">Works in Real Life</span>
                </h2>

                <p class="mt-6 text-lg text-white/70 leading-relaxed max-w-xl">
                    Some designs look good only in presentations.
                    We focus on visuals that stay effective in everyday use.
                </p>
            </div>

            <!-- Right -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10">
                <p class="text-white/80 mb-8 font-medium">
                    Our designs remain clear when:
                </p>

                <ul class="space-y-5 text-white/65">
                    <li class="flex gap-4">
                        <span class="text-primary">—</span>
                        Seen briefly
                    </li>
                    <li class="flex gap-4">
                        <span class="text-primary">—</span>
                        Viewed on mobile screens
                    </li>
                    <li class="flex gap-4">
                        <span class="text-primary">—</span>
                        Printed in smaller sizes
                    </li>
                    <li class="flex gap-4">
                        <span class="text-primary">—</span>
                        Used across different platforms
                    </li>
                </ul>

                <p class="mt-10 text-white/70 leading-relaxed">
                    This practical thinking ensures your brand always looks
                    reliable — no matter where it appears.
                </p>
            </div>

        </div>



    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Ambient glow -->
        <div class="absolute top-1/2 right-0 w-[520px] h-[520px]
                    bg-primary/20 blur-[180px] rounded-full"></div>

        <!-- Header -->
        <div class="max-w-4xl mb-24">
            <span class="inline-block mb-4 px-4 py-1.5 text-sm font-medium
                         rounded-full bg-white/10 text-white/80">
                Design in Real Situations
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                How Our Designs Support
                <span class="text-primary">Different Business Moments</span>
            </h2>

            <p class="mt-6 text-lg text-white/70 leading-relaxed max-w-3xl">
                Instead of listing services, we focus on how thoughtful design
                supports your business journey at key moments.
            </p>
        </div>

        <!-- Moments Grid -->
        <div class="grid md:grid-cols-2 gap-10">

            <!-- Moment 1 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <span class="block text-primary text-sm mb-3 tracking-wide">
                    Moment 01
                </span>

                <h3 class="text-xl font-semibold text-white mb-4">
                    When You Need to Explain Something Quickly
                </h3>

                <p class="text-white/65 leading-relaxed">
                    We create visuals that simplify information,
                    reduce confusion, and help your audience
                    understand key points at a glance.
                </p>
            </div>

            <!-- Moment 2 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <span class="block text-primary text-sm mb-3 tracking-wide">
                    Moment 02
                </span>

                <h3 class="text-xl font-semibold text-white mb-4">
                    When You Want Attention Without Noise
                </h3>

                <p class="text-white/65 leading-relaxed">
                    Our designs stand out through clarity,
                    structure, and restraint — not exaggeration
                    or visual overload.
                </p>
            </div>

            <!-- Moment 3 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <span class="block text-primary text-sm mb-3 tracking-wide">
                    Moment 03
                </span>

                <h3 class="text-xl font-semibold text-white mb-4">
                    When You Meet Clients Offline
                </h3>

                <p class="text-white/65 leading-relaxed">
                    We design printed and presentation materials
                    that feel professional, readable, and
                    instantly trustworthy.
                </p>
            </div>

            <!-- Moment 4 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <span class="block text-primary text-sm mb-3 tracking-wide">
                    Moment 04
                </span>

                <h3 class="text-xl font-semibold text-white mb-4">
                    When Your Brand Feels Visually Tired
                </h3>

                <p class="text-white/65 leading-relaxed">
                    We refresh your visual identity while
                    keeping it familiar — allowing your brand
                    to evolve without losing recognition.
                </p>
            </div>

        </div>

    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Soft background glow -->
        <div class="absolute -top-40 left-1/2 -translate-x-1/2
                    w-[520px] h-[520px] bg-primary/20
                    blur-[180px] rounded-full"></div>

        <!-- Main Grid -->
        <div class="grid lg:grid-cols-2 gap-20 items-start">

            <!-- Left Content -->
            <div>
                <span class="inline-block mb-4 px-4 py-1.5 text-sm font-medium
                             rounded-full bg-white/10 text-white/80">
                    Built for the Long Term
                </span>

                <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                    Design That
                    <span class="text-primary">Grows With Your Brand</span>
                </h2>

                <p class="mt-6 text-lg text-white/70 leading-relaxed max-w-xl">
                    Your brand will evolve. Your visuals should be able to evolve
                    with it — without losing clarity or recognition.
                </p>

                <p class="mt-6 text-white/65 leading-relaxed max-w-xl">
                    As a long-term graphic design company in Noida, Techonika
                    focuses on building strong design foundations, not one-time visuals.
                </p>
            </div>

            <!-- Right Foundation Cards -->
            <div class="space-y-8">

                <!-- Item 1 -->
                <div class="bg-white/5 backdrop-blur-xl border border-white/10
                            rounded-3xl p-8 hover:border-primary/40 transition">
                    <h3 class="text-xl font-semibold text-white mb-3">
                        Flexible Color Systems
                    </h3>
                    <p class="text-white/65 leading-relaxed">
                        Color palettes designed to adapt across platforms,
                        campaigns, and future brand extensions.
                    </p>
                </div>

                <!-- Item 2 -->
                <div class="bg-white/5 backdrop-blur-xl border border-white/10
                            rounded-3xl p-8 hover:border-primary/40 transition">
                    <h3 class="text-xl font-semibold text-white mb-3">
                        Readable Typography
                    </h3>
                    <p class="text-white/65 leading-relaxed">
                        Type systems that stay clear on screens, in print,
                        and at different sizes — without visual fatigue.
                    </p>
                </div>

                <!-- Item 3 -->
                <div class="bg-white/5 backdrop-blur-xl border border-white/10
                            rounded-3xl p-8 hover:border-primary/40 transition">
                    <h3 class="text-xl font-semibold text-white mb-3">
                        Reusable Layout Styles
                    </h3>
                    <p class="text-white/65 leading-relaxed">
                        Consistent layout structures that make future designs
                        faster to create and easier to recognize.
                    </p>
                </div>

            </div>

        </div>

        <!-- Bottom Statement -->
        <div class="max-w-4xl mt-24 border-t border-white/10 pt-10">
            <p class="text-lg text-white/75 leading-relaxed">
                The result is a design system that saves time, reduces inconsistency,
                and keeps every future visual aligned with your brand.
            </p>
        </div>

    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Gentle ambient glow -->
        <div class="absolute top-0 left-1/3 w-[480px] h-[480px]
                    bg-primary/15 blur-[180px] rounded-full"></div>

        <!-- Header -->
        <div class="max-w-4xl mb-24">
            <span class="inline-block mb-4 px-4 py-1.5 text-sm font-medium
                         rounded-full bg-white/10 text-white/80">
                Designed for Comfort
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                Why Our Design Style
                <span class="text-primary">Feels Easy on the Eyes</span>
            </h2>

            <p class="mt-6 text-lg text-white/70 leading-relaxed max-w-3xl">
                We believe good design respects attention.
                When visuals feel calm and comfortable,
                people stay longer and understand more.
            </p>
        </div>

        <!-- Core Principles -->
        <div class="grid md:grid-cols-3 gap-10 mb-24">

            <!-- Principle 1 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <h3 class="text-xl font-semibold text-white mb-4">
                    Proper Spacing
                </h3>
                <p class="text-white/65 leading-relaxed">
                    Breathing space around content helps ideas stand apart
                    instead of competing for attention.
                </p>
            </div>

            <!-- Principle 2 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <h3 class="text-xl font-semibold text-white mb-4">
                    Visual Balance
                </h3>
                <p class="text-white/65 leading-relaxed">
                    Balanced layouts prevent visual fatigue and make
                    information feel naturally organized.
                </p>
            </div>

            <!-- Principle 3 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <h3 class="text-xl font-semibold text-white mb-4">
                    Clean Alignment
                </h3>
                <p class="text-white/65 leading-relaxed">
                    Clear alignment creates rhythm and predictability,
                    helping the eye move smoothly across the design.
                </p>
            </div>

        </div>

        <!-- Impact Statement -->
        <div class="max-w-4xl mb-20">
            <p class="text-lg text-white/75 leading-relaxed">
                When people feel comfortable looking at a design,
                they absorb information faster and trust the brand more.
            </p>
        </div>

        <!-- Best Fit Section -->
        <div class="bg-white/5 backdrop-blur-xl border border-white/10
                    rounded-3xl p-12">

            <h3 class="text-2xl font-semibold text-white mb-8">
                This Approach Works Especially Well For
            </h3>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 text-white/70">
                <div>Service-based businesses</div>
                <div>Corporate brands</div>
                <div>Healthcare & education sectors</div>
                <div>Growing startups</div>
            </div>

        </div>

    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Subtle background light -->
        <div class="absolute -top-32 right-1/3 w-[520px] h-[520px]
                    bg-primary/20 blur-[180px] rounded-full"></div>

        <!-- Header -->
        <div class="max-w-4xl mb-24">
            <span class="inline-block mb-4 px-4 py-1.5 text-sm font-medium
                         rounded-full bg-white/10 text-white/80">
                Our Process
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                A Design Process That Feels
                <span class="text-primary">Clear, Not Overwhelming</span>
            </h2>

            <p class="mt-6 text-lg text-white/70 leading-relaxed max-w-3xl">
                Design collaboration should feel simple.
                We keep communication straightforward, transparent,
                and easy to follow at every stage.
            </p>
        </div>

        <!-- Process Grid -->
        <div class="grid md:grid-cols-3 gap-10 mb-24">

            <!-- Step 1 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <span class="block text-primary text-sm mb-3 tracking-wide">
                    Clarity
                </span>

                <h3 class="text-xl font-semibold text-white mb-4">
                    You Always Know Where Things Stand
                </h3>

                <p class="text-white/65 leading-relaxed">
                    We keep you updated on progress, so you’re never
                    guessing what stage the design is in.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <span class="block text-primary text-sm mb-3 tracking-wide">
                    Direction
                </span>

                <h3 class="text-xl font-semibold text-white mb-4">
                    Clear Feedback, No Guesswork
                </h3>

                <p class="text-white/65 leading-relaxed">
                    We tell you exactly what feedback is needed,
                    keeping decisions focused and productive.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-10 hover:border-primary/40 transition">
                <span class="block text-primary text-sm mb-3 tracking-wide">
                    Transparency
                </span>

                <h3 class="text-xl font-semibold text-white mb-4">
                    Visible Refinements
                </h3>

                <p class="text-white/65 leading-relaxed">
                    You can clearly see what has changed, what has
                    improved, and why each refinement was made.
                </p>
            </div>

        </div>

        <!-- Bottom Philosophy -->
        <div class="max-w-4xl border-t border-white/10 pt-10">
            <p class="text-lg text-white/75 leading-relaxed">
                We explain ideas in plain language.
                No design jargon. No confusion.
                Just clear thinking and thoughtful decisions.
            </p>
        </div>

    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Soft background glow -->
        <div class="absolute -top-40 left-0 w-[520px] h-[520px]
                    bg-primary/15 blur-[180px] rounded-full"></div>

        <!-- Main Grid -->
        <div class="grid lg:grid-cols-2 gap-20 items-start">

            <!-- Left Content -->
            <div>
                <span class="inline-block mb-4 px-4 py-1.5 text-sm font-medium
                             rounded-full bg-white/10 text-white/80">
                    Brand Respect
                </span>

                <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                    A Graphic Design Company in Noida
                    <span class="text-primary">That Respects Your Brand Identity</span>
                </h2>

                <p class="mt-6 text-lg text-white/70 leading-relaxed max-w-xl">
                    Your brand represents your effort, reputation, and promise.
                    We treat it with the care it deserves — never casually,
                    never carelessly.
                </p>
            </div>

            <!-- Right Values -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-3xl p-12 space-y-8">

                <div class="flex gap-4">
                    <span class="text-primary">—</span>
                    <p class="text-white/75 leading-relaxed">
                        We do not rush visual decisions.
                        Every choice is made with intention.
                    </p>
                </div>

                <div class="flex gap-4">
                    <span class="text-primary">—</span>
                    <p class="text-white/75 leading-relaxed">
                        We review details thoughtfully,
                        because small details shape perception.
                    </p>
                </div>

                <div class="flex gap-4">
                    <span class="text-primary">—</span>
                    <p class="text-white/75 leading-relaxed">
                        We refine until the design feels right —
                        not just finished.
                    </p>
                </div>

            </div>

        </div>

        <!-- Bottom Philosophy -->
        <div class="max-w-4xl mt-24 border-t border-white/10 pt-10">
            <p class="text-lg text-white/80 leading-relaxed">
                Because design is not just how it looks —
                <span class="text-white font-medium">it’s how it represents you.</span>
            </p>
        </div>

    </div>
</section>
<section class="bg-black py-32 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Center glow for focus -->
        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">
            <div class="w-[600px] h-[600px] bg-primary/20 blur-[200px] rounded-full"></div>
        </div>

        <!-- Content -->
        <div class="relative max-w-4xl mx-auto text-center">

            <span class="inline-block mb-6 px-4 py-1.5 text-sm font-medium
                         rounded-full bg-white/10 text-white/80">
                Final Thought
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                Let Your Brand Be
                <span class="text-primary">Seen Clearly</span>
            </h2>

            <p class="mt-8 text-lg text-white/70 leading-relaxed">
                If you want your brand to look calm, confident, and trustworthy,
                choosing the right graphic design company in Noida matters.
            </p>

            <p class="mt-6 text-lg text-white/70 leading-relaxed">
                Techonika helps businesses communicate visually with clarity
                and consistency — so people understand you faster
                and remember you longer.
            </p>

            <!-- Statement -->
            <div class="mt-14 border-t border-white/10 pt-10">
                <p class="text-xl text-white/85 leading-relaxed font-medium">
                    Good design does not shout.<br>
                    <span class="text-white/60 font-normal">
                        It speaks quietly — and clearly.
                    </span>
                </p>
            </div>

            <!-- CTA -->
            <div class="mt-16">
                <button @click="$dispatch('open-modal', { to: 'contact' })"
                   class="inline-flex items-center justify-center
                          px-8 py-4 rounded-full
                          bg-primary text-black font-medium
                          hover:opacity-90 transition">
                    Start with Clarity
                </button>
            </div>

        </div>

    </div>
</section>
<section class="bg-black py-12 relative overflow-hidden">
    <div class="max-w-5xl mx-auto px-6">

        <!-- Header -->
        <div class="max-w-3xl mb-20">
            <span class="inline-block mb-4 px-4 py-1.5 text-sm font-medium
                         rounded-full bg-white/10 text-white/80">
                FAQs
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold text-white leading-tight">
                Frequently Asked
                <span class="text-primary">Questions</span>
            </h2>

            <p class="mt-6 text-lg text-white/70 leading-relaxed">
                Clear answers to help you understand how we work
                and what to expect from our design process.
            </p>
        </div>

        <!-- FAQ List -->
        <div class="space-y-6" x-data="{ active: null }">

            <!-- FAQ 1 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-2xl overflow-hidden">
                <button
                    @click="active === 1 ? active = null : active = 1"
                    class="w-full flex items-center justify-between
                           px-8 py-6 text-left">
                    <span class="text-lg font-medium text-white">
                        Why should I hire a graphic design company in Noida for my business?
                    </span>
                    <span class="text-primary text-xl"
                          x-text="active === 1 ? '−' : '+'"></span>
                </button>

                <div x-show="active === 1"
                     x-transition
                     x-collapse
                     class="px-8 pb-6 text-white/70 leading-relaxed">
                    Working with a graphic design company in Noida helps you build
                    visuals that match your audience and business goals.
                    Clear and consistent design improves recognition and trust.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-2xl overflow-hidden">
                <button
                    @click="active === 2 ? active = null : active = 2"
                    class="w-full flex items-center justify-between
                           px-8 py-6 text-left">
                    <span class="text-lg font-medium text-white">
                        What type of graphic design work do you handle?
                    </span>
                    <span class="text-primary text-xl"
                          x-text="active === 2 ? '−' : '+'"></span>
                </button>

                <div x-show="active === 2"
                     x-transition
                     x-collapse
                     class="px-8 pb-6 text-white/70 leading-relaxed">
                    We create logos, branding visuals, social media graphics,
                    marketing creatives, brochures, banners, and business stationery —
                    always with a focus on clarity and usability.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-2xl overflow-hidden">
                <button
                    @click="active === 3 ? active = null : active = 3"
                    class="w-full flex items-center justify-between
                           px-8 py-6 text-left">
                    <span class="text-lg font-medium text-white">
                        Can you maintain design consistency across platforms?
                    </span>
                    <span class="text-primary text-xl"
                          x-text="active === 3 ? '−' : '+'"></span>
                </button>

                <div x-show="active === 3"
                     x-transition
                     x-collapse
                     class="px-8 pb-6 text-white/70 leading-relaxed">
                    Yes. We ensure your visuals feel connected across
                    online and offline platforms so your brand
                    looks familiar everywhere it appears.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10
                        rounded-2xl overflow-hidden">
                <button
                    @click="active === 4 ? active = null : active = 4"
                    class="w-full flex items-center justify-between
                           px-8 py-6 text-left">
                    <span class="text-lg font-medium text-white">
                        Do you offer revisions?
                    </span>
                    <span class="text-primary text-xl"
                          x-text="active === 4 ? '−' : '+'"></span>
                </button>

                <div x-show="active === 4"
                     x-transition
                     x-collapse
                     class="px-8 pb-6 text-white/70 leading-relaxed">
                    Yes. We include revisions and refine designs based on
                    your feedback until the visuals feel right
                    for your brand.
                </div>
            </div>

        </div>

    </div>
</section>


</div>