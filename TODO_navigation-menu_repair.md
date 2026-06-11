# TODO - Repair resources/views/navigation-menu.blade.php

## Step 1
- Fix incomplete/broken Blade file causing `ParseError: unexpected end of file`.

## Step 2
- Replace navigation-menu.blade.php with the last known good full copy from TMP_navigation-menu_backup_before_fix.blade.php (after verifying it is complete).

## Step 3
- If TMP copy still has issues, re-apply minimal fixes around the `@if/@endif` blocks for Admin section.

## Step 4
- Run a quick Blade syntax check via artisan cache/view clear (or any available compile step).

## Step 5
- Re-test the “Offre” visualization route(s).

