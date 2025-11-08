<?php

namespace Modules\SiteAppearance\app\Http\Controllers;

use App\Enums\ThemeList;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\SiteAppearance\app\Models\SectionSetting;

class SectionSettingController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        checkAdminHasPermissionAndThrowException('appearance.management');
        $sectionSetting = SectionSetting::first();
        $themes = ThemeList::class;
        return view('siteappearance::section-setting.index', compact('sectionSetting','themes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) {
        $sectionSetting = SectionSetting::firstOrCreate([]);
        $status = !$sectionSetting->{$request->section_name};
        $sectionSetting->update([$request->section_name => $status]);

        $notification = __('Updated Successfully');

        return response()->json([
            'success' => true,
            'message' => $notification,
        ]);
    }
}
