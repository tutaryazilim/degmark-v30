<?php

namespace Modules\PageBuilder\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;
use Modules\PageBuilder\app\Models\ErrorPage;

class ErrorPageController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait;

    public function index() {
        checkAdminHasPermissionAndThrowException('page.view');
        $code = request('code') ?? getSessionLanguage();
        if (!Language::where('code', $code)->exists()) {
            abort(404);
        }
        $page = ErrorPage::first();
        $languages = allLanguages();
        return view('pagebuilder::pages.error-page', compact('page', 'code', 'languages'));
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
            'button_text' => 'required',
        ], [
            'code.required'        => __('Language is required and must be a string.'),
            'code.exists'          => __('The selected language is invalid.'),
            'title.required'       => __('The title is required.'),
            'title.string'         => __('The title must be a string.'),
            'title.max'            => __('The title may not be greater than 255 characters.'),
            'button_text.required' => __('The button text is required.'),
            'button_text.string'   => __('The button text must be a string.'),
            'button_text.max'      => __('The button text may not be greater than 255 characters.'),
        ]);
        $page = ErrorPage::first();

        if (!$page) {
            $page = new ErrorPage();
            $page->save();
        }

        if ($page && !empty($request->image)) {
            $file_name = file_upload($request->image, 'uploads/custom-images/', $page?->image ?? '');
            $page->image = $file_name;
            $page->save();
        }

        $this->updateTranslations($page, $request, $request->only('code', 'title', 'button_text'));

        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.error-page.index', ['code' => $request->code]);
    }
}
