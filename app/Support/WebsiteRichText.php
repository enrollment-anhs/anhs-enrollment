<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class WebsiteRichText
{
    public static function sanitize(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?><div id="website-rich-text-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $document->getElementById('website-rich-text-root');
        if (! $root) {
            return strip_tags($html);
        }

        self::cleanChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return $output;
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        $allowed = ['p', 'br', 'strong', 'b', 'em', 'i', 'ul', 'ol', 'li', 'h2', 'h3', 'div', 'font'];

        for ($index = $parent->childNodes->length - 1; $index >= 0; $index--) {
            $node = $parent->childNodes->item($index);
            if (! $node instanceof DOMElement) {
                continue;
            }

            self::cleanChildren($node);

            if (! in_array(strtolower($node->tagName), $allowed, true)) {
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }

            for ($attributeIndex = $node->attributes->length - 1; $attributeIndex >= 0; $attributeIndex--) {
                $attribute = $node->attributes->item($attributeIndex);
                $isFontSize = strtolower($node->tagName) === 'font'
                    && strtolower($attribute->name) === 'size'
                    && preg_match('/^[1-7]$/', $attribute->value);
                if (! $isFontSize) {
                    $node->removeAttribute($attribute->name);
                }
            }
        }
    }
}
