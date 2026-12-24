<?php
/**
 * Shared Transaction Status Config
 * Include in every module's list.php partial.
 *
 * Expects: $moduleContext (string) = 'invoice' | 'purchase' | 'quotation' |
 *          'salesorder' | 'salesreturn' | 'purchasereturn'
 */

$moduleContext = $moduleContext ?? 'invoice';

// ── Badge CSS class per status ──────────────────────────────────
$statusBadgeClass = [
    'Draft'      => 'trans-badge-Draft',
    'Dispatched' => 'trans-badge-Pending',
    'Delivered'  => 'trans-badge-Confirmed',
    'Issued'    => 'trans-badge-Issued',
    'Sent'      => 'trans-badge-Sent',
    'Paid'      => 'trans-badge-Paid',
    'Partial'   => 'trans-badge-Partial',
    'Overdue'   => 'trans-badge-Overdue',
    'Cancelled'  => 'trans-badge-Cancelled',
    'Completed'  => 'trans-badge-Confirmed',
    'Converted'  => 'trans-badge-Converted',
    'Pending'    => 'trans-badge-Pending',
    'Accepted'  => 'trans-badge-Accepted',
    'Rejected'  => 'trans-badge-Rejected',
    'Confirmed' => 'trans-badge-Confirmed',
    'Expired'   => 'trans-badge-Expired',
    'Fulfilled' => 'trans-badge-Fulfilled',
    'Received'  => 'trans-badge-Paid',
    'Approved'  => 'trans-badge-Confirmed',
    'Returned'           => 'trans-badge-Fulfilled',
    'Partially Returned' => 'trans-badge-Partial',
];

// ── Phosphor icon per status ────────────────────────────────────
$statusIcon = [
    'Draft'      => 'ph ph-pencil-simple',
    'Dispatched' => 'ph ph-package',
    'Delivered'  => 'ph ph-check-circle',
    'Issued'    => 'ph ph-paper-plane-tilt',
    'Sent'      => 'ph ph-paper-plane-tilt',
    'Paid'      => 'ph ph-check-circle',
    'Partial'   => 'ph ph-sliders',
    'Overdue'   => 'ph ph-clock',
    'Cancelled'  => 'ph ph-x-circle',
    'Completed'  => 'ph ph-checks',
    'Converted'  => 'ph ph-arrows-left-right',
    'Pending'    => 'ph ph-clock',
    'Accepted'  => 'ph ph-check',
    'Rejected'  => 'ph ph-x',
    'Confirmed' => 'ph ph-checks',
    'Expired'   => 'ph ph-calendar-x',
    'Fulfilled' => 'ph ph-package',
    'Received'  => 'ph ph-check-circle',
    'Approved'  => 'ph ph-checks',
    'Returned'           => 'ph ph-arrow-counter-clockwise',
    'Partially Returned' => 'ph ph-sliders',
];

// ── Terminal states (no more transitions) ───────────────────────
$terminalStatuses = ['Paid', 'Cancelled', 'Completed', 'Converted', 'Fulfilled', 'Rejected', 'Received', 'Delivered', 'Returned'];

// ── Translated display labels (DB key → UI string) ──────────────
$statusLabels = [
    'Draft'              => 'Draft',
    'Dispatched'         => 'Dispatched',
    'Delivered'          => 'Delivered',
    'Issued'             => 'Issued',
    'Sent'               => 'Sent',
    'Paid'               => 'Paid',
    'Partial'            => 'Partial',
    'Overdue'            => 'Overdue',
    'Cancelled'          => 'Cancelled',
    'Completed'          => 'Completed',
    'Converted'          => 'Converted',
    'Pending'            => 'Pending',
    'Accepted'           => 'Accepted',
    'Rejected'           => 'Rejected',
    'Confirmed'          => 'Confirmed',
    'Expired'            => 'Expired',
    'Fulfilled'          => 'Fulfilled',
    'Received'           => 'Received',
    'Approved'           => 'Approved',
    'Returned'           => 'Returned',
    'Partially Returned' => 'Partially Returned',
];

