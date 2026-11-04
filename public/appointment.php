<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

// Send consultation requests to the clinic's appointment system and preserve
// the doctor-site source in UTMs.
header('Cache-Control: no-store');
redirect(visionplus_booking_url('book-appointment'));
