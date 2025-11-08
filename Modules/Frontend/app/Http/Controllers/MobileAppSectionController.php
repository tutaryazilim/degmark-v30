<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Enums\ThemeList;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\Frontend\app\Models\Section;
use Modules\Frontend\app\Models\SectionTranslation;
use Modules\Frontend\app\Traits\UpdateSectionTraits;
use Modules\GlobalSetting\app\Models\Setting;
use Modules\Language\app\Enums\TranslationModels;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;

class MobileAppSectionController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait, UpdateSectionTraits;

    /**
     * Display a listing of the resource.
     */
    public function index() {
        checkAdminHasPermissionAndThrowException('section.management');
        $code = request('code') ?? getSessionLanguage();
        if (!Language::where('code', $code)->exists()) {
            abort(404);
        }
        $languages = allLanguages();
        $sectionData = Section::getByName('mobile_app_section');
        $themes = ThemeList::class;
        $theme_info = collect($themes::themes())->where('name', DEFAULT_HOMEPAGE)->first();

        return view('frontend::mobile-app-section', compact('languages', 'code', 'sectionData', 'themes', 'theme_info'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) {
        checkAdminHasPermissionAndThrowException('section.management');
        $request->validate(
            [
                'title_one'        => ['required', 'string', 'max:255'],
                'title_two'        => ['required', 'string', 'max:255'],
                'sub_title'        => ['required', 'string', 'max:255'],
                'play_store_link'  => ['nullable', 'string', 'max:255'],
                'app_store_link'   => ['nullable', 'string', 'max:255'],

                'background_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:512'],
                'foreground_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:2048'],
            ],
            [
                'title_one.required'     => __('The title one field is required.'),
                'title_one.string'       => __('The title one must be a string.'),
                'title_one.max'          => __('The title one may not be greater than 255 characters.'),
                'title_two.required'     => __('The title two field is required.'),
                'title_two.string'       => __('The title two must be a string.'),
                'title_two.max'          => __('The title two may not be greater than 255 characters.'),
                'sub_title.required'     => __('The sub title is required'),
                'sub_title.string'       => __('The sub title must be a string'),
                'sub_title.max'          => __('The sub title must not be more than 255 characters'),
                'play_store_link.string' => __('The Play Store link must be a string.'),
                'play_store_link.max'    => __('The Play Store link may not be greater than 255 characters.'),
                'app_store_link.string'  => __('The App Store link must be a string.'),
                'app_store_link.max'     => __('The App Store link may not be greater than 255 characters.'),

                'background_image.image' => __('The background image must be an image.'),
                'background_image.max'   => __('The background image may not be greater than 2048 kilobytes.'),

                'foreground_image.image' => __('The foreground image must be an image.'),
                'foreground_image.max'   => __('The foreground image may not be greater than 2048 kilobytes.'),

            ]
        );

        $section = Section::getByName('mobile_app_section');

        // Update global content
        $global_content = $this->updateSectionContent($section?->global_content, $request, [], ['background_image', 'foreground_image']);

        // Update translated content
        $content = $this->updateSectionContent($section?->content, $request, ['title_one', 'title_two', 'sub_title']);

        $section->update(['global_content' => $global_content]);

        $translation = SectionTranslation::where('section_id', $section->id)->exists();

        if (!$translation) {
            $this->generateTranslations(TranslationModels::Section, $section, 'section_id', $request);
        }

        $this->updateTranslations($section, $request, $request->only('code'), ['content' => $content]);

        Setting::where('key', 'play_store_link')->update(['value' => $request->play_store_link]);
        Setting::where('key', 'app_store_link')->update(['value' => $request->app_store_link]);
        cache()->forget('setting');

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }
}
