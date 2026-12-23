<?php
if (!defined('HTMLY') || !is_file(__DIR__ . '/Markup.php')) {
    return;
}
require_once __DIR__ . '/Markup.php';

(static function () {
    $html = ob_get_contents();
    if ($html === false) {
        return;
    }
    $host = theme_config('plandalf_host') ?? 'admin.plandalf.dev';
    $result = PlandalfHTMLy\Markup::page(
        $html,
        $host === '' ? 'admin.plandalf.dev' : (is_string($host) ? $host : ''),
        theme_config('plandalf_mode') === 'Test' ? 'test' : 'live',
        theme_config('plandalf_always') === '1',
        login()
    );
    ob_clean();
    echo $result;
})();
