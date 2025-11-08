<?php

namespace Modules\PageBuilder\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;
use Modules\PageBuilder\app\Models\AboutUsPage;

class AboutUsPageController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait;

    public function index() {
        checkAdminHasPermissionAndThrowException('page.view');
        $code = request('code') ?? getSessionLanguage();
        if (!Language::where('code', $code)->exists()) {
            abort(404);
        }
        $about_us = AboutUsPage::first();
        $languages = allLanguages();
        return view('pagebuilder::pages.about-us', compact('about_us', 'code', 'languages'));
    }

    public function update(Request $request) {
        checkAdminHasPermissionAndThrowException('page.update');
        if (!$request->filled('code')) {
            $notification = __('Language not found!');
            $notification = ['message' => $notification, 'alert-type' => 'error'];

            return redirect()->back()->with($notification);
        }
        $request->validate([
            'code'        => 'required|exists:languages,code',
            'image'       => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
            'title'       => 'required|string|max:255',
            'description' => 'required',
        ], [
            'code.required'        => __('Language is required and must be a string.'),
            'code.exists'          => __('The selected language is invalid.'),
            'title.required'       => __('The title is required.'),
            'title.string'         => __('The title must be a string.'),
            'title.max'            => __('The title may not be greater than 255 characters.'),

            'description.required' => __('Description is required.'),
        ]);
        $aboutUs = AboutUsPage::first();

        if (!$aboutUs) {
            $aboutUs = new AboutUsPage();
            $aboutUs->save();
        }

        if ($aboutUs && !empty($request->image)) {
            $file_name = file_upload($request->image, 'uploads/custom-images/', $aboutUs?->image ?? '');
            $aboutUs->image = $file_name;
            $aboutUs->save();
        }

        $this->updateTranslations($aboutUs, $request, $request->only('code', 'title', 'description'));

        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.about-us.index', ['code' => $request->code]);
    }
}
