<?php

namespace Modules\Customer\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MailSenderService;
use App\Traits\GetGlobalInformationTrait;
use App\Traits\GlobalMailTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Customer\app\Models\BannedHistory;
use Modules\Location\app\Models\Country;

class CustomerController extends Controller {
    use GetGlobalInformationTrait, GlobalMailTrait;

    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('customer.view');

        $query = User::query();
        $query->notAdminUser();

        $query->when($request->filled('keyword'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%')
                ->orWhere('phone', 'like', '%' . $request->keyword . '%')
                ->orWhere('address', 'like', '%' . $request->keyword . '%');
        });

        $query->when($request->filled('verified'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->verified == 1) {
                    $query->whereNotNull('email_verified_at');
                } elseif ($request->verified == 0) {
                    $query->whereNull('email_verified_at');
                }
            });
        });

        $query->when($request->filled('banned'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->banned == 1) {
                    $query->where('is_banned', 'yes');
                } elseif ($request->banned == 0) {
                    $query->where('is_banned', 'no');
                }
            });
        });
        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $users = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $users = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        $title = __('All Users');

        return view('customer::all_customer')->with([
            'users' => $users,
            'title' => $title,
        ]);
    }
    public function author_users(Request $request) {
        checkAdminHasPermissionAndThrowException('customer.view');

        $query = User::query();
        $query->onlyAuthor();

        $query->when($request->filled('keyword'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%')
                ->orWhere('phone', 'like', '%' . $request->keyword . '%')
                ->orWhere('address', 'like', '%' . $request->keyword . '%');
        });

        $query->when($request->filled('verified'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->verified == 1) {
                    $query->whereNotNull('email_verified_at');
                } elseif ($request->verified == 0) {
                    $query->whereNull('email_verified_at');
                }
            });
        });

        $query->when($request->filled('banned'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->banned == 1) {
                    $query->where('is_banned', 'yes');
                } elseif ($request->banned == 0) {
                    $query->where('is_banned', 'no');
                }
            });
        });
        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $users = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $users = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        $title = __('Authors');

        return view('customer::all_customer')->with([
            'users' => $users,
            'title' => $title,
        ]);
    }
    public function admin_author_profile(Request $request) {
        checkAdminHasPermissionAndThrowException('customer.view');

        $query = User::query();
        $query->adminUser();

        $query->when($request->filled('keyword'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%')
                ->orWhere('phone', 'like', '%' . $request->keyword . '%')
                ->orWhere('address', 'like', '%' . $request->keyword . '%');
        });

        $query->when($request->filled('verified'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->verified == 1) {
                    $query->whereNotNull('email_verified_at');
                } elseif ($request->verified == 0) {
                    $query->whereNull('email_verified_at');
                }
            });
        });

        $query->when($request->filled('banned'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->banned == 1) {
                    $query->where('is_banned', 'yes');
                } elseif ($request->banned == 0) {
                    $query->where('is_banned', 'no');
                }
            });
        });
        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $users = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $users = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        $title = __('Admin Author Profile');

        return view('customer::all_customer')->with([
            'users' => $users,
            'title' => $title,
        ]);
    }

    public function active_customer(Request $request) {
        checkAdminHasPermissionAndThrowException('customer.view');

        $query = User::query();
        $query->where(['status' => 'active', 'is_banned' => 'no'])->where('email_verified_at', '!=', null);

        $query->when($request->filled('keyword'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%')
                ->orWhere('phone', 'like', '%' . $request->keyword . '%')
                ->orWhere('address', 'like', '%' . $request->keyword . '%');
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $users = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $users = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        return view('customer::active_customer')->with([
            'users' => $users,
        ]);
    }

    public function non_verified_customers(Request $request) {
        checkAdminHasPermissionAndThrowException('customer.view');

        $query = User::query();
        $query->where('email_verified_at', null);

        $query->when($request->filled('keyword'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%')
                ->orWhere('phone', 'like', '%' . $request->keyword . '%')
                ->orWhere('address', 'like', '%' . $request->keyword . '%');
        });
        $query->when($request->filled('banned'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->banned == 1) {
                    $query->where('is_banned', 'yes');
                } elseif ($request->banned == 0) {
                    $query->where('is_banned', 'no');
                }
            });
        });
        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $users = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $users = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        return view('customer::non_verified_customer')->with([
            'users' => $users,
        ]);
    }

    public function banned_customers(Request $request) {
        checkAdminHasPermissionAndThrowException('customer.view');

        $query = User::query();
        $query->where('is_banned', 'yes');

        $query->when($request->filled('keyword'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%')
                ->orWhere('phone', 'like', '%' . $request->keyword . '%')
                ->orWhere('address', 'like', '%' . $request->keyword . '%');
        });

        $query->when($request->filled('verified'), function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                if ($request->verified == 1) {
                    $query->whereNotNull('email_verified_at');
                } elseif ($request->verified == 0) {
                    $query->whereNull('email_verified_at');
                }
            });
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $users = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $users = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        return view('customer::banned_customer')->with([
            'users' => $users,
        ]);
    }

    public function show($id) {
        checkAdminHasPermissionAndThrowException('customer.view');

        $user = User::findOrFail($id);

        $banned_histories = BannedHistory::where('user_id', $id)->orderBy('id', 'desc')->get();

        $countries = Country::select('id')->with(['translation' => function ($query) {
            $query->select('country_id', 'name');
        }])->active()->orderBy('slug')->get();

        return view('customer::customer_show')->with([
            'user'             => $user,
            'banned_histories' => $banned_histories,
            'countries'        => $countries,
        ]);
    }

    public function update(Request $request, $id) {
        checkAdminHasPermissionAndThrowException('customer.update');
        $rules = [
            'name'        => 'required|string|max:255',
            'username'    => 'required|string|max:255|unique:users,username,' . $id,
            'email'       => 'required|email|unique:users,email,' . $id,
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
            'is_author'   => 'required',
            'kyc_verify'  => 'required',
        ];

        $customMessages = [
            'name.required'        => __('Name is required'),
            'name.string'          => __('Name must be a valid string'),
            'name.max'             => __('Name must not exceed 255 characters'),

            'username.required'    => __('Username is required'),
            'username.string'      => __('Username must be a valid string'),
            'username.max'         => __('Username must not exceed 255 characters'),
            'username.unique'      => __('Username already exists'),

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
        $validatedData = $request->validate($rules, $customMessages);

        User::findOrFail($id)->update($validatedData);

        $notification = __('Updated Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function password_change(Request $request, $id) {
        checkAdminHasPermissionAndThrowException('customer.update');

        $rules = [
            'password' => 'required|min:4|confirmed',
        ];
        $customMessages = [
            'password.required'  => __('Password is required'),
            'password.min'       => __('Password minimum 4 character'),
            'password.confirmed' => __('Confirm password does not match'),
        ];
        $this->validate($request, $rules, $customMessages);

        $user = User::findOrFail($id);

        $user->password = Hash::make($request->password);
        $user->save();

        $notification = __('Password change successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function send_banned_request(Request $request, $id) {
        checkAdminHasPermissionAndThrowException('customer.update');

        $rules = [
            'subject'     => 'required|max:255',
            'description' => 'required',
        ];
        $customMessages = [
            'subject.required'     => __('Subject is required'),
            'description.required' => __('Description is required'),
        ];

        $this->validate($request, $rules, $customMessages);

        try {
            DB::beginTransaction();
            $user = User::findOrFail($id);
            if ($user->is_banned == 'yes') {
                $user->is_banned = 'no';
                $user->save();

                $banned = new BannedHistory();
                $banned->user_id = $id;
                $banned->subject = $request->subject;
                $banned->reasone = 'for_unbanned';
                $banned->description = $request->description;
                $banned->save();
            } else {
                $user->is_banned = 'yes';
                $user->save();

                $banned = new BannedHistory();
                $banned->user_id = $id;
                $banned->subject = $request->subject;
                $banned->reasone = 'for_banned';
                $banned->description = $request->description;
                $banned->save();
            }
            //Mail send
            $this->sendMail($user->email, $request->subject, $request->description);
            DB::commit();
            $notification = __('Banned request successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return redirect()->back()->with($notification);
        } catch (\Exception $e) {
            DB::rollBack();
            info($e->getMessage());
            return $this->handleMailException($e);
        }

    }

    public function send_verify_request(Request $request, $id) {

        $user = User::findOrFail($id);
        $user->verification_token = Str::random(100);
        $user->save();

        try {
            (new MailSenderService)->sendVerifyMailSingleUser($user);
        } catch (\Exception $e) {
            info($e->getMessage());
            return $this->handleMailException($e);
        }


        $notification = __('A verification link has been send to user mail');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);

    }

    public function send_verify_request_to_all() {
        try {
            (new MailSenderService)->sendVerifyMailToAllUser();
        } catch (\Exception $e) {
            info($e->getMessage());
            return $this->handleMailException($e);
        }


        $notification = __('A verification link has been send to user mail');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);

    }

    public function send_mail_to_customer(Request $request, $id) {
        $rules = [
            'subject'     => 'required|max:255',
            'description' => 'required',
        ];
        $customMessages = [
            'subject.required'     => __('Subject is required'),
            'description.required' => __('Description is required'),
        ];

        $this->validate($request, $rules, $customMessages);

        $user = User::select('email')->findOrFail($id);

        //send mail
        try {
            $this->sendMail($user->email, $request->subject, $request->description);
        } catch (\Exception $e) {
            info($e->getMessage());
            return $this->handleMailException($e);
        }

        $notification = __('Mail sent to customer successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function send_bulk_mail() {
        checkAdminHasPermissionAndThrowException('customer.bulk.mail');

        return view('customer::send_bulk_mail');
    }

    public function send_bulk_mail_to_all(Request $request) {
        checkAdminHasPermissionAndThrowException('customer.bulk.mail');

        $rules = [
            'subject'     => 'required|max:255',
            'description' => 'required',
        ];

        $customMessages = [
            'subject.required'     => __('Subject is required'),
            'description.required' => __('Description is required'),
        ];

        $this->validate($request, $rules, $customMessages);

        $userCount = User::select('id')->where(['status' => 'active', 'is_banned' => 'no'])->where('email_verified_at', '!=', null)->count();

        if ($userCount > 0) {
            $email_list = User::select('email')->where(['status' => 'active', 'is_banned' => 'no'])->where('email_verified_at', '!=', null)->orderBy('id', 'desc')->get();
            try {
                (new MailSenderService)->SendBulkEmail($email_list, $request->subject, $request->description);
            } catch (\Exception $e) {
                info($e->getMessage());
                return $this->handleMailException($e);
            }

            $notification = __('Mail sent to customer successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];
        } else {
            $notification = __('Mail can not be sent because no active user was found.');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
        }

        return redirect()->back()->with($notification);

    }

    public function destroy($id) {
        checkAdminHasPermissionAndThrowException('customer.delete');

        $user = User::findOrFail($id);
        if ($user->image) {
            if (File::exists(public_path($user->image))) {
                unlink(public_path($user->image));
            }
        }

        $user->delete();

        $notification = __('User deleted successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }
}
