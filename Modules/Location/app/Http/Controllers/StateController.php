<?php

namespace Modules\Location\app\Http\Controllers;

use App\Enums\RedirectType;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\Location\app\Models\State;
use Modules\Location\app\Models\Country;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Enums\TranslationModels;
use Modules\Language\app\Traits\GenerateTranslationTrait;

class StateController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('location.view');

        $query = State::query();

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
            $states = $request->get('par-page') == 'all' ? $query->with('translation')->orderBy('id', $orderBy)->get() : $query->with('translation')->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $states = $query->with('translation')->orderBy('slug', $orderBy)->paginate(10)->withQueryString();
        }

        $code = request('code') ?? getSessionLanguage();
        if (!Language::where('code', $code)->exists()) {
            abort(404);
        }
        $languages = allLanguages();

        $countries = Country::select('id')->active()->get();

        return view('location::state', compact('states', 'languages', 'code', 'countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse {
        checkAdminHasPermissionAndThrowException('location.management');
        $slug = Str::slug($request->name, '-');
        $request->merge(['slug' => $slug]);
        
        $request->validate([
            'status'     => 'nullable',
            'country_id' => 'required|exists:countries,id',
            'code'       => 'required|string|exists:languages,code',
            'name'       => 'required|string|max:255',
            'slug'       => 'required|string|max:255|unique:states,slug',
        ], [
            'country_id.required' => __('The country is required.'),
            'country_id.exists'   => __('The selected country is invalid.'),

            'code.required' => __('Language is required and must be a string.'),
            'code.exists'   => __('The selected language is invalid.'),

            'code.string'   => __('The language code must be a string.'),

            'name.required' => __('Name is required'),
            'name.string'   => __('The name must be a string.'),
            'name.max'      => __('The name may not be greater than 255 characters.'),

            'slug.required' => __('Slug is required and must be a unique string with a maximum length of 255 characters.'),
            'slug.max'      => __('Slug is required and must be a unique string with a maximum length of 255 characters.'),
            'slug.unique'   => __('Slug must be unique.'),

        ]);
        $item = State::create($request->all());

        $this->generateTranslations(
            TranslationModels::State,
            $item,
            'state_id',
            $request,
        );

        return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.state.index', ['code' => $request->code]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse {
        checkAdminHasPermissionAndThrowException('location.management');
        $request->validate([
            'status' => 'nullable',
            'country_id' => 'required|exists:countries,id',
            'code'   => 'required|string|exists:languages,code',
            'name'   => 'required|string|max:255',
        ], [
            'country_id.required' => __('The country is required.'),
            'country_id.exists'   => __('The selected country is invalid.'),
            
            'code.required' => __('Language is required and must be a string.'),
            'code.exists'   => __('The selected language is invalid.'),

            'code.string'   => __('The language code must be a string.'),

            'name.required' => __('Name is required'),
            'name.string'   => __('The name must be a string.'),
            'name.max'      => __('The name may not be greater than 255 characters.'),

        ]);
        $validatedData = $request->all();

        $item = State::findOrFail($id);
        $item->update($validatedData);

        $this->updateTranslations($item, $request, $validatedData);

        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.state.index', ['code' => $request->code]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        checkAdminHasPermissionAndThrowException('location.management');

        $item = State::findOrFail($id);

        if ($item->cities()->exists()) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('Unable to delete as relational data exists!')]);
        }

        $item->translations()->each(function ($translation) {
            $translation->state()->dissociate();
            $translation->delete();
        });

        $item->delete();

        return $this->redirectWithMessage(RedirectType::DELETE->value);
    }
    public function statusUpdate($id) {
        checkAdminHasPermissionAndThrowException('location.management');

        $item = State::find($id);
        $status = $item->status == 1 ? 0 : 1;
        $item->update(['status' => $status]);

        $notification = __('Updated Successfully');

        return response()->json([
            'success' => true,
            'message' => $notification,
        ]);
    }

    public function state_by_country($country_id) {
        $country = Country::with('states')->find($country_id);

        $html = '<option value="" disabled selected>' . __('Select State') . '</option>';
        if (!$country || $country->states->isEmpty()) {
            return response()->json(['html' => $html]);
        }
        foreach ($country->states as $state) {
            $html .= '<option value="' . $state->id . '">' . $state->name . '</option>';
        }
        return response()->json(['html' => $html]);
    }
}
