<?php

namespace Modules\Location\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Language\app\Enums\TranslationModels;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;
use Modules\Location\app\Models\City;
use Modules\Location\app\Models\State;

class CityController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('location.view');

        $query = City::query();

        $query->when($request->filled('keyword'), function ($qa) use ($request) {
            $qa->whereHas('translations', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->keyword . '%');
            });
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 0 ? 'desc' : 'asc';

        if ($request->filled('par-page')) {
            $cities = $request->get('par-page') == 'all' ? $query->with('translation')->orderBy('id', $orderBy)->get() : $query->with('translation')->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $cities = $query->with('translation')->orderBy('slug', $orderBy)->paginate(10)->withQueryString();
        }

        $code = request('code') ?? getSessionLanguage();
        if (!Language::where('code', $code)->exists()) {
            abort(404);
        }
        $languages = allLanguages();

        $states = State::select('id')->active()->get();

        return view('location::city', compact('cities', 'languages', 'code', 'states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse {
        checkAdminHasPermissionAndThrowException('location.management');
        $slug = Str::slug($request->name, '-');
        $request->merge(['slug' => $slug]);

        $request->validate([
            'status'   => 'nullable',
            'state_id' => 'required|exists:states,id',
            'code'     => 'required|string|exists:languages,code',
            'name'     => 'required|string|max:255',
            'slug'     => 'required|string|max:255|unique:cities,slug',
        ], [
            'state_id.required' => __('The state is required.'),
            'state_id.exists'   => __('The selected state is invalid.'),

            'code.required'     => __('Language is required and must be a string.'),
            'code.exists'       => __('The selected language is invalid.'),

            'code.string'       => __('The language code must be a string.'),

            'name.required'     => __('Name is required'),
            'name.string'       => __('The name must be a string.'),
            'name.max'          => __('The name may not be greater than 255 characters.'),

            'slug.required'     => __('Slug is required and must be a unique string with a maximum length of 255 characters.'),
            'slug.max'          => __('Slug is required and must be a unique string with a maximum length of 255 characters.'),
            'slug.unique'       => __('Slug must be unique.'),

        ]);
        $item = City::create($request->all());

        $this->generateTranslations(
            TranslationModels::City,
            $item,
            'city_id',
            $request,
        );

        return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.city.index', ['code' => $request->code]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse {
        checkAdminHasPermissionAndThrowException('location.management');
        $request->validate([
            'status'   => 'nullable',
            'state_id' => 'required|exists:cities,id',
            'code'     => 'required|string|exists:languages,code',
            'name'     => 'required|string|max:255',
        ], [
            'state_id.required' => __('The state is required.'),
            'state_id.exists'   => __('The selected state is invalid.'),

            'code.required'     => __('Language is required and must be a string.'),
            'code.exists'       => __('The selected language is invalid.'),

            'code.string'       => __('The language code must be a string.'),

            'name.required'     => __('Name is required'),
            'name.string'       => __('The name must be a string.'),
            'name.max'          => __('The name may not be greater than 255 characters.'),

        ]);
        $validatedData = $request->all();

        $item = City::findOrFail($id);
        $item->update($validatedData);

        $this->updateTranslations($item, $request, $validatedData);

        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.city.index', ['code' => $request->code]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        checkAdminHasPermissionAndThrowException('location.management');

        $item = City::findOrFail($id);

        $item->translations()->each(function ($translation) {
            $translation->city()->dissociate();
            $translation->delete();
        });

        $item->delete();

        return $this->redirectWithMessage(RedirectType::DELETE->value);
    }
    public function statusUpdate($id) {
        checkAdminHasPermissionAndThrowException('location.management');

        $item = City::find($id);
        $status = $item->status == 1 ? 0 : 1;
        $item->update(['status' => $status]);

        $notification = __('Updated Successfully');

        return response()->json([
            'success' => true,
            'message' => $notification,
        ]);
    }
    public function city_by_state($state_id) {
        $state = State::with('cities')->find($state_id);

        $html = '<option value="" disabled selected>' . __('Select City') . '</option>';
        if (!$state || $state->cities->isEmpty()) {
            return response()->json(['html' => $html]);
        }
        foreach ($state->cities as $city) {
            $html .= '<option value="' . $city->id . '">' . $city->name . '</option>';
        }
        return response()->json(['html' => $html]);
    }
}
