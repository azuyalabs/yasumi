<?php

declare(strict_types = 1);

/**
 * This file is part of the 'Yasumi' package.
 *
 * The easy PHP Library for calculating holidays.
 *
 * Copyright (c) 2015 - 2026 AzuyaLabs
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @author Sacha Telgenhof <me at sachatelgenhof dot com>
 */

// Regenerates the ISO3166-2 to provider map in src/Yasumi/data/providers.php.

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$base = $root . '/src/Yasumi/Provider/';
$providers = [];

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS)
);

/** @var SplFileInfo $file */
foreach ($files as $file) {
    if ('php' !== $file->getExtension()) {
        continue;
    }

    $provider = str_replace('/', '\\', substr($file->getPathname(), \strlen($base), -4));
    $class = new ReflectionClass('Yasumi\\Provider\\' . $provider);

    if (! $class->isInstantiable() || ! $class->hasConstant('ID')) {
        continue;
    }

    // Czechia is an alias for the Czech Republic; the map pins CZ to CzechRepublic.
    if ('Czechia' === $class->getShortName()) {
        continue;
    }

    $id = (string) $class->getConstant('ID');

    if (isset($providers[$id])) {
        throw new RuntimeException(sprintf('Duplicate ISO3166-2 code "%s" in "%s" and "%s".', $id, $providers[$id], $provider));
    }

    $providers[$id] = str_replace('\\', '/', $provider);
}

ksort($providers);

$content = <<<'PHP'
<?php

declare(strict_types = 1);

/**
 * This file is part of the 'Yasumi' package.
 *
 * The easy PHP Library for calculating holidays.
 *
 * Copyright (c) 2015 - 2026 AzuyaLabs
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @author Sacha Telgenhof <me at sachatelgenhof dot com>
 */

// Map of ISO3166-2 codes to holiday providers. Keep in sync with the provider classes.
return [
PHP;

$content .= "\n";

foreach ($providers as $id => $provider) {
    $content .= sprintf("    %s => %s,\n", var_export($id, true), var_export($provider, true));
}

$content .= "];\n";

$path = $root . '/src/Yasumi/data/providers.php';
file_put_contents($path, $content);

printf("Wrote %d providers to %s.\n", \count($providers), $path);
