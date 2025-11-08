<?php

namespace Modules\Testimonial\app\Http\Controllers;

use App\Enums\RedirectType;
use Illuminate\Support\Arr;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Modules\Testimonial\app\Models\Testimonial;
use Modules\Language\app\Traits\GenerateTranslationTrait;
use Modules\Testimonial\app\Http\Requests\TestimonialRequest;

class TestimonialController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait;

    public function index() {
        checkAdminHasPermissionAndThrowException('testimonial.view');
        $testimonials = Testimonial::paginate(10);

        return view('testimonial::index', compact('testimonials'));
    }

    public function create() {
        checkAdminHasPermissionAndThrowException('testimonial.create');

        return view('testimonial::create');
    }

    public function store(TestimonialRequest $request) {
        checkAdminHasPermissionAndThrowException('testimonial.store');

        $testimonial = Testimonial::create($request->validated());

        if ($testimonial && $request->hasFile('image')) {
            $file_name = file_upload($request->image, 'uploads/custom-images/', $testimonial->image);
            $testimonial->image = $file_name;
            $testimonial->save();
        }

        return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.testimonial.index');
    }

    public function edit($id) {
        checkAdminHasPermissionAndThrowException('testimonial.edit');
        $testimonial = Testimonial::findOrFail($id);
        return view('testimonial::edit', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, $id) {
        checkAdminHasPermissionAndThrowException('testimonial.update');

        $testimonial = Testimonial::findOrFail($id);

        $validatedData = $request->validated();

        if ($testimonial && $request->hasFile('image')) {
            $file_name = file_upload($request->image, 'uploads/custom-images/', $testimonial->image);
            $testimonial->image = $file_name;
            $testimonial->save();
        }

        $testimonial->update(Arr::except($validatedData, ['image']));

        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.testimonial.index');
    }

    public function destroy($id) {
        checkAdminHasPermissionAndThrowException('testimonial.delete');

        $testimonial = Testimonial::findOrFail($id);

        if ($testimonial->image) {
            if (File::exists(public_path($testimonial->image))) {
                @unlink(public_path($testimonial->image));
            }
        }
        $testimonial->delete();

        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.testimonial.index');
    }

    public function statusUpdate($id) {
        checkAdminHasPermissionAndThrowException('testimonial.update');
        $testimonial = Testimonial::find($id);
        $status = $testimonial->status == 1 ? 0 : 1;
        $testimonial->update(['status' => $status]);

        $notification = __('Updated Successfully');

        return response()->json([
            'success' => true,
            'message' => $notification,
        ]);
    }
}
