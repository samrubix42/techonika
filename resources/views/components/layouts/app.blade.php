<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-TFTJW3BS');
    </script>

    <!-- End Google Tag Manager -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @hasSection('meta')
    @yield('meta')
    @else
    <title>{{ $title ?? 'Technonika - Web Development, Digital Marketing & IT Solutions' }}</title>
    <meta name="description" content="Technonika offers professional web development, digital marketing, SEO, graphic designing, and IT solutions to grow your business online.">
    <meta name="keywords" content="web development, digital marketing, SEO services, graphic designing, web designing, mobile app development">
    @endif

    <meta name="author" content="Technonika">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Default Open Graph / Twitter tags. A page's own tags in @section('meta') come first above, so they win. --}}
    <meta property="og:site_name" content="Techonika">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="https://www.techonika.com/images/techonika-og-banner.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Techonika - Web Development, Mobile Apps, Web Design, Digital Marketing and Branding">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@techonika">
    <meta name="twitter:image" content="https://www.techonika.com/images/techonika-og-banner.jpg">

    {{-- Organization + WebSite schema (site-wide) --}}
    @verbatim
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": ["Organization", "ProfessionalService"],
          "@id": "https://www.techonika.com/#organization",
          "name": "Techonika",
          "url": "https://www.techonika.com/",
          "logo": {
            "@type": "ImageObject",
            "url": "https://www.techonika.com/logo.png",
            "width": 400,
            "height": 110
          },
          "image": "https://www.techonika.com/images/techonika-og-banner.jpg",
          "description": "Techonika is a digital agency based in Greater Noida West specializing in web development, mobile app development, web designing, digital marketing, and online branding.",
          "telephone": "+91-8810599816",
          "email": "info@techonika.com",
          "priceRange": "$$",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "T22A, Galaxy Blue Sapphire Plaza, Sector 4, Greater Noida West",
            "addressLocality": "Greater Noida",
            "addressRegion": "Uttar Pradesh",
            "postalCode": "201318",
            "addressCountry": "IN"
          },
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
              "opens": "10:00",
              "closes": "19:00"
            }
          ],
          "areaServed": [
            { "@type": "City", "name": "Greater Noida" },
            { "@type": "City", "name": "Noida" },
            { "@type": "Country", "name": "India" }
          ],
          "sameAs": [
            "https://www.facebook.com/techonika",
            "https://www.instagram.com/techonika",
            "https://www.linkedin.com/company/techonika/",
            "https://in.pinterest.com/techonika/",
            "https://x.com/techonika"
          ],
          "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Digital & Development Services",
            "itemListElement": [
              { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Web Development", "url": "https://www.techonika.com/website-development-company-in-noida" } },
              { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Mobile App Development", "url": "https://www.techonika.com/mobile-app-development-company-in-noida" } },
              { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Web Designing", "url": "https://www.techonika.com/website-designing-company-in-noida" } },
              { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Digital Marketing", "url": "https://www.techonika.com/digital-marketing-agency-in-noida" } },
              { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Online Branding", "url": "https://www.techonika.com/branding-agency-in-noida" } }
            ]
          }
        },
        {
          "@type": "WebSite",
          "@id": "https://www.techonika.com/#website",
          "url": "https://www.techonika.com/",
          "name": "Techonika",
          "publisher": { "@id": "https://www.techonika.com/#organization" }
        }
      ]
    }
    </script>
    @endverbatim

    <!-- Fonts (Montserrat is the only text font used) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap">
    </noscript>

    <!-- Icons (Remix Icon) - loaded without blocking first paint -->
    <link rel="preload" as="style"
        href="https://cdn.jsdelivr.net/npm/remixicon@4.8.0/fonts/remixicon.css"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.8.0/fonts/remixicon.css">
    </noscript>

    <!-- Page specific meta -->
    @stack('meta')

    <!-- Styles & Scripts (loaded once) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <style>
        [x-cloak] {
            display: none !important;
        }

        .transition-fast {
            transition: all 0.25s ease;
        }
    </style>
    <style>
        /* Make native selects and their options visible on the dark layout */
        select,
        select option {
            background-color: #000 !important;
            color: #fff !important;
        }

        /* Improve placeholder contrast */
        input::placeholder,
        textarea::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        /* Remove native focus outline clash */
        select:focus,
        input:focus,
        textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.03);
        }
    </style>

</head>

<body class="antialiased bg-gray-50 text-gray-800 font-sans">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TFTJW3BS"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Header -->
    <livewire:includes.header />

    <main class="min-h-screen max-w-full bg-black overflow-x-hidden">
        {{-- Breadcrumb: pages can override with @section('breadcrumb'), otherwise built from App\Support\Breadcrumbs --}}
        @hasSection('breadcrumb')
            @yield('breadcrumb')
        @else
            <x-breadcrumb :items="\App\Support\Breadcrumbs::current()" />
        @endif

        {{ $slot }}
        <a href="https://wa.me/918810599816?text=Hello%20I%20want%20to%20know%20more%20about%20your%20services"
            target="_blank"
            class="hidden md:flex fixed bottom-6 right-6 z-50
          items-center justify-center
          w-14 h-14 rounded-full
          bg-green-600 hover:bg-green-700
          shadow-lg hover:shadow-xl
          transition-all duration-300
          animate-bounce">

            <i class="ri-whatsapp-line text-white text-2xl"></i>
        </a>
        </a>


    </main>


    <!-- Footer -->
    <livewire:includes.footer />
    <livewire:model.contact-modal />

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @livewireScripts

</body>


</html>