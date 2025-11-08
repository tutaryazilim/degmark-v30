<?php

namespace Modules\Sitemap\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('sitemap::index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
        $sitemap = Sitemap::create();

        $sitemap->add(Url::create('/')->setLastModificationDate(now())->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS));

        foreach (customPages() as $page) {
            $sitemap->add(Url::create("/page/{$page->slug}")->setLastModificationDate($page?->updated_at ?? now())->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS));
        }

        $sitemap->writeToFile(public_path('sitemap.xml'));

        return back()->with(['message' => 'Sitemap generated!', 'alert-type' => 'success']);
    }
}
