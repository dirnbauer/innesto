<?php

declare(strict_types=1);

namespace Webconsulting\Innesto\Registry;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Yaml\Yaml;

/**
 * Registers a grafted content block in the Innesto site set. Content Blocks
 * exposes every content block as a virtual site set named after the block
 * (e.g. "innesto/marquee"). As soon as ANY content block in an installation
 * is referenced that way — as Desiderio does for its elements —
 * the New Content Element wizard switches to allow-list mode per site and
 * hides every block that is not listed. Appending the block name to the set's
 * optionalDependencies is therefore a mandatory part of every graft.
 *
 * The block name is added as one new line, so comments, quoting and order in
 * the file stay as they were. Only a layout that cannot be extended line by
 * line (a flow list such as "[a, b]") is written anew from the parsed data.
 */
final readonly class SetRegistrar
{
    /**
     * @return bool true if the block is (now) registered in the set config
     */
    public function register(string $setConfigPath, string $blockName): bool
    {
        if (!is_file($setConfigPath)) {
            return false;
        }
        $raw = (string)file_get_contents($setConfigPath);
        $parsed = Yaml::parse($raw);
        if (!is_array($parsed)) {
            return false;
        }
        $dependencies = $parsed['optionalDependencies'] ?? [];
        if (!is_array($dependencies)) {
            return false;
        }
        if (in_array($blockName, $dependencies, true)) {
            return true;
        }
        $expected = $parsed;
        $expected['optionalDependencies'] = [...$dependencies, $blockName];
        $updated = $this->appendLine($raw, $blockName, array_key_exists('optionalDependencies', $parsed));
        if ($updated === null || Yaml::parse($updated) !== $expected) {
            $updated = Yaml::dump($expected, 4, 2);
        }
        new Filesystem()->dumpFile($setConfigPath, $updated);
        return true;
    }

    /**
     * Adds "- <block>" after the last item of the block-style optionalDependencies
     * list, with the indentation of that list, or appends the key when it is missing.
     * Returns null when the file has to be written anew.
     */
    private function appendLine(string $raw, string $blockName, bool $keyExists): ?string
    {
        $newline = str_contains($raw, "\r\n") ? "\r\n" : "\n";
        $item = '- ' . $blockName;
        if (!$keyExists) {
            $separator = $raw === '' || str_ends_with($raw, "\n") ? '' : $newline;
            return $raw . $separator . 'optionalDependencies:' . $newline . '  ' . $item . $newline;
        }
        $lines = preg_split('/\r?\n/', $raw) ?: [];
        $key = null;
        foreach ($lines as $index => $line) {
            if (preg_match('/^optionalDependencies:\s*(#.*)?$/', $line) === 1) {
                $key = $index;
                break;
            }
        }
        if ($key === null) {
            return null;
        }
        $insertAfter = $key;
        $indent = '  ';
        for ($index = $key + 1, $count = count($lines); $index < $count; $index++) {
            $line = $lines[$index];
            if (preg_match('/^(\s+)-\s/', $line, $match) === 1) {
                $insertAfter = $index;
                $indent = $match[1];
                continue;
            }
            if (trim($line) === '' || preg_match('/^\s+#/', $line) === 1) {
                continue;
            }
            break;
        }
        array_splice($lines, $insertAfter + 1, 0, [$indent . $item]);
        return implode($newline, $lines);
    }
}
