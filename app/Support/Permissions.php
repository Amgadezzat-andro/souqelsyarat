<?php

namespace App\Support;

/**
 * Central catalogue of admin permissions.
 *
 * Each admin section exposes a set of actions:
 *   - view   => read-only access (index / show pages)
 *   - manage => create / edit / delete
 *
 * Permission keys are "<section>.<action>", e.g. "cars.manage".
 * Super-admin roles bypass these checks entirely (see Role::hasPermission).
 */
class Permissions
{
    /**
     * The full catalogue, grouped by section.
     */
    public static function catalog(): array
    {
        return [
            'cars'             => ['label' => 'Cars', 'actions' => ['view', 'manage']],
            'brands'           => ['label' => 'Brands', 'actions' => ['view', 'manage']],
            'car_models'       => ['label' => 'Car Models', 'actions' => ['view', 'manage']],
            'offers'           => ['label' => 'Offers', 'actions' => ['view', 'manage']],
            'leads'            => ['label' => 'Leads', 'actions' => ['view', 'manage']],
            'banners'          => ['label' => 'Banners', 'actions' => ['view', 'manage']],
            'reviews'          => ['label' => 'Reviews', 'actions' => ['view', 'manage']],
            'blogs'            => ['label' => 'Blogs', 'actions' => ['view', 'manage']],
            'contact_messages' => ['label' => 'Contact Messages', 'actions' => ['view', 'manage']],
            'settings'         => ['label' => 'Settings', 'actions' => ['view', 'manage']],
            'activity_logs'    => ['label' => 'Activity Logs', 'actions' => ['view']],
            'users'            => ['label' => 'Users', 'actions' => ['view', 'manage']],
        ];
    }

    /**
     * Human labels for actions.
     */
    public static function actionLabels(): array
    {
        return ['view' => 'View', 'manage' => 'Manage'];
    }

    /**
     * Flat list of every valid permission key.
     *
     * @return string[]
     */
    public static function all(): array
    {
        $keys = [];
        foreach (self::catalog() as $section => $meta) {
            foreach ($meta['actions'] as $action) {
                $keys[] = $section . '.' . $action;
            }
        }
        return $keys;
    }

    /**
     * Whether a given key is part of the catalogue.
     */
    public static function isValid(string $permission): bool
    {
        return in_array($permission, self::all(), true);
    }

    /**
     * Keep only valid permission keys from an arbitrary array.
     *
     * @param  array<int, string>  $permissions
     * @return string[]
     */
    public static function sanitize(array $permissions): array
    {
        return array_values(array_intersect($permissions, self::all()));
    }
}
