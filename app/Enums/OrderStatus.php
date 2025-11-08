<?php

namespace App\Enums;

enum OrderStatus: string {
case DRAFT = 'draft';
case PENDING = 'pending';
case PROCESS = 'process';
case DECLINED = 'declined';
case REFUND = 'refund';
case COMPLETED = 'success';

    public static function getClass(string $status): string {
        return match ($status) {
            self::DRAFT->value => 'draft',
            self::PENDING->value => 'pending',
            self::PROCESS->value => 'info',
            self::DECLINED->value => 'decline',
            self::COMPLETED->value => 'success',
            self::REFUND->value => 'refund',
        };
    }

    public static function getLabel(string $status): string {
        $labels = self::getAll();

        return $labels[$status] ?? '';
    }

    public static function getAll(): array {
        return [self::DRAFT->value => __('Draft'), self::PENDING->value => __('Pending'), self::PROCESS->value => __('Process'), self::DECLINED->value => __('Declined'), self::REFUND->value => __('Refund'), self::COMPLETED->value => __('Success')];
    }

    public static function getColor(string $status): string {
        $colors = [self::PENDING->value => 'primary', self::PROCESS->value => 'info', self::DECLINED->value => 'danger', self::REFUND->value => 'secondary', self::COMPLETED->value => 'success'];

        return $colors[$status] ?? 'secondary';
    }
}