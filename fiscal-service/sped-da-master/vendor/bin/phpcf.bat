@ECHO OFF
setlocal DISABLEDELAYEDEXPANSION
SET BIN_TARGET=%~dp0/../wapmorgan/php-code-fixer/bin/phpcf
php "%BIN_TARGET%" %*
