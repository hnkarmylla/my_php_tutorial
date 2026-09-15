<?php
// ===================================================
// TUTORIAL #14: Include & Require
// - 'include': Pulls external file; outputs WARNING if missing and continues script.
// - 'require': Pulls external file; outputs FATAL ERROR if missing and stops script.
// ===================================================

include('tuto11_continue_break.php');
require('tuto12_functions.php');

echo 'end of script';
