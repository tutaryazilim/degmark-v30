@extends('admin.master_layout')
@section('title')
    <title>{{ __('Assign Plan') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Assign Plan') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Assign Plan') => '#',
            ]" />

            <div class="section-body">
                <div class="alert alert-warning alert-has-icon">
                    <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
                    <div class="alert-body">
                        <div class="alert-title">{{ __('Warning') }}</div>
                        {{ __('When a new plan will be assign to user, previous plan feature will be destroy') }}
                    </div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.store-assign-plan') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="form-group col-12">
                                            <x-admin.form-select id="plan_id" name="plan_id"
                                                label="{{ __('Select Plan') }}" class="select2" required="true">
                                                <x-admin.select-option value="" text="{{ __('Select') }}" />
                                                @foreach ($plans as $plan)
                                                    <x-admin.select-option :selected="old('plan_id') == $plan->id" value="{{ $plan->id }}" text="{{ $plan->plan_name }}" />
                                                @endforeach
                                            </x-admin.form-select>
                                        </div>

                                        <div class="form-group col-12">
                                            <x-admin.form-select id="user_id" name="user_id"
                                                label="{{ __('Select User') }}" class="select2" required="true">
                                                <x-admin.select-option value="" text="{{ __('Select') }}" />
                                                @foreach ($users as $user)
                                                    <x-admin.select-option :selected="old('user_id') == $user->id" value="{{ $user->id }}" text="{{ $user->name }} - {{ $user->email }}" />
                                                @endforeach
                                            </x-admin.form-select>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <x-admin.button type="submit" :text="__('Assign Plan')" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
