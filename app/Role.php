<?php

namespace App;

/**
 * The role of a user. A user without a role has no access to the protected screens.
 */
enum Role: string
{
    case Kitchen = 'kitchen';
    case Admin = 'admin';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::Kitchen => __('Kitchen'),
            self::Admin => __('Admin'),
            self::SuperAdmin => __('Super Admin'),
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Kitchen => __('Handles orders, takes dishes that have run out off the menu and switches the TV on and off.'),
            self::Admin => __('Also edits the menu and uses the orders, messages and feedback pages.'),
            self::SuperAdmin => __('Also manages users and sponsors, and can restart the devices.'),
        };
    }

    /**
     * @return list<Permission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Kitchen => [
                Permission::ManageKitchenOrders,
                Permission::ChangeMenuAvailability,
                Permission::ControlTv,
            ],
            self::Admin => [
                ...self::Kitchen->permissions(),
                Permission::EditMenu,
                Permission::ViewOrderHistory,
                Permission::ManageMessages,
                Permission::ViewFeedback,
            ],
            self::SuperAdmin => Permission::cases(),
        };
    }

    public function allows(Permission $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }

    /**
     * The roles that can be given on the users page. Super admins are only made in the database.
     *
     * @return list<self>
     */
    public static function assignable(): array
    {
        return [self::Kitchen, self::Admin];
    }
}
