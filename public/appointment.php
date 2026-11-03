<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/core/functions.php';

// The blueprint sends all consultation requests to Vision Plus. Preserve the
// doctor-site source in UTMs rather than collecting an enquiry that is not
// connected to the clinic's CRM.
header('Cache-Control: no-store');
redirect(visionplus_booking_url('book-appointment'));
