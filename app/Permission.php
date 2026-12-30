<?php

namespace App;

/**
 * What a user can be allowed to do. Each permission is a gate, so it works with can() and @can.
 * Which role has which permissions is decided in Role.
 */
enum Permission: string
{
    case ManageKitchenOrders = 'manage-kitchen-orders';
    case ChangeMenuAvailability = 'change-menu-availability';
    case EditMenu = 'edit-menu';
    case ViewOrderHistory = 'view-order-history';
    case ControlTv = 'control-tv';
    case RestartDevices = 'restart-devices';
    case ManageMessages = 'manage-messages';
    case ViewFeedback = 'view-feedback';
    case ManageSponsors = 'manage-sponsors';
    case ManageUsers = 'manage-users';
}
