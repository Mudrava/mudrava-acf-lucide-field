<?php
/**
 * Structural and rendering checks for every generated icon record.
 */

use PHPUnit\Framework\TestCase;

class GeneratedDataTest extends TestCase
{
    private function sets(): array
    {
        return array(
            array('lucide', 'icons.json', 'sprite.svg'),
            array('simple', 'brand-icons.json', 'brand-sprite.svg'),
        );
    }

    public function testIndexesAndTagsMatchEveryCatalogEntry(): void
    {
        $errors = array();
        $expected_counts = array('lucide' => 2184, 'simple' => 3478);

        foreach ($this->sets() as $set) {
            list($source, $json_file, $sprite_file) = $set;
            $index = mudrava_lucide_field_data($source . '-index');
            $this->assertSame($expected_counts[$source], count($index), $source . ': unexpected icon count');
            $tags = mudrava_lucide_field_data($source . '-tags');
            $json = mudrava_lucide_field_read_json($json_file);
            $sprite = (string) file_get_contents(MUDRAVA_LUCIDE_FIELD_PATH . 'assets/' . $sprite_file);
            $index_keys = array_keys($index);
            $tag_keys = array_keys($tags);
            $json_keys = array_keys($json);
            sort($index_keys);
            sort($tag_keys);
            sort($json_keys);

            if ($index_keys !== $json_keys || $tag_keys !== $json_keys) {
                $errors[] = $source . ': catalog, tags and index keys differ';
            }

            foreach ($index as $name => $meta) {
                if (!is_array($meta) || count($meta) < 2) {
                    $errors[] = $source . ':' . $name . ': invalid index record';
                    continue;
                }

                $offset = (int) $meta[0];
                $length = (int) $meta[1];

                if ($offset < 0 || $length <= 0 || $offset + $length > strlen($sprite)) {
                    $errors[] = $source . ':' . $name . ': invalid byte range';
                    continue;
                }

                $slice = mudrava_lucide_field_read_sprite_slice($sprite_file, $offset, $length);

                if ('' === $slice || false !== strpos($slice, '</symbol>')) {
                    $errors[] = $source . ':' . $name . ': invalid byte slice';
                }
            }
        }

        $this->assertSame(array(), array_slice($errors, 0, 20), implode("\n", $errors));
    }

    public function testEveryBundledSymbolIsAvailableAndSanitized(): void
    {
        $errors = array();

        foreach ($this->sets() as $set) {
            list($source) = $set;
            $index = mudrava_lucide_field_data($source . '-index');

            foreach (array_keys($index) as $name) {
                $symbol = mudrava_lucide_field_get_symbol($source, (string) $name);

                if ('' === $symbol) {
                    $errors[] = $source . ':' . $name . ': empty symbol';
                    continue;
                }

                if (preg_match('/<(?:script|image|foreignobject|use)\b|\son[a-z]+\s*=|\b(?:href|xlink:href)\s*=|url\s*\(/i', $symbol)) {
                    $errors[] = $source . ':' . $name . ': unsafe symbol markup';
                }
            }
        }

        $this->assertSame(array(), array_slice($errors, 0, 20), implode("\n", $errors));
    }

    public function testEveryCompatibilityAliasResolvesToAnExistingIcon(): void
    {
        $aliases = mudrava_lucide_field_read_json('compat-aliases.json');
        $errors = array();

        foreach ($aliases as $old => $replacement) {
            if (!is_string($replacement) || '' === $replacement) {
                $errors[] = $old . ': empty replacement';
                continue;
            }

            if (!mudrava_lucide_field_symbol_exists('lucide', $replacement)) {
                $errors[] = $old . ': missing replacement ' . $replacement;
            }

            $expected = mudrava_lucide_field_symbol_exists('lucide', (string) $old) ? (string) $old : $replacement;
            $resolved = mudrava_lucide_field_resolve_icon('lucide:' . $old);

            if ('lucide' !== $resolved['source'] || $expected !== $resolved['name']) {
                $errors[] = $old . ': unexpected resolution ' . $resolved['source'] . ':' . $resolved['name'];
            }
        }

        $this->assertSame(array(), array_slice($errors, 0, 20), implode("\n", $errors));
    }
}
