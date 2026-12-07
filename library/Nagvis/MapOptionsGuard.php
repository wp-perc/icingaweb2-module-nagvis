<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Nagvis;

/**
 * Detects NagVis requests that change map options
 *
 * Map options, including the background image, are stored in the map's global object, which always has the id 0.
 */
class MapOptionsGuard
{
    /** @var string Style hiding the "Map Options" entry of the map's edit menu */
    const MENU_ENTRY_STYLE = '<style>'
        . 'li:has(> a[onclick*="act=addModify"][onclick*="object_id=0\'"]) { display: none; }'
        . ' a[onclick*="act=addModify"][onclick*="object_id=0\'"] { display: none; }'
        . '</style>';

    /**
     * Hide the map options menu entry in NagVis pages
     *
     * Meant to be used as output buffer callback. Output without an HTML head, e.g. JSON, remains unchanged.
     *
     * @param   string  $output
     *
     * @return  string
     */
    public static function hideMenuEntry($output)
    {
        $headEnd = stripos($output, '</head>');
        if ($headEnd === false) {
            return $output;
        }

        return substr_replace($output, static::MENU_ENTRY_STYLE, $headEnd, 0);
    }

    /**
     * Get whether the request changes the options of a map
     *
     * NagVis reads parameters from different superglobals, so all of them are checked.
     *
     * @param   array   $get
     * @param   array   $post
     * @param   array   $request
     *
     * @return  bool
     */
    public static function isMapOptionsChange(array $get, array $post, array $request)
    {
        $sources = array($get, $post, $request);

        if (! static::matches($sources, 'mod', array('map'))) {
            return false;
        }

        if (static::matches($sources, 'act', array('addmodify'))) {
            $targetsGlobal = static::matches($sources, 'object_id', array('0'))
                || static::matches($sources, 'clone_id', array('0'))
                || static::matches($sources, 'type', array('global'));

            // "Modify view" may still change the current view or the user's personal settings
            $changesOnlyView = static::matches($sources, 'mode', array('view_params'), true)
                && ! static::matches($sources, 'mode', array('view_params'), false, true)
                && ! static::isTrue($sources, 'perm');

            return $targetsGlobal && ! $changesOnlyView;
        }

        if (static::matches($sources, 'act', array('modifyobject'))) {
            return static::matches($sources, 'id', array('0'))
                || static::matches($sources, 'type', array('global'));
        }

        if (static::matches($sources, 'act', array('deleteobject'))) {
            return static::matches($sources, 'id', array('0'));
        }

        return false;
    }

    /**
     * Get whether a parameter matches one of the given values in any source
     *
     * @param   array[] $sources
     * @param   string  $name
     * @param   array   $values         Lowercase values
     * @param   bool    $caseSensitive
     * @param   bool    $negate         Whether to look for a value not matching instead
     *
     * @return  bool
     */
    protected static function matches(array $sources, $name, array $values, $caseSensitive = false, $negate = false)
    {
        foreach ($sources as $source) {
            if (! array_key_exists($name, $source)) {
                continue;
            }

            $value = $source[$name];
            $matches = is_scalar($value)
                && in_array($caseSensitive ? (string) $value : strtolower((string) $value), $values, true);
            if ($matches !== $negate) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get whether a parameter is set to a truthy value in any source
     *
     * @param   array[] $sources
     * @param   string  $name
     *
     * @return  bool
     */
    protected static function isTrue(array $sources, $name)
    {
        foreach ($sources as $source) {
            if (isset($source[$name]) && (bool) $source[$name]) {
                return true;
            }
        }

        return false;
    }
}
