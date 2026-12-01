<?php

// Generated from design/statuses.json. Do not edit.
return [
    'return' => [
        'Received' => [
            'label' => 'Received',
            'tone' => 'info',
            'icon' => 'info',
            'description' => 'Vehicle has been received at the branch.',
            'allowedActions' => ['begin-inspection']
        ],
        'Inspection' => [
            'label' => 'Inspection in progress',
            'tone' => 'warning',
            'icon' => 'circle-alert',
            'description' => 'Vehicle return inspection is in progress.',
            'allowedActions' => ['complete-return']
        ],
        'Completed' => [
            'label' => 'Completed',
            'tone' => 'success',
            'icon' => 'circle-check',
            'description' => 'Return workflow is complete.',
            'allowedActions' => []
        ]
    ],
    'reinspectionRequest' => [
        'Requested' => [
            'label' => 'Reinspection requested',
            'tone' => 'warning',
            'icon' => 'circle-alert',
            'description' => 'A reinspection has been requested.',
            'allowedActions' => ['start-reinspection', 'cancel-request']
        ],
        'InProgress' => [
            'label' => 'Reinspection in progress',
            'tone' => 'info',
            'icon' => 'info',
            'description' => 'A reinspection is being performed.',
            'allowedActions' => ['submit-reinspection']
        ],
        'Submitted' => [
            'label' => 'Reinspection submitted',
            'tone' => 'success',
            'icon' => 'circle-check',
            'description' => 'Reinspection results were submitted.',
            'allowedActions' => ['close-request']
        ],
        'Closed' => [
            'label' => 'Reinspection closed',
            'tone' => 'neutral',
            'icon' => 'check',
            'description' => 'Reinspection request is closed.',
            'allowedActions' => []
        ],
        'Cancelled' => [
            'label' => 'Reinspection cancelled',
            'tone' => 'neutral',
            'icon' => 'x',
            'description' => 'Reinspection request was cancelled.',
            'allowedActions' => []
        ]
    ],
    'damageSeverity' => [
        'minor' => [
            'label' => 'Minor damage',
            'tone' => 'info',
            'icon' => 'info',
            'description' => 'Minor damage requires review.',
            'allowedActions' => ['review-assessment']
        ],
        'moderate' => [
            'label' => 'Moderate damage',
            'tone' => 'warning',
            'icon' => 'circle-alert',
            'description' => 'Moderate damage requires assessment.',
            'allowedActions' => ['assess-charge']
        ],
        'major' => [
            'label' => 'Major damage',
            'tone' => 'error',
            'icon' => 'circle-alert',
            'description' => 'Major damage requires priority assessment.',
            'allowedActions' => ['assess-charge', 'notify-office']
        ]
    ],
    'yardWorkflow' => [
        'return_due' => [
            'label' => 'Awaiting inspection',
            'tone' => 'info',
            'icon' => 'info',
            'description' => 'Return is ready for the Yard inspection.',
            'allowedActions' => ['begin-inspection']
        ],
        'inspection' => [
            'label' => 'Inspection saved',
            'tone' => 'warning',
            'icon' => 'circle-alert',
            'description' => 'Inspection is saved and awaits confirmation.',
            'allowedActions' => ['confirm-inspection']
        ],
        'damage_review' => [
            'label' => 'Damage review',
            'tone' => 'warning',
            'icon' => 'circle-alert',
            'description' => 'Damage needs Office assessment.',
            'allowedActions' => ['send-to-office']
        ],
        'submitting' => [
            'label' => 'Ready to submit',
            'tone' => 'info',
            'icon' => 'info',
            'description' => 'Submission is ready to finalize.',
            'allowedActions' => ['finalize']
        ],
        'completed' => [
            'label' => 'Completed',
            'tone' => 'success',
            'icon' => 'circle-check',
            'description' => 'Clean return is complete.',
            'allowedActions' => []
        ],
        'sent_to_office' => [
            'label' => 'Sent to Office',
            'tone' => 'info',
            'icon' => 'info',
            'description' => 'Return awaits Office assessment.',
            'allowedActions' => []
        ],
        'reinspection_required' => [
            'label' => 'Reinspection requested',
            'tone' => 'warning',
            'icon' => 'circle-alert',
            'description' => 'A second inspection has been requested.',
            'allowedActions' => ['start-reinspection']
        ],
        'reinspection_in_progress' => [
            'label' => 'Reinspection in progress',
            'tone' => 'info',
            'icon' => 'info',
            'description' => 'Reinspection has started.',
            'allowedActions' => ['submit-reinspection']
        ],
        'reinspection_completed' => [
            'label' => 'Reinspection submitted',
            'tone' => 'success',
            'icon' => 'circle-check',
            'description' => 'Reinspection result is saved.',
            'allowedActions' => []
        ]
    ]
];
