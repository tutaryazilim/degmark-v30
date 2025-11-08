<?php

namespace Modules\SocialLink\app\Http\Controllers;

use App\Enums\RedirectType;
use Illuminate\Http\Request;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Modules\SocialLink\app\Models\SocialLink;

class SocialLinkController extends Controller {
    use RedirectHelperTrait;
    /**
     * Display a listing of the resource.
     */
    public function index() {
        checkAdminHasPermissionAndThrowException('social.link.management');
        $socialLinks = SocialLink::paginate(5);
        return view('sociallink::index', compact('socialLinks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        checkAdminHasPermissionAndThrowException('social.link.management');
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
        ],[
            'title.required'            => __('The title is required.'),
            'title.string'              => __('The title must be a string.'),
            'title.max'                 => __('The title may not be greater than 255 characters.'),

            'link.required'            => __('The link is required.'),
            'link.string'              => __('The link must be a string.'),
            'link.max'                 => __('The link may not be greater than 255 characters.'),

            'icon.required'            => __('The icon is required.'),
            'icon.string'              => __('The icon must be a string.'),
            'icon.max'                 => __('The icon may not be greater than 255 characters.'),
        ]);

        SocialLink::create($validated);
        cache()->forget('socialLinks');

        return $this->redirectWithMessage(RedirectType::CREATE->value);

    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        checkAdminHasPermissionAndThrowException('social.link.management');
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
        ],[
            'title.required'            => __('The title is required.'),
            'title.string'              => __('The title must be a string.'),
            'title.max'                 => __('The title may not be greater than 255 characters.'),

            'link.required'            => __('The link is required.'),
            'link.string'              => __('The link must be a string.'),
            'link.max'                 => __('The link may not be greater than 255 characters.'),

            'icon.required'            => __('The icon is required.'),
            'icon.string'              => __('The icon must be a string.'),
            'icon.max'                 => __('The icon may not be greater than 255 characters.'),
        ]);

        $socialLink = SocialLink::findOrFail($id);
        $socialLink->update($validated);
        cache()->forget('socialLinks');

        return $this->redirectWithMessage(RedirectType::UPDATE->value);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        checkAdminHasPermissionAndThrowException('social.link.management');
        if (SocialLink::whereKey($id)->delete()) {
            cache()->forget('socialLinks');
        }
        return $this->redirectWithMessage(RedirectType::DELETE->value);
    }

    public function statusUpdate($id) {
        checkAdminHasPermissionAndThrowException('social.link.management');

        $item = SocialLink::find($id);
        $status = $item->status == 1 ? 0 : 1;
        $item->update(['status' => $status]);

        $notification = __('Updated Successfully');

        return response()->json([
            'success' => true,
            'message' => $notification,
        ]);
    }
}
