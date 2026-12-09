<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CmsRecord;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FrontController extends Controller
{
    public function home(): View
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $portfolios = Portfolio::with('service:id,name')->where('is_active', true)->latest('completed_at')->limit(4)->get();
        $testimonials = Testimonial::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->limit(4)->get();
        $teams = CmsRecord::where('module', 'teams')->where('status', 'published')->orderBy('sort_order')->limit(4)->get();
        $blogs = CmsRecord::where('module', 'blog')->where('status', 'published')->orderBy('sort_order')->limit(4)->get();

        return view('front.home', compact('services', 'portfolios', 'testimonials', 'teams', 'blogs'));
    }

    public function catalog(): View
    {
        return view('front.catalog');
    }

    public function productDetail(string $slug): View
    {
        $product = Product::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('front.product-detail', compact('product'));
    }

    public function services(): View
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $portfolios = Portfolio::with('service:id,name')->where('is_active', true)->latest('completed_at')->get();

        return view('front.services', compact('services', 'portfolios'));
    }

    public function serviceDetail(string $slug): View
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('front.service-detail', compact('service'));
    }

    public function teams(): View
    {
        $teams = CmsRecord::where('module', 'teams')->where('status', 'published')->orderBy('sort_order')->get();

        return view('front.teams', compact('teams'));
    }

    public function careers(): View
    {
        $careers = CmsRecord::where('module', 'careers')->where('status', 'published')->orderBy('sort_order')->get();

        return view('front.careers', compact('careers'));
    }

    public function blog(): View
    {
        $posts = CmsRecord::where('module', 'blog')->where('status', 'published')->orderBy('sort_order')->paginate(9);

        return view('front.blog', compact('posts'));
    }

    public function blogDetail(string $slug): View
    {
        $post = CmsRecord::where('module', 'blog')->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $recent = CmsRecord::where('module', 'blog')->where('status', 'published')->where('id', '!=', $post->id)->limit(4)->get();

        return view('front.blog-detail', compact('post', 'recent'));
    }

    public function testimonials(): View
    {
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();

        return view('front.testimonials', compact('testimonials'));
    }

    public function faqs(): View
    {
        $faqs = CmsRecord::where('module', 'faqs')->where('status', 'published')->orderBy('sort_order')->get();

        return view('front.faqs', compact('faqs'));
    }

    public function page(string $slug): View
    {
        $page = CmsRecord::where('module', 'pages')->where('slug', $slug)->where('status', 'published')->firstOrFail();

        return view('front.page', compact('page'));
    }

    public function consultation(): View
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'pillar']);

        return view('front.consultation', compact('services'));
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:180']]);

        CmsRecord::updateOrCreate(
            ['module' => 'newsletters', 'title' => strtolower($data['email'])],
            [
                'slug' => Str::slug($data['email']),
                'subtitle' => 'Subscribed via Website',
                'status' => 'published',
            ]
        );

        return back()->with('newsletter_success', 'Thank you! Your email has been subscribed to our newsletter.');
    }
}
