<?php

namespace Modules\PageBuilder\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;
use Modules\PageBuilder\app\Models\BecomeAuthorPage;

class BecomeAuthorPageController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait;

    public function index() {
        checkAdminHasPermissionAndThrowException('page.view');
        $code = request('code') ?? getSessionLanguage();
        if (!Language::where('code', $code)->exists()) {
            abort(404);
        }
        $page = BecomeAuthorPage::first();
        $languages = allLanguages();
        return view('pagebuilder::pages.become-author', compact('page', 'code', 'languages'));
    }

    public function update(Request $request) {
        checkAdminHasPermissionAndThrowException('page.update');
        if (!$request->filled('code')) {
            $notification = __('Language not found!');
            $notification = ['message' => $notification, 'alert-type' => 'error'];

            return redirect()->back()->with($notification);
        }
        $request->validate([
            'code'             => 'required|exists:languages,code',
            'image'            => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
            'item_one_image'   => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:512',
            'item_two_image'   => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:512',
            'item_three_image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:512',
            'item_four_image'  => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:512',
            'item_one_title'   => 'required|string|max:255',
            'item_two_title'   => 'required|string|max:255',
            'item_three_title' => 'required|string|max:255',
            'item_four_title'  => 'required|string|max:255',
            'top_title'        => 'required|string|max:255',
            'title'            => 'required|string|max:255',
            'description'      => 'required',
        ], [
            'code.required'             => __('Language is required and must be a string.'),
            'code.exists'               => __('The selected language is invalid.'),
            'top_title.required'        => __('The top title is required.'),
            'top_title.string'          => __('The top title must be a string.'),
            'top_title.max'             => __('The top title may not be greater than 255 characters.'),
            'title.required'            => __('The title is required.'),
            'title.string'              => __('The title must be a string.'),
            'title.max'                 => __('The title may not be greater than 255 characters.'),
            'description.required'      => __('Description is required.'),

            'item_one_title.required'   => __('The item one title is required.'),
            'item_one_title.string'     => __('The item one title must be a string.'),
            'item_one_title.max'        => __('The item one title may not be greater than 255 characters.'),

            'item_two_title.required'   => __('The item two title is required.'),
            'item_two_title.string'     => __('The item two title must be a string.'),
            'item_two_title.max'        => __('The item two title may not be greater than 255 characters.'),

            'item_three_title.required' => __('The item three title is required.'),
            'item_three_title.string'   => __('The item three title must be a string.'),
            'item_three_title.max'      => __('The item three title may not be greater than 255 characters.'),

            'item_four_title.required'  => __('The item four title is required.'),
            'item_four_title.string'    => __('The item four title must be a string.'),
            'item_four_title.max'       => __('The item four title may not be greater than 255 characters.'),
        ]);
        $page = BecomeAuthorPage::first();

        if (!$page) {
            $page = new BecomeAuthorPage();
            $page->save();
        }

        if ($page && !empty($request->item_one_image)) {
            $file_name = file_upload($request->item_one_image, 'uploads/custom-images/', $page?->item_one_image ?? '');
            $page->item_one_image = $file_name;
            $page->save();
        }
        if ($page && !empty($request->item_two_image)) {
            $file_name = file_upload($request->item_two_image, 'uploads/custom-images/', $page?->item_two_image ?? '');
            $page->item_two_image = $file_name;
            $page->save();
        }
        if ($page && !empty($request->item_three_image)) {
            $file_name = file_upload($request->item_three_image, 'uploads/custom-images/', $page?->item_three_image ?? '');
            $page->item_three_image = $file_name;
            $page->save();
        }
        if ($page && !empty($request->item_four_image)) {
            $file_name = file_upload($request->item_four_image, 'uploads/custom-images/', $page?->item_four_image ?? '');
            $page->item_four_image = $file_name;
            $page->save();
        }
        if ($page && !empty($request->image)) {
            $file_name = file_upload($request->image, 'uploads/custom-images/', $page?->image ?? '');
            $page->image = $file_name;
            $page->save();
        }

        $this->updateTranslations($page, $request, $request->only('code', 'item_one_title', 'item_two_title', 'item_three_title', 'item_four_title', 'top_title', 'title', 'description'));

        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.become-author.index', ['code' => $request->code]);
    }
}
