<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Site hierarchy used for the visible breadcrumb trail (and BreadcrumbList schema).
 *
 * Each route name maps to [label, parent route name|null]. A null parent means "Home > Page".
 * Pages whose place in the hierarchy is not final yet are kept at Home > Page — just set a
 * parent here once it is decided and every page picks it up.
 */
class Breadcrumbs
{
    public const PAGES = [
        // ---------- Main service pages ----------
        'webdevelopment'       => ['Web Development', null],
        'webdesigning'         => ['Website Designing', null],
        'mobileappdevelopment' => ['Mobile App Development', null],
        'digital-marketing'    => ['Digital Marketing', null],
        'branding'             => ['Branding', null],
        'graphicdesigning'     => ['Graphic Designing', null],

        // ---------- Web Development ----------
        'laravel-development'      => ['Laravel Development', 'webdevelopment'],
        'mern-development'         => ['MERN Stack Development', 'webdevelopment'],
        'wordpress-development'    => ['WordPress Development', 'webdevelopment'],
        'shopify-development'      => ['Shopify Development', 'webdevelopment'],
        'woo-commerce-development' => ['WooCommerce Development', 'webdevelopment'],
        'codeigniter-development'  => ['CodeIgniter Development', 'webdevelopment'],
        'magento-development'      => ['Magento Development', 'webdevelopment'],
        'php-development'          => ['PHP Development', 'webdevelopment'],
        'symfony-development'      => ['Symfony Development', 'webdevelopment'],
        'yii-development'          => ['Yii Development', 'webdevelopment'],
        'wix-development'          => ['Wix Development', 'webdevelopment'],

        // ---------- Website Designing ----------
        'responsive-web-design'    => ['Responsive Web Design', 'webdesigning'],
        'ecommerce-web-design'     => ['E-commerce Web Design', 'webdesigning'],
        'hindi-website-design'     => ['Hindi Website Design', 'webdesigning'],
        'corporate-website-design' => ['Corporate Website Design', 'webdesigning'],
        'static-website-design'    => ['Static Website Design', 'webdesigning'],
        'custom-web-design'        => ['Custom Web Design', 'webdesigning'],
        'dynamic-website-design'   => ['Dynamic Website Design', 'webdesigning'],
        'landing-page-design'      => ['Landing Page Design', 'webdesigning'],
        'angular-web-design'       => ['Angular Web Design', 'webdesigning'],
        'reactjs-web-design'       => ['ReactJS Web Design', 'webdesigning'],

        // ---------- Mobile App Development ----------
        'android-development'      => ['Android App Development', 'mobileappdevelopment'],
        'ios-development'          => ['iOS App Development', 'mobileappdevelopment'],
        'hybrid-app-development'   => ['Hybrid App Development', 'mobileappdevelopment'],
        'react-native-development' => ['React Native Development', 'mobileappdevelopment'],
        'flutter-development'      => ['Flutter Development', 'mobileappdevelopment'],

        // ---------- Digital Marketing ----------
        'search-engine-optimization' => ['Search Engine Optimization', 'digital-marketing'],
        'local-seo'                  => ['Local SEO', 'digital-marketing'],
        'ppc-services'               => ['PPC Services', 'digital-marketing'],
        'smo-services'               => ['SMO Services', 'digital-marketing'],
        'smm-service'                => ['SMM Services', 'digital-marketing'],
        'orm-services'               => ['ORM Services', 'digital-marketing'],

        // ---------- Branding ----------
        'logo-designing'            => ['Logo Designing', 'branding'],
        'visit-card-designing'      => ['Visiting Card Designing', 'branding'],
        'company-profile-designing' => ['Company Profile Designing', 'branding'],
        'package-designing'         => ['Package Designing', 'branding'],
        '2d-video-explaination'     => ['2D Video Explainer', 'branding'],

        // ---------- Not final yet: Home > Page ----------
        'copywriting'     => ['Copywriting', null],
        'content-writing' => ['Content Writing', null],
        'portfolio'       => ['Portfolio', null],
        'web-portfolio'   => ['Web Portfolio', null],
        'seo-portfolio'   => ['SEO Portfolio', null],
        'smo-portfolio'   => ['SMO Portfolio', null],
        'seo-package'     => ['SEO Package', null],
        'smo-package'     => ['SMO Package', null],
        'startup-package' => ['Startup Package', null],

        // ---------- Company / info pages ----------
        'about'            => ['About Us', null],
        'contact'          => ['Contact Us', null],
        'blog'             => ['Blog', null],
        'case-studies'     => ['Case Studies', null],
        'clients.list'     => ['Our Clients', null],
        'privacy-policy'   => ['Privacy Policy', null],
        'refund-policy'    => ['Refund & Cancellation Policy', null],
        'terms-conditions' => ['Terms & Conditions', null],
        'disclaimer'       => ['Disclaimer', null],
    ];

    /**
     * Trail for a mapped route: [['label' => ..., 'url' => ...], ...], Home first, current page last.
     * Optionally append extra items (e.g. a blog post title under "Blog").
     */
    public static function for(string $routeName, array $append = []): array
    {
        $chain = [];
        $name = $routeName;
        $guard = 0;

        while ($name && isset(self::PAGES[$name]) && $guard++ < 10) {
            [$label, $parent] = self::PAGES[$name];
            array_unshift($chain, ['label' => $label, 'url' => route($name)]);
            $name = $parent;
        }

        if ($chain === [] && $append === []) {
            return [];
        }

        return array_merge([['label' => 'Home', 'url' => route('home')]], $chain, $append);
    }

    /** Trail for the current request, or [] for the homepage / unmapped routes. */
    public static function current(): array
    {
        $name = Route::currentRouteName();

        return $name ? self::for($name) : [];
    }
}
