<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Enums\ThemeList;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Modules\Frontend\app\Http\Requests\ChooseUsSectionRequest;
use Modules\Frontend\app\Models\Section;
use Modules\Frontend\app\Models\SectionTranslation;
use Modules\Frontend\app\Traits\UpdateSectionTraits;
use Modules\Language\app\Enums\TranslationModels;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;

class WhyChooseUsSectionController extends Controller {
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
        $sectionData = Section::getByName('why_choose_us_section');
        $themes = ThemeList::class;
        $theme_info = collect($themes::themes())->where('name', DEFAULT_HOMEPAGE)->first();

        return view('frontend::why-choose-us-section', compact('languages', 'code', 'sectionData', 'themes', 'theme_info'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChooseUsSectionRequest $request) {
        checkAdminHasPermissionAndThrowException('section.management');
        $section = Section::getByName('why_choose_us_section');

        // Update global content
        $global_content = $this->updateSectionContent($section?->global_content, $request, [], ['background_image', 'item_image_one', 'item_image_two', 'item_image_three']);

        // Update translated content
        $content = $this->updateSectionContent($section?->content, $request, ['title_one', 'title_two', 'item_one_title', 'item_two_title', 'item_three_title']);

        $section->update(['global_content' => $global_content]);

        $translation = SectionTranslation::where('section_id', $section->id)->exists();

        if (!$translation) {
            $this->generateTranslations(TranslationModels::Section, $section, 'section_id', $request);
        }

        $this->updateTranslations($section, $request, $request->only('code'), ['content' => $content]);

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }
}
