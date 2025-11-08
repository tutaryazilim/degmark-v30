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
use Modules\Language\app\Enums\TranslationModels;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;

class SubscriptionBoxSectionController extends Controller {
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
        $sectionData = Section::getByName('subscription_box_section');
        $themes = ThemeList::class;
        $theme_info = collect($themes::themes())->where('name', DEFAULT_HOMEPAGE)->first();

        return view('frontend::subscription-box-section', compact('languages', 'code', 'sectionData', 'themes', 'theme_info'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) {
        checkAdminHasPermissionAndThrowException('section.management');
        $request->validate(
            [
                'title'            => ['required', 'string', 'max:255'],
                'sub_title'        => ['required', 'string', 'max:255'],
                'background_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp,svg', 'max:512'],
            ],
            [
                'title.required'         => __('The title is required'),
                'title.string'           => __('The title must be a string'),
                'title.max'              => __('The title must not be more than 255 characters'),

                'sub_title.required'     => __('The sub title is required'),
                'sub_title.string'       => __('The sub title must be a string'),
                'sub_title.max'          => __('The sub title must not be more than 255 characters'),

                'background_image.image' => __('The background image must be an image.'),
                'background_image.max'   => __('The background image may not be greater than 2048 kilobytes.'),

            ]
        );

        $section = Section::getByName('subscription_box_section');

        // Update global content
        $global_content = $this->updateSectionContent($section?->global_content, $request, [], ['background_image']);

        // Update translated content
        $content = $this->updateSectionContent($section?->content, $request, ['title', 'sub_title']);

        $section->update(['global_content' => $global_content]);

        $translation = SectionTranslation::where('section_id', $section->id)->exists();

        if (!$translation) {
            $this->generateTranslations(TranslationModels::Section, $section, 'section_id', $request);
        }

        $this->updateTranslations($section, $request, $request->only('code'), ['content' => $content]);

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }
}
