<?php

namespace Modules\GlobalSetting\database\seeders;

use App\Enums\ThemeList;
use Illuminate\Database\Seeder;
use Modules\GlobalSetting\app\Models\Setting;

class GlobalSettingInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting_data = [
            'app_name' => 'DegMark',
            'version' => '3.0.0',
            'logo_one' => 'uploads/website-images/logo_one.png',
            'footer_logo_one' => 'uploads/website-images/footer_logo_one.png',
            'logo_two' => 'uploads/website-images/logo_two.png',
            'logo_three' => 'uploads/website-images/logo_three.png',
            'footer_logo_three' => 'uploads/website-images/footer_logo_three.png',
            'favicon' => 'uploads/website-images/favicon.png',
            'timezone' => 'Asia/Dhaka',
            'date_format' => 'Y-m-d',
            'time_format' => 'h:i A',
            'cookie_status' => 'active',
            'border' => 'normal',
            'corners' => 'thin',
            'background_color' => '#DA126A',
            'text_color' => '#fafafa',
            'border_color' => '#DA126A',
            'btn_bg_color' => '#fffceb',
            'btn_text_color' => '#222758',
            'link_text' => 'Read Our Privacy Policy',
            'btn_text' => 'Yes',
            'message' => 'This website uses essential cookies to ensure its proper operation and tracking cookies to understand how you interact with it. The latter will be set only upon approval.',
            'recaptcha_site_key' => 'recaptcha_site_key',
            'recaptcha_secret_key' => 'recaptcha_secret_key',
            'recaptcha_status' => 'inactive',
            'tawk_status' => 'inactive',
            'tawk_chat_link' => 'tawk_chat_link',
            'googel_tag_status' => 'inactive',
            'googel_tag_id' => 'google_tag_id',
            'google_analytic_status' => 'active',
            'google_analytic_id' => 'google_analytic_id',
            'pixel_status' => 'inactive',
            'pixel_app_id' => 'pixel_app_id',
            'google_login_status' => 'inactive',
            'gmail_client_id' => 'google_client_id',
            'gmail_secret_id' => 'google_secret_id',
            'default_avatar' => 'uploads/website-images/default-avatar.webp',
            'mail_host' => 'sandbox.smtp.mailtrap.io',
            'mail_sender_email' => 'sender@gmail.com',
            'mail_username' => 'mail_username',
            'mail_password' => 'mail_password',
            'mail_port' => 2525,
            'mail_encryption' => 'ssl',
            'mail_sender_name' => 'Degmark',
            'contact_message_receiver_mail' => 'receiver@gmail.com',
            'club_point_rate' => 1,
            'club_point_status' => 'inactive',
            'maintenance_mode' => 0,
            'maintenance_image' => 'uploads/website-images/maintenance.webp',
            'maintenance_title' => 'Website Under maintenance',
            'maintenance_description' => '<p>We are currently performing maintenance on our website to<br>improve your experience. Please check back later.</p>
            <p><a title="Websolutions" href="https://websolutionus.com/">Websolutions</a></p>',
            'last_update_date' => date('Y-m-d H:i:s'),
            'is_queable' => 'inactive',
            'comments_auto_approved' => 'active',
            'review_auto_approved' => 'active',
            'contact_team_member' => 'inactive',
            'search_engine_indexing' => 'active',
            'site_theme' => ThemeList::MAIN->value,
            'show_all_homepage' => '1',
            'commission_type' => 'subscription', //commission - subscription
            'vendor_type' => 'multi',
            'ads_image' => 'uploads/website-images/ads_image.webp',
            'ads_link' => 'https://codecanyon.net/user/websolutionus',
            'ads_status' => 1,
            'footer_payment_image' => 'uploads/website-images/footer_payment_image.webp',
            'footer_community_link' => 'https://websolutionus.com/',
            'copyright_text' => 'Copyright 2025, Websolutionus. All Rights Reserved.',
            'play_store_link' => 'https://play.google.com/store/apps',
            'app_store_link' => 'https://www.apple.com/app-store',
            'max_tags' => 15,
            'max_upload_files' => 10,
            'max_upload_file_size' => 251658240,
            'upload_temp_file_duration' => 24,
            'minimum_price' => 1,
            'maximum_price' => 5000,
            'adding_require_review' => 1,
            'updating_require_review' => 1,
            'kyc_status' => 1,
            'kyc_required' => 1,
            'kyc_selfie_image_required' => 1,
            'kyc_front_image' => 'uploads/website-images/kyc_front_image.svg',
            'kyc_back_image' => 'uploads/website-images/kyc_back_image.svg',
            'kyc_passport_image' => 'uploads/website-images/kyc_passport_image.svg',
            'kyc_selfie_image' => 'uploads/website-images/kyc_selfie_image.svg',
        ];

        foreach ($setting_data as $index => $setting_item) {
            $new_item = new Setting();
            $new_item->key = $index;
            $new_item->value = $setting_item;
            $new_item->save();
        }
    }
}
