<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\CaseStudyCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Website Design & Development case studies (category: web-development).
 *
 * Optional screenshots: public/images/case-study/Web Development/<Client>.(png|jpg|jpeg|webp)
 * e.g. "ADR & Associates.png". When present they are copied to the public disk as the featured image;
 * when missing the case study is still created and the views fall back to an icon.
 * Re-run this seeder after adding screenshots.
 */
class WebDevelopmentCaseStudySeeder extends Seeder
{
    private const SOURCE_DIR = 'images/case-study/Web Development';
    private const TARGET_DIR = 'case-studies/clients';

    public function run(): void
    {
        $this->call(CaseStudyCategorySeeder::class);

        $categoryId = CaseStudyCategory::where('slug', 'web-development')->value('id');

        foreach ($this->caseStudies() as $item) {
            $existing = CaseStudy::where('slug', $item['slug'])->value('featured_image');

            CaseStudy::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id'      => $categoryId,
                    'project_name'     => $item['project'],
                    // keep an image uploaded from the admin panel if no screenshot file is provided
                    'featured_image'   => $this->copyImage($item['client'], $item['slug']) ?? $existing,
                    'content'          => $this->buildContent($item),
                    'meta_title'       => $item['meta_title'],
                    'meta_description' => $item['meta_description'],
                    'is_active'        => true,
                ]
            );
        }
    }

    private function copyImage(string $client, string $slug): ?string
    {
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            $source = public_path(self::SOURCE_DIR . "/{$client}.{$ext}");
            if (is_file($source)) {
                $target = self::TARGET_DIR . "/{$slug}.{$ext}";
                Storage::disk('public')->put($target, file_get_contents($source));
                return $target;
            }
        }

        $this->command?->warn("No screenshot for {$client} (looked in public/" . self::SOURCE_DIR . ').');
        return null;
    }

    private function buildContent(array $item): string
    {
        $e = fn ($v) => e($v);
        $list = fn (array $points) => '<ul>' . implode('', array_map(fn ($p) => '<li>' . e($p) . '</li>', $points)) . '</ul>';

        return '<h2>Project Overview</h2>'
            . '<table><tbody>'
            . '<tr><th>Client</th><td>' . $e($item['client']) . '</td></tr>'
            . '<tr><th>Website</th><td><a href="' . $e($item['website']) . '" target="_blank" rel="noopener">'
                . $e(rtrim(preg_replace('#^https?://(www\.)?#', '', $item['website']), '/')) . '</a></td></tr>'
            . '<tr><th>Industry</th><td>' . $e($item['industry']) . '</td></tr>'
            . '<tr><th>Technology</th><td>' . $e($item['technology']) . '</td></tr>'
            . '</tbody></table>'
            . '<h2>About the Client</h2><p>' . $e($item['about']) . '</p>'
            . '<h2>The Project Challenge</h2><p>' . $e($item['challenge']) . '</p>'
            . '<h2>Website Design &amp; Development Solution</h2><p>' . $e($item['solution']) . '</p>'
            . '<h2>Key Website Features</h2>' . $list($item['features'])
            . '<h2>Technology &amp; Development</h2>' . $list($item['tech'])
            . '<h2>Project Outcome</h2><p>' . $e($item['outcome']) . '</p>';
    }

    private function caseStudies(): array
    {
        return [
            [
                'slug'             => 'adr-associates-chartered-accountancy-website',
                'client'           => 'ADR & Associates',
                'project'          => 'ADR & Associates — Chartered Accountancy & Business Advisory Website',
                'meta_title'       => 'ADR & Associates — CA Firm Website Development | Techonika',
                'meta_description' => 'A fast, professional Laravel & Livewire website for a chartered accountancy firm, with dedicated service pages and direct call and WhatsApp enquiries.',
                'website'          => 'https://adrassociates.in/',
                'industry'         => 'Chartered Accountancy & Business Advisory',
                'technology'       => 'Laravel, Livewire, MySQL',
                'about'            => 'ADR & Associates is a chartered accountancy and business advisory firm established in 2002. With its head office in Kolkata and a branch office in Asansol, the firm supports individuals, businesses and non-resident clients with accounting, taxation, audit and business advisory services.',
                'challenge'        => "The firm offered a broad range of professional services, but prospective clients needed a clearer way to understand them online. The website also needed to communicate the firm's experience, build confidence and make it simple for visitors to contact the team.",
                'solution'         => "We designed and developed a professional, fast-loading website using Laravel, Livewire and MySQL. We organised the firm's services into dedicated pages, created a clear navigation structure and added direct call and WhatsApp options to make enquiries easier.",
                'features'         => [
                    'Homepage with a hero banner, key statistics and featured service sections',
                    'Dedicated service pages for Accounting, GST, Income Tax, TDS, Payroll, Corporate Finance, Corporate Services, Corporate Governance, NRI Services and Forensic Audit',
                    "About Us page presenting the firm's history and experience since 2002",
                    'Why Choose Us section and FAQs to address common client questions',
                    'Consultation call-to-action and WhatsApp chat integration',
                    'Contact page with phone numbers, email addresses and the Kolkata office location',
                    'Responsive website layout for mobile phones, tablets and desktops',
                ],
                'tech'             => [
                    'Laravel for routing, page structure and content management',
                    'Livewire for interactive website components without a heavy JavaScript framework',
                    'MySQL database for services, FAQs and enquiries',
                    'SEO-friendly URLs and a clear page structure for individual services',
                ],
                'outcome'          => 'The new website gives ADR & Associates a credible online presence and makes its accounting, taxation, audit and advisory services easier to explore. Clear service pages and direct contact options help potential clients take the next step by phone or WhatsApp.',
            ],
            [
                'slug'             => 'aeiforia-architects-architecture-firm-website',
                'client'           => 'Aeiforia Architects',
                'project'          => 'Aeiforia Architects — Architecture, Interior Design & Construction Website',
                'meta_title'       => 'Aeiforia Architects — Next.js Website Development | Techonika',
                'meta_description' => 'A modern, performance-focused Next.js website for a Noida architecture and design-build firm, with a project portfolio, journal and clear enquiry points.',
                'website'          => 'http://aeiforiaarchitects.com/',
                'industry'         => 'Architecture, Interior Design & Construction',
                'technology'       => 'Next.js, Prisma, MySQL',
                'about'            => 'Aeiforia Architects is a Noida-based architecture, interior design and design-build firm. The company works on sustainable residential and commercial projects and is expanding its presence into Singapore.',
                'challenge'        => 'Aeiforia needed a website that reflected the quality of its design work while presenting a growing project portfolio. It also needed to explain its services, publish articles and media updates, and give prospective clients clear ways to enquire about a project.',
                'solution'         => "We developed a modern, performance-focused website using Next.js, Prisma ORM and MySQL. The website brings together a visual project portfolio, detailed service information, a journal and clear enquiry points to support the firm's business development.",
                'features'         => [
                    'Website pages for Home, About, Services, Projects, Journal, Media, Careers and Contact',
                    'Selected project portfolio with individual project detail pages',
                    'Dedicated pages for Design & Build, Design Consultation, Eco-Friendly Green Building and Premium Site Construction',
                    'Start a Project and Inquire calls to action to encourage project enquiries',
                    'Founder profiles, client logo section and a six-step process overview',
                    'FAQs and key company statistics',
                    'Careers page for recruitment and Media page for press coverage',
                    'Responsive layout for mobile, tablet and desktop users',
                ],
                'tech'             => [
                    'Next.js for fast, server-rendered and SEO-friendly pages',
                    'Prisma ORM for type-safe database access to projects, blog posts and enquiries',
                    'MySQL as the relational database',
                    'Optimised image loading for a portfolio-focused website',
                ],
                'outcome'          => "Aeiforia Architects now has a visually engaging, fast website that presents its projects and services in a structured way. The platform supports the firm's presence in India and Singapore and provides clear routes for potential clients to enquire about new projects.",
            ],
            [
                'slug'             => 'tobac-go-ecommerce-website-development',
                'client'           => 'Tobac-Go',
                'project'          => 'Tobac-Go — E-Commerce Website for Hookahs & Smoking Accessories',
                'meta_title'       => 'Tobac-Go — E-Commerce Website Development | Techonika',
                'meta_description' => 'A Laravel & Livewire e-commerce platform with category and price collections, cart, checkout and UPI, card and net banking payments.',
                'website'          => 'https://www.tobacgo.in/',
                'industry'         => 'E-commerce (Hookahs & Smoking Accessories)',
                'technology'       => 'Laravel, Livewire',
                'about'            => 'Tobac-Go is an India-based online store offering hookahs, its own product range, other leading brands and a variety of accessories. The business also operates a physical retail store in Sector 76, Noida.',
                'challenge'        => 'Tobac-Go needed an e-commerce website that could organise a large product catalogue across multiple categories and price ranges. The online shopping experience needed a smooth cart and checkout, support for Indian payment methods and an easy way for customers to ask product-related questions.',
                'solution'         => 'We designed and developed an e-commerce platform using Laravel and Livewire. Products are organised into clear categories and price collections, while interactive cart and checkout features help customers complete their orders. WhatsApp support gives shoppers another way to request product guidance.',
                'features'         => [
                    'Product categories for Hookahs, Bongs, Chillums, Pipes & Handles, Smoking Accessories, Lighters, Ashtrays and Combos',
                    'Hookah collections organised by price: under ₹3,000, under ₹5,000 and above ₹7,000',
                    'Product listing and detail pages with filters',
                    'Shopping cart and checkout functionality',
                    'Online payment options through UPI, cards and net banking',
                    'Free shipping on orders above ₹3,000 and a 10-day return policy',
                    'WhatsApp support for product guidance',
                    'Blog with helpful guides on choosing, cleaning and storing hookah equipment',
                    'Responsive design for mobile shopping',
                ],
                'tech'             => [
                    'Laravel for product, category, order and customer management',
                    'Livewire for interactive cart, filters and checkout without full page reloads',
                    'Payment gateway integration for UPI, cards and net banking',
                    'Admin panel to manage products, inventory, orders and blog posts',
                ],
                'outcome'          => 'Tobac-Go now has a full-featured online store that extends its Noida retail business to customers across India. The website brings its catalogue, shopping cart, checkout and online payment options together in one convenient shopping experience.',
            ],
            [
                'slug'             => 'brahman-bhawan-hotel-website',
                'client'           => 'Brahman Bhawan',
                'project'          => 'Brahman Bhawan — Hotel Website for a 3-Star Stay in Karol Bagh',
                'meta_title'       => 'Brahman Bhawan — Hotel Website Development | Techonika',
                'meta_description' => 'A clean, mobile-friendly Laravel & Livewire hotel website with room listings, rates, amenities, guest reviews and direct booking and call options.',
                'website'          => 'https://www.brahmanbhawan.com/',
                'industry'         => 'Hospitality (Hotel)',
                'technology'       => 'Laravel, Livewire',
                'about'            => 'Brahman Bhawan is a 3-star hotel in Karol Bagh, New Delhi. It offers comfortable rooms for families and travellers, along with pure vegetarian Satvik food.',
                'challenge'        => 'The hotel needed a website where guests could easily compare room types, understand rates and amenities, and review guest feedback. It also needed prominent booking and call options so visitors could contact the property directly.',
                'solution'         => 'We developed a clean, mobile-friendly hotel website using Laravel and Livewire. Room information, rates and amenities are managed through the backend, while booking and click-to-call options are placed across relevant pages to make enquiries straightforward.',
                'features'         => [
                    'Room listings for Private Double, Deluxe, Suite, Twin Double and Family Suite categories',
                    'Room details covering size, bed arrangements and nightly rates',
                    'Amenities information including AC, smart LED TVs, Wi-Fi, Satvik food, 24/7 support, room service, laundry, parking, housekeeping and hot water',
                    'Book Now and individual room booking buttons',
                    'Click-to-call option for direct booking enquiries',
                    'Photo gallery featuring the property and guest rooms',
                    'Guest reviews and ratings section',
                    'Privacy Policy, Terms & Conditions and Cancellation Policy pages',
                ],
                'tech'             => [
                    'Laravel to manage room details, rates, gallery images and website content',
                    'Livewire for interactive room and booking components',
                    'Database-driven room information for easier rate updates',
                    'Responsive website design for guests browsing and booking on mobile devices',
                ],
                'outcome'          => 'Brahman Bhawan now has a professional hotel website that presents its rooms, amenities and Satvik hospitality clearly. Direct booking and call options make it easier for guests to enquire about their stay.',
            ],
            [
                'slug'             => 'chardham-heli-yatra-travel-website',
                'client'           => 'Chardham Heli Yatra',
                'project'          => 'Chardham Heli Yatra — Helicopter Pilgrimage Travel Website',
                'meta_title'       => 'Chardham Heli Yatra — Travel Website Development | Techonika',
                'meta_description' => 'A fast, mobile-friendly Laravel & Livewire travel website for helicopter pilgrimage packages, with day-wise itineraries and booking enquiries.',
                'website'          => 'https://www.chardhamheliyatra.in/',
                'industry'         => 'Travel & Pilgrimage Tourism',
                'technology'       => 'Laravel, Livewire',
                'about'            => 'Chardham Heli Yatra offers helicopter pilgrimage packages to the four Char Dham shrines in Uttarakhand: Yamunotri, Gangotri, Kedarnath and Badrinath.',
                'challenge'        => 'People planning a helicopter pilgrimage need reliable, easy-to-follow information about packages, itineraries, pricing and travel guidelines. The business needed a website that presented these details clearly and allowed pilgrims to send booking enquiries without difficulty.',
                'solution'         => 'We built a fast, mobile-friendly travel website using Laravel and Livewire. Package details and day-wise itineraries are managed through the backend, while enquiry forms and direct contact options help visitors request booking information.',
                'features'         => [
                    'Listings for Char Dham and Do Dham helicopter packages',
                    'Day-wise itinerary pages for individual packages',
                    'Package inclusions, pricing details and travel guidelines',
                    'Booking and enquiry forms',
                    'Click-to-call and WhatsApp contact options',
                    'Terms, payment and cancellation policy pages',
                    'Responsive layout for mobile users',
                ],
                'tech'             => [
                    'Laravel to manage packages, itineraries and enquiries',
                    'Livewire for interactive enquiry and booking forms',
                    'Database-driven package content for seasonal updates',
                    'SEO-friendly pages for pilgrimage and helicopter tour-related searches',
                ],
                'outcome'          => 'Chardham Heli Yatra now has a clear, user-friendly website where pilgrims can explore helicopter tour packages, review itinerary information and send booking enquiries with ease.',
            ],
            [
                'slug'             => 'medident-multicare-clinic-website',
                'client'           => 'MediDENT Multicare',
                'project'          => 'MediDENT Multicare — Medical & Dental Clinic Website',
                'meta_title'       => 'MediDENT Multicare — Clinic Website Development | Techonika',
                'meta_description' => 'A patient-friendly Laravel & Livewire clinic website with service pages, online appointment booking and local SEO landing pages for Ghaziabad.',
                'website'          => 'https://medidentmulticare.com/',
                'industry'         => 'Healthcare (Medical & Dental Clinic)',
                'technology'       => 'Laravel, Livewire',
                'about'            => 'MediDENT Multicare is a multi-specialty clinic in Shastri Nagar, Ghaziabad. It offers general medicine, diabetes care and dental services at one location.',
                'challenge'        => 'The clinic wanted to improve its online visibility among people searching for local medical and dental services. It needed to explain its treatments and facilities, build trust through patient reviews and allow visitors to request appointments online.',
                'solution'         => 'We designed and developed a patient-friendly clinic website using Laravel and Livewire. Services are organised by category with individual detail pages, supported by an online appointment form and local SEO landing pages for relevant searches in Ghaziabad.',
                'features'         => [
                    'Service categories with filters and dedicated detail pages',
                    'General medical services including physician consultations, vaccinations and preventive check-ups',
                    'Diabetes care information covering blood sugar monitoring, diet counselling and diabetic foot care',
                    "Dental service information for cosmetic dentistry, children's dentistry, implants, extractions, fillings and root canal treatment",
                    'Online Book Appointment form with name, phone, age, area, health concern and consent fields',
                    'Gallery, Blog, Testimonials, FAQ and Contact pages',
                    'Local SEO landing pages for physician and dentist-related searches in Ghaziabad',
                    'Click-to-call, WhatsApp, clinic timings and Google reviews integration',
                ],
                'tech'             => [
                    'Laravel to manage services, blog posts and appointment requests',
                    'Livewire for service filters and appointment forms without full page reloads',
                    'Server-side form validation for appointment requests',
                    'SEO-optimised page structure to support local search visibility',
                ],
                'outcome'          => 'MediDENT Multicare now has a modern clinic website that helps local visitors explore medical and dental services, find relevant clinic information and request appointments online.',
            ],
        ];
    }
}
