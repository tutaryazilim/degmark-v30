@extends('admin.master_layout')
@section('title')
    <title>{{ __('Verification Requests') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Verification Requests') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Verification Requests') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-info">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>{{__('Pending')}}</h4>
                                </div>
                                <div class="card-body">
                                    {{$counters['pending']}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>{{__('Rejected')}}</h4>
                                </div>
                                <div class="card-body">
                                    {{$counters['rejected']}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>{{__('Approved')}}</h4>
                                </div>
                                <div class="card-body">
                                    {{$counters['approved']}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url()->current() }}" method="GET"
                                    onchange="$(this).trigger('submit')" class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 form-group mb-3 mb-md-0">
                                            <div class="input-group">
                                                <x-admin.form-input name="keyword" placeholder="{{ __('Search') }}"
                                                    value="{{ request()->get('keyword') }}" />
                                                <button class="btn btn-primary" type="submit"><i
                                                        class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                        @php
                                            $authors = App\Models\User::select('id', 'name')->active()->verify()->unbanned()->notAdminUser()->get();
                                        @endphp
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="user" id="user" class="form-select select2">
                                                <x-admin.select-option value="" text="{{ __('Select User') }}" />
                                                @foreach ($authors as $author)
                                                    <x-admin.select-option :selected="$author->id == request()->query('user')" value="{{ $author->id }}"
                                                        text="{{ $author->name }}" />
                                                @endforeach
                                            </x-admin.form-select>
                                        </div>
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="status" id="status" class="form-select select2">
                                                <x-admin.select-option value="" text="{{ __('Select Status') }}" />
                                                @foreach (Modules\Kyc\app\Models\KycVerification::getStatusOptions() as $key => $value)
                                                    <x-admin.select-option :selected="$key == request()->query('status')" value="{{ $key }}"
                                                        text="{{ $value }}" />
                                                @endforeach
                                            </x-admin.form-select>
                                        </div>
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="order_by" id="order_by" class="form-select">
                                                <x-admin.select-option value="" text="{{ __('Order By') }}" />
                                                <x-admin.select-option :selected="request('order_by') == '1'" value="1"
                                                    text="{{ __('ASC') }}" />
                                                <x-admin.select-option :selected="request('order_by') == '0'" value="0"
                                                    text="{{ __('DESC') }}" />
                                            </x-admin.form-select>
                                        </div>
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="par-page" id="par-page" class="form-select">
                                                <x-admin.select-option value="" text="{{ __('Per Page') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '5'" value="5"
                                                    text="{{ __('5') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '10'" value="10"
                                                    text="{{ __('10') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '25'" value="25"
                                                    text="{{ __('25') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '50'" value="50"
                                                    text="{{ __('50') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '100'" value="100"
                                                    text="{{ __('100') }}" />
                                                <x-admin.select-option :selected="request('par-page') == 'all'" value="all"
                                                    text="{{ __('All') }}" />
                                            </x-admin.form-select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive table-invoice">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('SN') }}</th>
                                                <th>{{ __('User Details') }}</th>
                                                <th>{{ __('ID Type') }}</th>
                                                <th>{{ __('ID Number') }}</th>
                                                <th>{{ __('Submitted at') }}</th>
                                                <th>{{ __('Status') }}</th>
                                                <th>{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($kycVerifications as $index => $kyc)
                                                <tr>
                                                    <td>{{ ++$index }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2 my-2">
                                                            <img src="{{ asset($kyc?->user?->image ?? $setting?->default_avatar) }}"
                                                                class="avatar-sm object-fit-cover" height="80"
                                                                width="80">
                                                            <div class="d-flex flex-column justify-content-center">
                                                                <a class="mb-0 text-capitalize"
                                                                    href="{{ route('admin.customer-show', $kyc?->user->id) }}"
                                                                    target="_blank">{{ html_decode($kyc?->user?->name) }}</a>
                                                                <p class="mb-0">{{ html_decode($kyc?->user?->email) }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $kyc?->getIdType() }}</td>
                                                    <td>{{ $kyc?->document_number }}</td>
                                                    <td>{{ formattedDateTime($kyc?->created_at) }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $kyc->getStatusColor() }}">{{ $kyc->getStatusName() }}</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.kyc.show', $kyc?->id) }}"
                                                            class="btn btn-success btn-sm"><i class="fas fa-eye"></i></a>

                                                        <a href="javascript:;" data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal" class="btn btn-danger btn-sm"
                                                            onclick="deleteData('{{route('admin.kyc.destroy',$kyc->id)}}')">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <x-empty-table :name="__('User')" route="" create="no"
                                                    :message="__('No data found!')" colspan="7" />
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if (request()->get('par-page') !== 'all')
                                    <div class="float-right">
                                        {{ $kycVerifications->onEachSide(0)->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <x-admin.delete-modal />
@endsection
@push('js')
    <script>
        function deleteData($url) {
            $("#deleteForm").attr("action", $url);
        }
    </script>
@endpush
