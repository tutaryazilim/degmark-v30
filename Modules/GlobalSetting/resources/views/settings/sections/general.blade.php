<div class="tab-pane fade active show" id="general_tab" role="tabpanel">
    <form action="{{ route('admin.update-general-setting') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <x-admin.form-input id="app_name" name="app_name" label="{{ __('App Name') }}"
                value="{{ $setting->app_name }}" />
        </div>
        <div class="form-group">
            <x-admin.form-input type="email" id="contact_message_receiver_mail" name="contact_message_receiver_mail"
                label="{{ __('Global Contact Email') }}" placeholder="{{ __('Enter Email') }}" class="mb-2"
                value="{{ $setting?->contact_message_receiver_mail }}" required="true" />
        </div>
        <div class="form-group">
            <x-admin.form-select id="commission_type" name="commission_type" label="{{ __('Commission Type') }}"
                class="select2">
                <x-admin.select-option :selected="$setting?->commission_type == 'commission'" value="commission" text="{{ __('Commission') }}" />
                <x-admin.select-option :selected="$setting?->commission_type == 'subscription'" value="subscription" text="{{ __('Subscription') }}" />
            </x-admin.form-select>
        </div>
        <div class="form-group">
            <x-admin.form-select id="vendor_type" name="vendor_type" label="{{ __('Vendor Type') }}" class="select2">
                <x-admin.select-option :selected="$setting?->vendor_type == 'single'" value="single" text="{{ __('Single') }}" />
                <x-admin.select-option :selected="$setting?->vendor_type == 'multi'" value="multi" text="{{ __('Multi') }}" />
            </x-admin.form-select>
        </div>

        <x-admin.update-button :text="__('Update')" />

    </form>
</div>
