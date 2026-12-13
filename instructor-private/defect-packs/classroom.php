<?php

$webDefects = require __DIR__.'/lab01.php';

return [
    ...$webDefects,
    'unit_credit_limit_comparison' => true,
    'unit_schedule_touching_conflict' => true,
    'unit_prerequisite_duplicate_result' => true,
    'unit_credit_balance_rounding' => true,
    'unit_installment_remainder_order' => true,
    'integration_registration_check_order' => true,
];
