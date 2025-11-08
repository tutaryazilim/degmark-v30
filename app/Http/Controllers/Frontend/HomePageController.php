<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ThemeList;
use Illuminate\View\View;
use App\Enums\OrderStatus;
use Modules\Faq\app\Models\Faq;
use Modules\Blog\app\Models\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Modules\OurTeam\app\Models\OurTeam;
use Modules\Product\app\Models\Product;
use Modules\Frontend\app\Models\Section;
use Modules\PageBuilder\app\Models\AboutUsPage;
use Modules\PageBuilder\app\Models\CustomizeablePage;
use Modules\Subscription\app\Models\SubscriptionPlan;
use Modules\GlobalSetting\app\Models\CustomPagination;

class HomePageController extends Controller {
    public function index(): View {
        $pagination = cache()->get('CustomPagination');
        $theme_name = Session::has('demo_theme') ? Session::get('demo_theme') : DEFAULT_HOMEPAGE;

        $sections = Section::whereHas("home", function ($q) use ($theme_name) {
            $q->where('slug', $theme_name);
        })->get();

        $data['hero'] = $sections->where('name', 'hero_section')->first();

        // Common base query with necessary columns and relationships
        $baseProductQuery = Product::select('id', 'user_id', 'product_category_id', 'title', 'slug', 'thumbnail', 'preview_image', 'regular_price')
            ->with(['category:id,slug,name,fee_type,regular_buyer_fee', 'author:id,name'])
            ->approved()
            ->filterByVendor();

        // Fetch Products
        $data['products'] = (clone $baseProductQuery)->featured()->withAvg(['reviews' => fn($query) => $query->active()], 'rating')->withCount([
            'reviews' => fn($query) => $query->active(),
            'order_items'=> function ($query) {
                $query->whereRelation('order','payment_status',OrderStatus::COMPLETED);
            }])->take($pagination?->home_product_list)->get();

        // Fetch Best Selling, Trending, and New Products using the same base query
        $recent_product_per_page = $pagination?->recent_product_list;

        $data['best_selling_products'] = (clone $baseProductQuery)->bestSelling()->take($recent_product_per_page)->get();
        $data['trending_products'] = (clone $baseProductQuery)->trending()->take($recent_product_per_page)->get();
        $data['new_products'] = (clone $baseProductQuery)->latest()->take($recent_product_per_page)->get();

        $data['mobile_app'] = $sections->where('name', 'mobile_app_section')->first();
        $data['why_choose_us'] = $sections->where('name', 'why_choose_us_section')->first();

        $data['special_offer'] = $sections->where('name', 'special_offer_section')->first();

        $data['latest_blogs'] = Blog::select('id', 'admin_id', 'slug', 'image', 'created_at')->with([
            'translation' => function ($query) {
                $query->select('blog_id', 'title');
            },
            'admin'       => function ($query) {
                $query->select('id', 'name');
            },
        ])->whereHas('category', function ($query) {
            $query->active();
        })->active()->homepage()->latest()->take(3)->get();

        if (in_array($theme_name,[ThemeList::MAIN->value,ThemeList::THREE->value])) {
            $data['testimonials'] = testimonials()->take($pagination?->home_testimonial_list);
        }
        if (in_array($theme_name,[ThemeList::TWO->value,ThemeList::THREE->value])) {
            $data['counter_section'] = $sections->where('name', 'counter_section')->first();
        }

        $data['home_category_list'] = $pagination?->home_category_list;

        return view("frontend.home.{$theme_name}.index", $data);
    }
    public function changeTheme(string $theme) {
        if (cache()->get('setting')?->show_all_homepage != 1) {
            abort(404);
        }
        foreach (ThemeList::cases() as $enumTheme) {
            if ($theme == $enumTheme->value) {
                Session::put('demo_theme', $enumTheme->value);
                break;
            }
        }
        return redirect('/');
    }
    public function about() {
        $about_us = AboutUsPage::select('id', 'image')->with('translation:about_us_page_id,title,description')->first();

        $per_page = cache('CustomPagination')?->about_team_list ?? CustomPagination::where('section_name', 'About Team List')->value('item_qty');
        $teams = OurTeam::select('name', 'designation', 'image', 'facebook', 'twitter', 'linkedin', 'instagram')->active()->latest()->paginate($per_page);

        $theme_name = DEFAULT_HOMEPAGE;

        $sections = Section::whereHas("home", function ($q) use ($theme_name) {
            $q->where('slug', $theme_name);
        })->whereIn('name',['why_choose_us_section','mobile_app_section'])->get();

        $why_choose_us = $sections->where('name', 'why_choose_us_section')->first();
        $mobile_app = $sections->where('name', 'mobile_app_section')->first();

        $per_page = cache('CustomPagination')?->about_testimonial_list ?? CustomPagination::where('section_name', 'About Testimonial List')->value('item_qty');
        $testimonials = testimonials()->take($per_page);

        $latest_blogs = Blog::select('id', 'admin_id', 'slug', 'image', 'created_at')->with([
            'translation' => function ($query) {
                $query->select('blog_id', 'title');
            },
            'admin:id,name',
        ])->whereHas('category', function ($query) {
            $query->active();
        })->active()->latest()->take(3)->get();

        return view('frontend.pages.about.index', compact('theme_name','about_us','teams', 'why_choose_us','testimonials', 'mobile_app', 'latest_blogs'));
    }
    public function faq() {
        $faqs = Faq::select('id')->with(['translation' => function ($query) {
            $query->select('faq_id', 'question', 'answer');
        }])->active()->latest()->get();

        return view('frontend.pages.faq', compact('faqs'));
    }
    public function pricing_plan() {
        if(cache()->get('setting')?->commission_type != 'subscription'){
            abort(404);
        }

        $subscription_plans = SubscriptionPlan::orderBy('serial')->active()->paginate(6);
        return view('frontend.pages.pricing_plan', compact('subscription_plans'));
    }
    public function privacyPolicy(): View {
        $customPage = CustomizeablePage::with('translation')->whereSlug('privacy-policy')->whereStatus(true)->first();
        if ($customPage) {
            return view('frontend.pages.custom-page', compact('customPage'));
        }
        abort(404);
    }

    public function termsCondition(): View {
        $customPage = CustomizeablePage::with('translation')->whereSlug('terms-conditions')->whereStatus(true)->first();
        if ($customPage) {
            return view('frontend.pages.custom-page', compact('customPage'));
        }
        abort(404);
    }
    public function customPage($slug): View {
        $customPage = CustomizeablePage::with('translation')->whereStatus(true)->whereSlug($slug)->first();
        if ($customPage) {
            return view('frontend.pages.custom-page', compact('customPage'));
        }
        abort(404);
    }
}
