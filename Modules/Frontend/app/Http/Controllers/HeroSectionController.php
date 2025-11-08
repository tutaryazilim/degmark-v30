<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Enums\ThemeList;
use App\Enums\RedirectType;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Modules\Frontend\app\Models\Section;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Enums\TranslationModels;
use Modules\Frontend\app\Models\SectionTranslation;
use Modules\Frontend\app\Traits\UpdateSectionTraits;
use Modules\Language\app\Traits\GenerateTranslationTrait;
use Modules\Frontend\app\Http\Requests\HeroSectionUpdateRequest;

class HeroSectionController extends Controller {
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
        $heroSection = Section::getByName('hero_section');
        $themes = ThemeList::class;
        $theme_info = collect($themes::themes())->where('name',DEFAULT_HOMEPAGE)->first();

        return view('frontend::intro-section', compact('languages', 'code', 'heroSection', 'themes', 'theme_info'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HeroSectionUpdateRequest $request) {
        checkAdminHasPermissionAndThrowException('section.management');
        $section = Section::getByName('hero_section');

        // Update global content
        $global_content = $this->updateSectionContent($section?->global_content, $request, ['total_product','total_sold','total_user'], ['image']);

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
