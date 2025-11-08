<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\Frontend\app\Models\ContactSection;
use Modules\GlobalSetting\app\Models\Setting;

class GlobalSectionController extends Controller {
    use RedirectHelperTrait;

    private $cache_setting;
    public function __construct() {
        $this->cache_setting = cache()->get('setting');

        $this->middleware(function ($request, $next) {
            checkAdminHasPermissionAndThrowException('section.management');
            return $next($request);
        });
    }

    public function contactSection() {
        $contact = ContactSection::first();
        return view('frontend::contact-section', compact('contact'));
    }
    public function contactSectionUpdate(Request $request) {
        $validated = $request->validate([
            'address'   => ['nullable', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:255'],
            'phone_two' => ['nullable', 'string', 'max:255'],
            'email'     => ['nullable', 'string', 'email', 'max:255'],
            'email_two' => ['nullable', 'string', 'email', 'max:255'],
            'map'       => ['nullable', 'string'],
        ]);
        ContactSection::updateOrCreate(
            ['id' => 1],
            [
                'address'   => $validated['address'],
                'phone'     => $validated['phone'],
                'phone_two' => $validated['phone_two'],
                'email'     => $validated['email'],
                'email_two' => $validated['email_two'],
                'map'       => 'https://' . $validated['map'],
            ]
        );
        cache()->forget('contact_section');

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }

    public function footerSection() {
        return view('frontend::footer-section');
    }

    public function footerSectionUpdate(Request $request) {
        $request->validate([
            'copyright_text'        => 'required',
            'footer_payment_image'  => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
            'footer_community_link' => 'required',
        ], [
            'copyright_text.required'        => __('Copyright Text is required'),
            'footer_community_link.required' => __('Community link is required'),
            'footer_payment_image.image'     => __('The image must be an image.'),
            'footer_payment_image.max'       => __('The image may not be greater than 2048 kilobytes.'),
        ]);
        if ($request->file('footer_payment_image')) {
            $file_name = file_upload($request->footer_payment_image, 'uploads/custom-images/', $this->cache_setting?->footer_payment_image);
            Setting::where('key', 'footer_payment_image')->update(['value' => $file_name]);
        }
        Setting::where('key', 'copyright_text')->update(['value' => $request->copyright_text]);
        Setting::where('key', 'footer_community_link')->update(['value' => $request->footer_community_link]);

        cache()->forget('setting');

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }
    public function adsSection() {
        return view('frontend::ads-section');
    }

    public function adsSectionUpdate(Request $request) {
        $request->validate([
            'ads_status' => 'required|in:1,0',
            'ads_link' => 'required|string|max:255',
            'ads_image'  => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
        ], [
            'ads_status.required' => __('Status is required'),
            'ads_status.in'       => __('Status type is invalid'),
            'ads_link.required'            => __('The title is required.'),
            'ads_link.string'              => __('The title must be a string.'),
            'ads_link.max'                 => __('The title may not be greater than 255 characters.'),
            'ads_image.image'     => __('The image must be an image.'),
            'ads_image.max'       => __('The image may not be greater than 2048 kilobytes.'),
        ]);
        Setting::where('key', 'ads_status')->update(['value' => $request->ads_status]);
        Setting::where('key', 'ads_link')->update(['value' => $request->ads_link]);
        if ($request->file('ads_image')) {
            $file_name = file_upload($request->ads_image, 'uploads/custom-images/', $this->cache_setting?->ads_image);
            Setting::where('key', 'ads_image')->update(['value' => $file_name]);
        }

        cache()->forget('setting');

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }
}
