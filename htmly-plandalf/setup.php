<?php
if (PHP_SAPI !== 'cli') {
    exit;
}
require_once __DIR__ . '/Markup.php';
use PlandalfHTMLy\Markup;

$action = $argv[1] ?? '';
$root = dirname(__DIR__);
$theme = $root . '/themes/tailwind/';
$layout = $theme . 'layout.html.php';
$file = $theme . 'theme.json';
if (!in_array($action, ['install', 'remove'], true) || !is_file($file) || !is_file($layout)
    || basename(__DIR__) !== 'htmly-plandalf') {
    throw new RuntimeException("Run php htmly-plandalf/setup.php install or remove from the HTMLy root. Tailwind required.\n");
}
$data = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
$source = file_get_contents($layout);
$hook = <<<'HOOK'
<?php /* Plandalf Checkouts */
if (is_file(dirname(__DIR__, 2) . '/htmly-plandalf/partial.php')) {
    include dirname(__DIR__, 2) . '/htmly-plandalf/partial.php';
}
?>
HOOK;
$source = str_replace("\n" . $hook, '', $source);
if (str_contains($source, '/* Plandalf Checkouts */') || !str_ends_with(trim($source), '</html>')) {
    throw new RuntimeException('Check the custom layout before installing.');
}
$fields = [
    ['name'=>'plandalf_host', 'label'=>'Plandalf host', 'type'=>'text',
        'info'=>'Default admin.plandalf.dev. ' . Markup::HELP],
    ['name'=>'plandalf_mode', 'label'=>'Default mode', 'type'=>'select',
        'options'=>array_values(Markup::MODES), 'info'=>htmlspecialchars(Markup::TEST, ENT_QUOTES)],
    ['name'=>'plandalf_always', 'label'=>'Load on every page', 'type'=>'checkbox',
        'info'=>'Off by default. Otherwise only pages with elements load the script.'],
];
$keys = array_column($fields, 'name');
$data['settings'] = array_values(array_filter($data['settings'], static function ($field) use ($keys) {
    return !in_array($field['name'], $keys, true);
}));
if ($action === 'install') {
    $source .= "\n" . $hook;
    array_push($data['settings'], ...$fields);
}
function replaceFile(string $path, string $text): void
{
    $tmp = tempnam(dirname($path), 'pd-');
    if (file_put_contents($tmp, $text) !== strlen($text) || !chmod($tmp, fileperms($path) & 0777)
        || !rename($tmp, $path)) {
        throw new RuntimeException('Could not update ' . basename($path));
    }
}
replaceFile($file, json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n");
replaceFile($layout, $source);
foreach (glob($root . '/cache/page/*.cache') as $page) {
    if (!unlink($page)) {
        throw new RuntimeException('Clear the HTMLy page cache.');
    }
}
echo "Plandalf $action complete.\n";
