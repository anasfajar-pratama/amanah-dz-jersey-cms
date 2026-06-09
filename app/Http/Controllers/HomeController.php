<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\Certification;
use App\Models\Contact;
use App\Models\HeroSection;
use App\Models\Material;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Statistic;
use App\Models\Testimonial;
use App\Models\TrustPoint;
use App\Models\WebsiteSetting;
use App\Models\CalculatorDiscount;
use Illuminate\Support\Facades\Cache;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;

class HomeController extends Controller
{
    public function index()
    {
        $data = Cache::remember('homepage_data', 1800, function () {
            return [
                'hero'          => HeroSection::getInstance(),
                'certifications' => Certification::active()->get(),
                'about'         => AboutUs::getInstance(),
                'statistics'    => Statistic::active()->get(),
                'services'      => Service::with('features')->active()->get(),
                'materials'     => Material::active()->get(),
                'portfolios'    => Portfolio::active()->get(),
                'testimonials'  => Testimonial::active()->get(),
                'service_areas' => ServiceArea::active()->get()->groupBy('category'),
                'trust_points'  => TrustPoint::active()->get(),
                'contacts'      => Contact::active()->get(),
                'discounts'     => CalculatorDiscount::active()->get(),
            ];
        });

        $settings = Cache::remember('website_settings', 3600, fn () => WebsiteSetting::getInstance());

        // SEO
        SEOMeta::setTitle($settings->meta_title ?? $settings->site_name);
        SEOMeta::setDescription($settings->meta_description ?? '');
        SEOMeta::setCanonical(url('/'));

        OpenGraph::setTitle($settings->meta_title ?? $settings->site_name);
        OpenGraph::setDescription($settings->meta_description ?? '');
        OpenGraph::setUrl(url('/'));
        OpenGraph::setType('website');
        if ($settings->logo) {
            OpenGraph::addImage(asset('storage/' . $settings->logo));
        }

        TwitterCard::setTitle($settings->meta_title ?? $settings->site_name);
        TwitterCard::setDescription($settings->meta_description ?? '');

        JsonLd::setType('Organization');
        JsonLd::addValue('name', $settings->site_name ?? '');
        JsonLd::setUrl(url('/'));
        JsonLd::addValue('contactPoint', [
            '@type'       => 'ContactPoint',
            'telephone'   => $settings->whatsapp_primary,
            'contactType' => 'customer service',
        ]);

        return view('pages.home', $data);
    }
}
