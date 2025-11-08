<?php

namespace App\Enums;

enum RouteList
{
    public static function getAll(): object
    {
        $route_list = [
            (object) [
                'name' => __('Dashboard'),
                'route' => route('admin.dashboard'),
                'permission' => 'dashboard.view',
            ],
            (object) [
                'name' => __('Blog Category List'),
                'route' => route('admin.blog-category.index'),
                'permission' => 'blog.category.view',
            ],
            (object) [
                'name' => __('Blog List'),
                'route' => route('admin.blogs.index'),
                'permission' => 'blog.view',
            ],
            (object) [
                'name' => __('Blog Comments'),
                'route' => route('admin.blog-comment.index'),
                'permission' => 'blog.comment.view',
            ],
            (object) [
                'name' => __('Subscription Plan'),
                'route' => route('admin.subscription-plan.index'),
                'permission' => 'subscription.management',
            ],
            (object) [
                'name' => __('Products'),
                'route' => route('admin.products.index',),
                'permission' => 'product.view',
            ],
            (object) [
                'name' => __('Main Categories'),
                'route' => route('admin.categories.index'),
                'permission' => 'product.category.management',
            ],
            (object) [
                'name' => __('Sub Categories'),
                'route' => route('admin.sub-categories.index'),
                'permission' => 'product.category.management',
            ],
            (object) [
                'name' => __('Category Options'),
                'route' => route('admin.category-options.index'),
                'permission' => 'product.category.management',
            ],
            (object) [
                'name' => __('Review Products'),
                'route' => route('admin.review.products.index',),
                'permission' => 'product.review.management',
            ],
            (object) [
                'name' => __('Subscription History'),
                'route' => route('admin.subscription-history'),
                'permission' => 'subscription.management',
            ],
            (object) [
                'name' => __('Assign Plan'),
                'route' => route('admin.assign-plan'),
                'permission' => 'subscription.assign.plan',
            ],
            (object) [
                'name' => __('All Users'),
                'route' => route('admin.all-customers'),
                'permission' => 'customer.view',
            ],
            (object) [
                'name' => __('Sellers'),
                'route' => route('admin.all-authors'),
                'permission' => 'customer.view',
            ],
            (object) [
                'name' => __('Admin Seller Profile'),
                'route' => route('admin.all-admin-author'),
                'permission' => 'customer.view',
            ],
            (object) [
                'name' => __('Active User'),
                'route' => route('admin.active-customers'),
                'permission' => 'customer.view',
            ],
            (object) [
                'name' => __('Non verified'),
                'route' => route('admin.non-verified-customers'),
                'permission' => 'customer.view'],
            (object) [
                'name' => __('Banned User'),
                'route' => route('admin.banned-customers'),
                'permission' => 'customer.view',
            ],
            (object) [
                'name' => __('User Send bulk mail'),
                'route' => route('admin.send-bulk-mail'),
                'permission' => 'customer.view',
            ],
            (object) [
                'name' => __('Our Team'),
                'route' => route('admin.ourteam.index'),
                'permission' => 'team.management',
            ],
            (object) [
                'name' => __('Menu Builder'),
                'route' => route('admin.custom-menu.index'),
                'permission' => 'menu.view',
            ],
            (object) [
                'name' => __('Custom Pages'),
                'route' => route('admin.custom-pages.index'),
                'permission' => 'page.view',
            ],
            (object) [
                'name' => __('Become Author Page'),
                'route' => route('admin.become-author.index', ['code' => getSessionLanguage()]),
                'permission' => 'page.view',
            ],
            (object) [
                'name' => __('About Us Page'),
                'route' => route('admin.about-us.index', ['code' => getSessionLanguage()]),
                'permission' => 'page.view',
            ],
            (object) [
                'name' => __('Select Category Page'),
                'route' => route('admin.product-type-page.index', ['code' => getSessionLanguage()]),
                'permission' => 'page.view',
            ],
            (object) [
                'name' => __('Error Page'),
                'route' => route('admin.error-page.index', ['code' => getSessionLanguage()]),
                'permission' => 'page.view',
            ],
            (object) [
                'name' => __('FAQS'),
                'route' => route('admin.faq.index'),
                'permission' => 'faq.view',
            ],
            (object) [
                'name' => __('KYC Setting'),
                'route' => route('admin.kyc.setting'),
                'permission' => 'kyc.management',
            ],
            (object) [
                'name' => __('KYC Requests'),
                'route' => route('admin.kyc.requests'),
                'permission' => 'kyc.management',
            ],
            (object) [
                'name' => __('Social Links'),
                'route' => route('admin.social-link.index'),
                'permission' => 'social.link.management',
            ],
            (object) [
                'name' => __('Coupon List'),
                'route' => route('admin.coupon.index'),
                'permission' => 'coupon.management',
            ],
            (object) [
                'name' => __('Coupon History'),
                'route' => route('admin.coupon-history'),
                'permission' => 'coupon.management',
            ],
            (object) [
                'name' => __('Partners'), 'route' => route('admin.brand.index'), 'permission' => 'brand.management',
            ],
            (object) [
                'name'       => __('Locations') .' > '. __('Country') . ' / ' . __('Region'),
                'route'      => route('admin.country.index', ['code' => getSessionLanguage()]),
                'permission' => 'location.view',
            ],
            (object) [
                'name'       => __('Locations') .' > '. __('State') . ' / ' . __('Province'),
                'route'      => route('admin.state.index', ['code' => getSessionLanguage()]),
                'permission' => 'location.view',
            ],
            (object) [
                'name'       => __('Locations') .' > '. __('City'),
                'route'      => route('admin.city.index', ['code' => getSessionLanguage()]),
                'permission' => 'location.view',
            ],
            (object) [
                'name'       => __('Intro Section'),
                'route'      => route('admin.why-choose-us-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Why Choose Us Section'),
                'route'      => route('admin.why-choose-us-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Counter Section'),
                'route'      => route('admin.counter-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Special Offer'),
                'route'      => route('admin.special-offer-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Mobile App'),
                'route'      => route('admin.mobile-app-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Subscription Box'),
                'route'      => route('admin.subscription-box-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Contact Page Section'),
                'route'      => route('admin.contact-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Ads Section'),
                'route'      => route('admin.ads-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name'       => __('Footer Section'),
                'route'      => route('admin.footer-section.index'),
                'permission' => 'section.management',
            ],
            (object) [
                'name' => __('Order History'),
                'route' => route('admin.orders'),
                'permission' => 'order.management',
            ],
            (object) [
                'name' => __('Pending Order'),
                'route' => route('admin.pending-orders'),
                'permission' => 'order.management',
            ],
            (object) [
                'name' => __('Pending Payment'),
                'route' => route('admin.pending-payment'),
                'permission' => 'order.management',
            ],
            (object) [
                'name' => __('Rejected Payment'),
                'route' => route('admin.rejected-payment'),
                'permission' => 'order.management',
            ],
            (object) [
                'name' => __('Withdraw Method'),
                'route' => route('admin.withdraw-method.index'),
                'permission' => 'payment.withdraw.management',
            ],
            (object) [
                'name' => __('Withdraw list'),
                'route' => route('admin.withdraw-list'),
                'permission' => 'payment.withdraw.management',
            ],
            (object) [
                'name'       => __('Site Themes'),
                'route'      => route('admin.site-appearance.index'),
                'permission' => 'appearance.management',
            ],
            (object) [
                'name'       => __('Section Setting'),
                'route'      => route('admin.section-setting.index'),
                'permission' => 'appearance.management',
            ],
            (object) [
                'name' => __('Subscriber List'),
                'route' => route('admin.subscriber-list'),
                'permission' => 'newsletter.view',
            ],
            (object) [
                'name' => __('Subscriber Send bulk mail'),
                'route' => route('admin.send-mail-to-newsletter'),
                'permission' => 'newsletter.view',
            ],
            (object) [
                'name' => __('Testimonial'),
                'route' => route('admin.testimonial.index'),
                'permission' => 'testimonial.view',
            ],
            (object) [
                'name' => __('Contact Messages'),
                'route' => route('admin.contact-messages'),
                'permission' => 'contact.message.view',
            ],
            (object) [
                'name' => __('General Settings'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'general_tab',
            ],
            (object) [
                'name' => __('Product Settings'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'product_tab',
            ],
            (object) [
                'name' => __('Custom Pagination'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'custom-pagination-tab',
            ],
            (object) [
                'name' => __('Time & Date Setting'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'website_tab',
            ],
            (object) [
                'name' => __('Logo & Favicon'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'logo_favicon_tab',
            ],
            (object) [
                'name' => __('Cookie Consent'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'custom_pagination_tab',
            ],
            (object) [
                'name' => __('Default avatar'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'default_avatar_tab',
            ],
            (object) [
                'name' => __('Copyright Text'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'copyright_text_tab',
            ],
            (object) [
                'name' => __('Maintenance Mode'),
                'route' => route('admin.general-setting'),
                'permission' => 'setting.view',
                'tab' => 'mmaintenance_mode_tab',
            ],
            (object) [
                'name' => __('Credential Settings'),
                'route' => route('admin.credential-setting'),
                'permission' => 'setting.view',
                'tab' => 'google_recaptcha_tab',
            ],
            (object) [
                'name' => __('Google reCaptcha'),
                'route' => route('admin.credential-setting'),
                'permission' => 'setting.view',
                'tab' => 'google_recaptcha_tab'],
            (object) [
                'name' => __('Google Tag Manager'),
                'route' => route('admin.credential-setting'),
                'permission' => 'setting.view',
                'tab' => 'googel_tag_tab',
            ],
            (object) [
                'name' => __('Google Analytic'),
                'route' => route('admin.credential-setting'),
                'permission' => 'setting.view',
                'tab' => 'google_analytic_tab',
            ],
            (object) [
                'name' => __('Facebook Pixel'),
                'route' => route('admin.credential-setting'),
                'permission' => 'setting.view',
                'tab' => 'facebook_pixel_tab',
            ],
            (object) [
                'name' => __('Social Login'),
                'route' => route('admin.credential-setting'),
                'permission' => 'setting.view',
                'tab' => 'social_login_tab',
            ],
            (object) [
                'name' => __('Tawk Chat'),
                'route' => route('admin.credential-setting'),
                'permission' => 'setting.view',
                'tab' => 'tawk_chat_tab',
            ],
            (object) [
                'name' => __('Email Configuration'),
                'route' => route('admin.email-configuration'),
                'permission' => 'setting.view',
                'tab' => 'setting_tab',
            ],
            (object) [
                'name' => __('Email Template'),
                'route' => route('admin.email-configuration'),
                'permission' => 'setting.view',
                'tab' => 'email_template_tab',
            ],
            (object) [
                'name' => __('SEO Setup'),
                'route' => route('admin.seo-setting'),
                'permission' => 'setting.view',
            ],
            (object) [
                'name' => __('Sitemap'),
                'route' => route('admin.sitemap.index'),
                'permission' => 'sitemap.management',
            ],
            (object) [
                'name' => __('Clear cache'),
                'route' => route('admin.cache-clear'),
                'permission' => 'setting.view',
            ],
            (object) [
                'name' => __('Database Clear'),
                'route' => route('admin.database-clear'),
                'permission' => 'setting.view',
            ],
            (object) [
                'name' => __('System Update'),
                'route' => route('admin.system-update.index'),
                'permission' => 'setting.view',
            ],
            (object) [
                'name' => __('Manage Addons'),
                'route' => route('admin.addons.view'),
                'permission' => 'setting.view',
            ],
            (object) [
                'name' => __('Manage Language'),
                'route' => route('admin.languages.index'),
                'permission' => 'language.view',
            ],
            (object) [
                'name' => __('Basic Payment'),
                'route' => route('admin.basicpayment'),
                'permission' => 'basic.payment.view',
            ],
            (object) [
                'name' => __('Multi Currency'),
                'route' => route('admin.currency.index'),
                'permission' => 'currency.view',
            ],
            (object) [
                'name' => __('Manage Admin'),
                'route' => route('admin.admin.index'),
                'permission' => 'admin.view',
            ],
            (object) [
                'name' => __('Role & Permissions'),
                'route' => route('admin.role.index'),
                'permission' => 'role.view',
            ],
        ];
        usort($route_list, function ($a, $b) {
            return strcmp($a->name, $b->name);
        });

        return (object) $route_list;
    }
}
