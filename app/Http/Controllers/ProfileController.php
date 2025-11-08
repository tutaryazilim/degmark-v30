<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\View\View;
use App\Enums\RedirectType;
use Illuminate\Http\Request;
use App\Traits\GlobalMailTrait;
use App\Traits\RedirectHelperTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Modules\Location\app\Models\Country;
use Modules\Kyc\app\Models\KycVerification;

class ProfileController extends Controller {
    use RedirectHelperTrait, GlobalMailTrait;
    public function index(): View {
        $countries = Country::select('id')->with(['translation' => function ($query) {
            $query->select('country_id', 'name');
        }])->active()->orderBy('slug')->get();

        return view('frontend.profile.edit', ['user' => userAuth(), 'countries' => $countries]);
    }
    public function update(Request $request): RedirectResponse {
        $user = userAuth();
        $rules = [
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $user->id,
            'designation' => 'required|string|max:255',
            'phone'       => 'required|max:20',
            'gender'      => 'required|in:male,female',
            'country_id'  => 'required|exists:countries,id',
            'state_id'    => 'required|exists:states,id',
            'city_id'     => 'required|exists:cities,id',
            'zip_code'    => 'required|string|max:20',
            'address'     => 'required|string|max:220',
            'about_me'    => 'required|string',
            'my_skill'    => 'required|string',
        ];

        $customMessages = [
            'name.required'        => __('Name is required'),
            'name.string'          => __('Name must be a valid string'),
            'name.max'             => __('Name must not exceed 255 characters'),

            'email.required'       => __('Email is required'),
            'email.email'          => __('Enter a valid email address'),
            'email.unique'         => __('Email already exists'),

            'designation.required' => __('Designation is required'),
            'designation.string'   => __('Designation must be a valid string'),
            'designation.max'      => __('Designation must not exceed 255 characters'),

            'phone.required'       => __('Phone is required'),
            'phone.regex'          => __('Enter a valid phone number'),
            'phone.max'            => __('Phone number must not exceed 20 characters'),

            'gender.required'      => __('Gender is required'),
            'gender.in'            => __('Gender must be either Male or Female'),

            'country_id.required'  => __('Country is required'),
            'country_id.exists'    => __('Selected country is invalid'),

            'state_id.required'    => __('State/Province is required'),
            'state_id.exists'      => __('Selected state is invalid'),

            'city_id.required'     => __('City is required'),
            'city_id.exists'       => __('Selected city is invalid'),

            'zip_code.required'    => __('Zip code is required'),
            'zip_code.string'      => __('Zip code must be a valid string'),
            'zip_code.max'         => __('Zip code must not exceed 20 characters'),

            'address.required'     => __('Address is required'),
            'address.string'       => __('Address must be a valid string'),
            'address.max'          => __('Address must not exceed 220 characters'),

            'about_me.required'    => __('About me section is required'),
            'about_me.string'      => __('About me must be a valid text'),

            'my_skill.required'    => __('Skills section is required'),
            'my_skill.string'      => __('Skills must be a valid text'),
        ];
        $validatedData = $this->validate($request, $rules, $customMessages);

        $old_email = $user->email;
        $user->update($validatedData);

        if ($old_email != $request->email) {
            Auth::guard('web')->logout();
            return to_route('login');
        }

        $notification = __('Your profile updated successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return to_route('account.edit')->with($notification);
    }
    public function updateSocialMedia(Request $request): RedirectResponse {
        $user = userAuth();
        $rules = [
            'facebook'  => 'nullable|url',
            'pinterest' => 'nullable|url',
            'dribbble'  => 'nullable|url',
            'twitter'   => 'nullable|url',
            'linkedIn'  => 'nullable|url',
        ];

        $customMessages = [
            'facebook.url'  => __('Enter a valid Facebook URL'),
            'pinterest.url' => __('Enter a valid Pinterest URL'),
            'dribbble.url'  => __('Enter a valid Dribbble URL'),
            'twitter.url'   => __('Enter a valid Twitter URL'),
            'linkedIn.url'  => __('Enter a valid LinkedIn URL'),
        ];
        $validatedData = $this->validate($request, $rules, $customMessages);

        $user->update($validatedData);

        $notification = __('Your profile updated successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return to_route('account.edit', ['tab' => 'social'])->with($notification);
    }

    public function update_password(Request $request) {
        $rules = [
            'current_password' => 'required',
            'password'         => 'required|min:4|confirmed',
        ];
        $customMessages = [
            'current_password.required' => __('Current password is required'),
            'password.required'         => __('Password is required'),
            'password.min'              => __('Password minimum 4 character'),
            'password.confirmed'        => __('Confirm password does not match'),
        ];
        $this->validate($request, $rules, $customMessages);

        $user = userAuth();
        if (Hash::check($request->current_password, $user->password)) {
            $user->password = Hash::make($request->password);
            $user->save();

            $notification = __('Password change successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];
            return to_route('account.edit', ['tab' => 'password'])->with($notification);

        } else {
            $notification = __('Current password does not match');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return to_route('account.edit', ['tab' => 'password'])->with($notification);
        }
    }

    public function update_image(Request $request) {
        $rules = ['image' => 'required|image|mimes:jpeg,jpg,png,gif,webp,svg|max:512'];
        $customMessages = [
            'image.required' => __('The avatar field is required.'),
            'image.image'    => __('The avatar must be an image.'),
            'image.max'      => __('The avatar may not be greater than 512 kilobytes.'),
        ];
        $this->validate($request, $rules, $customMessages);
        $request->file('image');

        $user = userAuth();

        if ($user && $request->hasFile('image')) {
            $file_name = file_upload($request->image, 'uploads/custom-images/', $user->image ?? '');
            $user->image = $file_name;
            $user->save();
        }

        return $this->redirectWithMessage(RedirectType::UPDATE->value);

    }
    public function submit_kyc_verification(Request $request) {
        $user = userAuth();

        if ($user->kyc_verify) {
            return to_route('account.edit', ['tab' => 'kyc'])->with(['message' => __('Your KYC verification is already approved.'), 'alert-type' => 'error']);
        }

        if ($user->kyc_verification) {
            if ($user->kyc_verification->status == KycVerification::STATUS_PENDING) {
                return to_route('account.edit', ['tab' => 'kyc'])->with(['message' => __('You have already submitted a KYC request. Please wait for admin approval.'), 'alert-type' => 'error']);
            }

            if ($user->kyc_verification->status == KycVerification::STATUS_APPROVED) {
                return to_route('account.edit', ['tab' => 'kyc'])->with(['message' => __('Your KYC verification is already approved.'), 'alert-type' => 'error']);
            }
        }

        $kyc_selfie_image_required = cache()->get('setting')->kyc_selfie_image_required;

        $rules = [
            'document_type' => 'required|string|in:' . implode(',', [KycVerification::NATIONAL_ID, KycVerification::PASSPORT]),
        ];

        $document_number = null;
        $documents = [];

        if ($request->document_type == KycVerification::NATIONAL_ID) {
            $rules += [
                'national_id_number' => 'required|string|max:30',
                'kyc_front_image'    => 'required|image|mimes:jpeg,jpg,png|max:512',
                'kyc_back_image'     => 'required|image|mimes:jpeg,jpg,png|max:512',
            ];
            $document_number = $request->national_id_number;
        }

        if ($request->document_type == KycVerification::PASSPORT) {
            $rules += [
                'passport_number'    => 'required|string|max:30',
                'kyc_passport_image' => 'required|image|mimes:jpeg,jpg,png|max:512',
            ];
            $document_number = $request->passport_number;
        }

        if ($kyc_selfie_image_required) {
            $rules['kyc_selfie_image'] = 'required|image|mimes:jpeg,jpg,png|max:512';
        }
        $customMessages = [
            'document_type.required'      => __('The document type field is required.'),
            'document_type.string'        => __('The document type must be a string.'),
            'document_type.in'            => __('The selected document type is invalid.'),

            'national_id_number.required' => __('The national ID number field is required.'),
            'national_id_number.string'   => __('The national ID number must be a string.'),
            'national_id_number.max'      => __('The national ID number may not be greater than 30 characters.'),

            'passport_number.required'    => __('The passport number field is required.'),
            'passport_number.string'      => __('The passport number must be a string.'),
            'passport_number.max'         => __('The passport number may not be greater than 30 characters.'),

            'kyc_front_image.required'    => __('The front image is required.'),
            'kyc_front_image.image'       => __('The front image must be a valid image file.'),
            'kyc_front_image.mimes'       => __('The front image must be a file of type: jpeg, jpg, png.'),
            'kyc_front_image.max'         => __('The front image may not be greater than 512 kilobytes.'),

            'kyc_back_image.required'     => __('The back image is required.'),
            'kyc_back_image.image'        => __('The back image must be a valid image file.'),
            'kyc_back_image.mimes'        => __('The back image must be a file of type: jpeg, jpg, png.'),
            'kyc_back_image.max'          => __('The back image may not be greater than 512 kilobytes.'),

            'kyc_passport_image.required' => __('The passport image is required.'),
            'kyc_passport_image.image'    => __('The passport image must be a valid image file.'),
            'kyc_passport_image.mimes'    => __('The passport image must be a file of type: jpeg, jpg, png.'),
            'kyc_passport_image.max'      => __('The passport image may not be greater than 512 kilobytes.'),

            'kyc_selfie_image.required'   => __('The selfie image is required.'),
            'kyc_selfie_image.image'      => __('The selfie image must be a valid image file.'),
            'kyc_selfie_image.mimes'      => __('The selfie image must be a file of type: jpeg, jpg, png.'),
            'kyc_selfie_image.max'        => __('The selfie image may not be greater than 512 kilobytes.'),
        ];
        $this->validate($request, $rules, $customMessages);

        $fileFields = [
            'kyc_front_image', 'kyc_back_image', 'kyc_passport_image', 'kyc_selfie_image',
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $documents[$field] = file_upload_storage_folder($request->$field);
            }
        }
        $documents = (object) $documents;

        $kycVerification = $user->kyc_verification;
        if($kycVerification){
            $kycVerification->deleteDocuments();
        }

        $kycVerification = KycVerification::updateOrCreate(
            ['user_id' => $user->id],
            [
                'document_type'   => $request->document_type,
                'document_number' => $document_number,
                'documents'       => $documents,
                'status'          => KycVerification::STATUS_PENDING,
            ]
        );
        try {
            $str_replace = [
                'user'       => $user->name,
                'review_link'  => route('admin.kyc.show',$kycVerification?->id),
            ];
            [$subject, $message] = $this->fetchEmailTemplate('kyc_submission', $str_replace);
            $this->sendMail(cache()->get('setting')->contact_message_receiver_mail, $subject, $message);
        } catch (Exception $e) {
            info($e->getMessage());
        }

        return to_route('account.edit', ['tab' => 'kyc'])->with(['message' => __('KYC verification form submitted. Waiting for admin approval.'), 'alert-type' => 'success']);

    }

    public function destroy(Request $request): RedirectResponse {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