// ── Status transitions per module ───────────────────────────────
$statusTransitions = [
    'invoice' => [
        'Draft'  => [['db' => 'Issued',    'label' => 'Issue Invoice']],
        'Issued' => [['db' => 'Paid',      'label' => 'Mark as Paid'],
                     ['db' => 'Partial',   'label' => 'Mark as Partial'],
                     ['db' => 'Cancelled', 'label' => 'Cancel Invoice']],
        'Partial'=> [['db' => 'Paid',      'label' => 'Mark as Paid'],
                     ['db' => 'Cancelled', 'label' => 'Cancel Invoice']],
    ],
    'purchase' => [
        'Draft'    => [['db' => 'Received',  'label' => 'Mark as Received']],
        'Received' => [['db' => 'Paid',      'label' => 'Mark as Paid'],
                       ['db' => 'Partial',   'label' => 'Mark as Partial'],
                       ['db' => 'Cancelled', 'label' => 'Cancel Purchase']],
        'Partial'  => [['db' => 'Paid',      'label' => 'Mark as Paid']],
    ],
    'quotation' => [
        'Draft'    => [
            ['db' => 'Pending',   'label' => 'Send Quotation'],
        ],
        'Pending'  => [
            ['db' => 'Accepted',  'label' => 'Mark as Accepted'],
        ],
        'Accepted' => [
            ['db' => 'Converted', 'label' => 'Convert to Invoice',     'target' => 'Invoice'],
            ['db' => 'Converted', 'label' => 'Convert to Sales Order', 'target' => 'SalesOrder'],
            ['db' => 'Pending',   'label' => 'Revert to Open',         'target' => ''],
        ],
        'Converted'=> [],
        'Cancelled'=> [],
    ],
    'salesorder'       => [],
    'deliverychallan'  => [],
    'proformainvoice'  => [
        'Draft'   => [['db' => 'Sent',      'label' => 'Send Pro Forma']],
        'Sent'    => [
            ['db' => 'Converted', 'label' => 'Convert to Invoice'],
            ['db' => 'Expired',   'label' => 'Mark as Expired'],
            ['db' => 'Cancelled', 'label' => 'Cancel'],
        ],
        'Expired' => [['db' => 'Sent', 'label' => 'Reactivate']],
    ],
    'salesreturn'   => [
        'Draft'    => [['db' => 'Approved',  'label' => 'Approve Return']],
        'Approved' => [['db' => 'Cancelled', 'label' => 'Cancel']],
    ],
    'purchasereturn'=> [
        'Draft'    => [['db' => 'Approved',  'label' => 'Approve Return']],
        'Approved' => [['db' => 'Cancelled', 'label' => 'Cancel']],
    ],
    'expense' => [
        'Pending' => [
            ['db' => 'Paid',      'label' => 'Mark as Paid'],
            ['db' => 'Partial',   'label' => 'Record Partial Payment'],
            ['db' => 'Cancelled', 'label' => 'Cancel Expense'],
        ],
        'Partial' => [
            ['db' => 'Paid',      'label' => 'Mark as Paid'],
            ['db' => 'Cancelled', 'label' => 'Cancel Expense'],
        ],
    ],
    'indirectincome' => [
        'Pending' => [
            ['db' => 'Received',  'label' => 'Mark as Received'],
            ['db' => 'Partial',   'label' => 'Record Partial Receipt'],
            ['db' => 'Cancelled', 'label' => 'Cancel Income'],
        ],
        'Partial' => [
            ['db' => 'Received',  'label' => 'Mark as Received'],
            ['db' => 'Cancelled', 'label' => 'Cancel Income'],
        ],
    ],
];

$moduleTransitions = $statusTransitions[$moduleContext] ?? [];
