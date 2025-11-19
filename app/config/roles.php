<?php
// File: app/config/roles.php
// Mapping roles to permissions used by Auth::can()

return [
    // Admin: full access
    'admin' => [
        'manage_users',
        'approve_destinations',
        'view_reports',
        'manage_roles',
        'manage_destinations',
        'manage_reviews'
    ],

    // Manager: manage their own destinations, submit for approval, reply reviews
    'manager' => [
        'create_destinations',
        'edit_own_destinations',
        'reply_reviews',
        'view_own_stats',
        'submit_for_approval'
    ],

    // User / Pengunjung: view, create review, favorite, report issues
    'user' => [
        'view_destinations',
        'create_review',
        'favorite_destination',
        'report_issue'
    ],
];
