<?php

namespace Modules\Language\app\Enums;

enum TranslationModels: string {
    /**
     * whenever update new case also update getAll() method
     * to return all values in array
     */
case Blog = "Modules\Blog\app\Models\BlogTranslation";
case BlogCategory = "Modules\Blog\app\Models\BlogCategoryTranslation";
case Faq = "Modules\Faq\app\Models\FaqTranslation";
case Menu = "Modules\CustomMenu\app\Models\MenuTranslation";
case MenuItem = "Modules\CustomMenu\app\Models\MenuItemTranslation";
case CustomizablePage = "Modules\PageBuilder\app\Models\CustomizablePageTranslation";
case AboutUsPage = "Modules\PageBuilder\app\Models\AboutUsPage";
case ErrorPage = "Modules\PageBuilder\app\Models\ErrorPage";
case BecomeAuthorPage = "Modules\PageBuilder\app\Models\BecomeAuthorPage";
case ProductTypePage = "Modules\PageBuilder\app\Models\ProductTypePage";
case Section = "Modules\Frontend\app\Models\SectionTranslation";
case Project = "Modules\Project\app\Models\ProjectTranslation";
case Service = "Modules\Service\app\Models\ServiceTranslation";
case NewsTicker = "Modules\Marquee\app\Models\NewsTickerTranslation";
case Award = "Modules\Award\app\Models\AwardTranslation";
case Country = "Modules\Location\app\Models\CountryTranslation";
case State = "Modules\Location\app\Models\StateTranslation";
case City = "Modules\Location\app\Models\CityTranslation";
case ShippingMethod = "Modules\Order\app\Models\ShippingMethodTranslation";
case Product = "Modules\Shop\app\Models\ProductTranslation";
case ProductCategory = "Modules\Shop\app\Models\ProductCategoryTranslation";
case SubscriptionPlan = "Modules\Subscription\app\Models\SubscriptionPlanTranslation";

    public static function getAll(): array {
        return [
            self::Blog->value,
            self::BlogCategory->value,
            self::Faq->value,
            self::Menu->value,
            self::MenuItem->value,
            self::CustomizablePage->value,
            self::AboutUsPage->value,
            self::BecomeAuthorPage->value,
            self::ErrorPage->value,
            self::ProductTypePage->value,
            self::Section->value,
            self::Project->value,
            self::Service->value,
            self::NewsTicker->value,
            self::Award->value,
            self::Country->value,
            self::State->value,
            self::City->value,
            self::ShippingMethod->value,
            self::ProductCategory->value,
            self::Product->value,
            self::SubscriptionPlan->value,
        ];
    }

    public static function igonreColumns(): array {
        return [
            'id',
            'lang_code',
            'created_at',
            'updated_at',
            'deleted_at',
        ];
    }
}
