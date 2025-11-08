<div class="tab-pane fade" id="logo_favicon_tab" role="tabpanel">
    <form action="{{ route('admin.update-logo-favicon') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            @php
                $theme = 'App\Enums\ThemeList';
            @endphp
            @if ($setting?->show_all_homepage || $setting?->site_theme == $theme::MAIN->value)
                <div class="form-group col-md-4">
                    <x-admin.form-image-preview :image="$setting?->logo_one" name="logo_one"
                        label="{{ __('Home One Existing Logo') }}" button_label="{{ __('Update Image') }}"
                        required="0" />
                </div>
                <div class="form-group col-md-4">
                    <x-admin.form-image-preview div_id="footer-logo-one-preview" label_id="footer-logo-one-label"
                        input_id="footer-logo-one-upload" :image="$setting?->footer_logo_one" name="footer_logo_one"
                        label="{{ __('Home One Existing Footer Logo') }}" button_label="{{ __('Update Image') }}"
                        required="0" />
                </div>
            @endif
            @if ($setting?->show_all_homepage || $setting?->site_theme == $theme::TWO->value)
                <div class="form-group col-md-4">
                    <x-admin.form-image-preview div_id="logo-two-preview" label_id="logo-two-label"
                        input_id="logo-two-upload" :image="$setting?->logo_two" name="logo_two"
                        label="{{ __('Home Two Existing Logo') }}" button_label="{{ __('Update Image') }}"
                        required="0" />
                </div>
            @endif
            @if ($setting?->show_all_homepage || $setting?->site_theme == $theme::THREE->value)
                <div class="form-group col-md-4">
                    <x-admin.form-image-preview div_id="logo-three-preview" label_id="logo-three-label"
                        input_id="logo-three-upload" :image="$setting?->logo_three" name="logo_three"
                        label="{{ __('Home Three Existing Logo') }}" button_label="{{ __('Update Image') }}"
                        required="0" />
                </div>
                <div class="form-group col-md-4">
                    <x-admin.form-image-preview div_id="footer-logo-three-preview" label_id="footer-logo-three-label"
                        input_id="footer-logo-three-upload" :image="$setting?->footer_logo_three" name="footer_logo_three"
                        label="{{ __('Home Three Existing Footer Logo') }}" button_label="{{ __('Update Image') }}"
                        required="0" />
                </div>
            @endif
            <div class="form-group col-md-4">
                <x-admin.form-image-preview div_id="favicon-preview" label_id="favicon-label" input_id="favicon-upload"
                    :image="$setting?->favicon" name="favicon" label="{{ __('Existing Favicon') }}"
                    button_label="{{ __('Update Image') }}" required="0" />
            </div>
        </div>

        <x-admin.update-button :text="__('Update')" />
    </form>
</div>