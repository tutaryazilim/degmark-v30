<?php

namespace Modules\Kyc\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\GlobalMailTrait;
use App\Traits\RedirectHelperTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\GlobalSetting\app\Models\Setting;
use Modules\Kyc\app\Models\KycVerification;

class KycController extends Controller {
    use RedirectHelperTrait, GlobalMailTrait;
    public function index() {
        checkAdminHasPermissionAndThrowException('kyc.management');
        return view('kyc::index');
    }

    public function update(Request $request) {
        checkAdminHasPermissionAndThrowException('kyc.management');
        $setting = cache()->get('setting');

        $validated = $request->validate([
            'kyc_front_image'           => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
            'kyc_back_image'            => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
            'kyc_passport_image'        => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
            'kyc_selfie_image'          => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,svg|max:2048',
            'kyc_status'                => 'required|in:1,0',
            'kyc_required'              => 'required|in:1,0',
            'kyc_selfie_image_required' => 'required|in:1,0',
        ], [
            'kyc_front_image.image'              => __('The KYC front image must be a valid image file.'),
            'kyc_front_image.mimes'              => __('The KYC front image must be in JPEG, JPG, PNG, GIF, WEBP, or SVG format.'),
            'kyc_front_image.max'                => __('The KYC front image must not exceed 2MB.'),

            'kyc_back_image.image'               => __('The KYC back image must be a valid image file.'),
            'kyc_back_image.mimes'               => __('The KYC back image must be in JPEG, JPG, PNG, GIF, WEBP, or SVG format.'),
            'kyc_back_image.max'                 => __('The KYC back image must not exceed 2MB.'),

            'kyc_passport_image.image'           => __('The KYC passport image must be a valid image file.'),
            'kyc_passport_image.mimes'           => __('The KYC passport image must be in JPEG, JPG, PNG, GIF, WEBP, or SVG format.'),
            'kyc_passport_image.max'             => __('The KYC passport image must not exceed 2MB.'),

            'kyc_selfie_image.image'             => __('The KYC selfie image must be a valid image file.'),
            'kyc_selfie_image.mimes'             => __('The KYC selfie image must be in JPEG, JPG, PNG, GIF, WEBP, or SVG format.'),
            'kyc_selfie_image.max'               => __('The KYC selfie image must not exceed 2MB.'),

            'kyc_status.required'                => __('KYC status is required.'),
            'kyc_status.in'                      => __('Invalid KYC status selected.'),

            'kyc_required.required'              => __('KYC requirement status is required.'),
            'kyc_required.in'                    => __('Invalid KYC requirement type.'),

            'kyc_selfie_image_required.required' => __('KYC selfie image requirement is required.'),
            'kyc_selfie_image_required.in'       => __('Invalid KYC selfie image requirement type.'),
        ]);

        foreach ($validated as $key => $value) {
            if ($request->file($key)) {
                $file_name = file_upload($request->file($key), 'uploads/custom-images/', $setting?->$key);
                Setting::where('key', $key)->update(['value' => $file_name]);
            } else {
                Setting::where('key', $key)->update(['value' => $value]);
            }
        }

        Cache::forget('setting');

        $notification = __('Update Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }
    public function verification_requests(Request $request) {
        checkAdminHasPermissionAndThrowException('kyc.management');

        $query = KycVerification::query();

        $query->when($request->filled('keyword'), function ($qa) {
            $searchTerm = '%' . request('keyword') . '%';
            $qa->where('id', 'like', $searchTerm)
                ->OrWhere('user_id', 'like', $searchTerm)
                ->OrWhere('document_type', 'like', $searchTerm)
                ->OrWhere('document_number', 'like', $searchTerm);
        });

        $query->when($request->filled('user'), function ($q) use ($request) {
            $q->where('user_id', $request->user);
        });
        $query->when($request->filled('document_type'), function ($q) use ($request) {
            $q->where('document_type', $request->document_type);
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $filteredKycVerifications = $query->get();

        $counters['pending'] = $filteredKycVerifications->where('status', KycVerification::STATUS_PENDING)->count();
        $counters['approved'] = $filteredKycVerifications->where('status', KycVerification::STATUS_APPROVED)->count();
        $counters['rejected'] = $filteredKycVerifications->where('status', KycVerification::STATUS_REJECTED)->count();

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $kycVerifications = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $kycVerifications = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        

        return view('kyc::requests', compact('kycVerifications', 'counters'));
    }
    public function show_verification_requests($id) {
        checkAdminHasPermissionAndThrowException('kyc.management');
        $kycVerification = KycVerification::findOrFail($id);
        return view('kyc::show', compact('kycVerification'));
    }
    public function destroy($id) {
        checkAdminHasPermissionAndThrowException('kyc.management');

        $kycVerification = KycVerification::findOrFail($id);
        $kycVerification->deleteDocuments();
        $kycVerification->delete();

        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.kyc.requests');
    }

    public function statusUpdate(Request $request, $id) {
        checkAdminHasPermissionAndThrowException('kyc.management');
        $verification = KycVerification::findOrFail($id);

        $rules = [
            'status' => ['required', 'integer', 'min:2', 'max:3'],
        ];

        if ($request->status == KycVerification::STATUS_REJECTED) {
            $rules['reason'] = 'required|string|max:255';
        } else {
            $rules['reason'] = 'nullable|string|max:255';
        }

        $messages = [
            'reason.required' => __('Please provide a reason.'),
            'reason.string'   => __('The reason for must be a valid string.'),
            'reason.max'      => __('The reason for cannot exceed 255 characters.'),

            'status.required' => __('Status is required.'),
            'status.integer'  => __('Status must be a valid number.'),
            'status.min'      => __('Invalid status value.'),
            'status.max'      => __('Invalid status value.'),
        ];

        $request->validate($rules, $messages);

        $status = $request->status;
        $reason = $request->reason ?? null;

        switch ($request->status) {
        case KycVerification::STATUS_REJECTED:
            $verification->update([
                'status' => $status,
                'rejection_reason' => $reason,
            ]);

            $str_replace = [
                'user'             => $verification->user->name,
                'rejection_reason' => $reason,
            ];

            [$subject, $message] = $this->fetchEmailTemplate('kyc_rejection', $str_replace);
            break;
        case KycVerification::STATUS_APPROVED:
            $verification->update([
                'status' => $status,
                'rejection_reason' => $reason,
            ]);

            $verification->user->update(['kyc_verify'=>true]);
            $str_replace = [
                'user' => $verification->user->name,
            ];
            [$subject, $message] = $this->fetchEmailTemplate('kyc_approved', $str_replace);
            break;
        default:
            info('Invalid product status for email: ' . $status);
            break;
        }
        try {
            $this->sendMail($verification->user->email, $subject, $message);
        } catch (Exception $e) {
            info('Error sending email: ' . $e->getMessage());
        }
        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.kyc.requests');
    }

}
