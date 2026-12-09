# Authorization

## Permissions

Name            | Description
----------------|------------
nagvis/overview | NagVis general overview
nagvis/edit     | Modify objects on existing NagVis maps allowed by the map filter
nagvis/admin    | Edit all maps and map options, manage maps and shared resources, and edit global configuration

## Restrictions

Name              | Description
------------------|------------
nagvis/map/filter | Comma-separated set of case insensitive map name patterns (wildcard: \*) a role is allowed to view and, with nagvis/edit, edit

Editors can modify existing maps and their objects. The map-management dialog
for creating, importing, renaming, and deleting maps requires `nagvis/admin`.
Map management, shared shapes and backgrounds, overview editing, and main
configuration editing require `nagvis/admin`.
Administrators do not also need `nagvis/edit` to edit maps.

NagVis 1.9.49 requires `Map/editHtml` on `*` to save any object, including
hosts and lines. The module grants it to editors who can edit at least one map.
This does not expand which maps they can edit, but it does allow them to add
HTML or JavaScript to objects on those maps. Only grant `nagvis/edit` to users
you trust to add content that can run in a map viewer's browser.

Changing map options, such as the background image, also requires `nagvis/admin`.
NagVis permissions cannot separate map options from map objects, so this module
rejects those requests itself, through the `init.inc.php` file loaded by the
[PHP code integration](02-Installation.md), and hides the "Map Options" menu
entry from editors. Editors can still use "Modify view"
to change the current view or save it to their personal settings, but cannot
save it to the map.

NagVis's worldmap "save as new map" operation checks map editing permission
rather than map creation permission. Editors can therefore still clone editable
worldmaps; preventing this requires a NagVis-side permission change.

The map filter identifies an editor's assigned maps; map creators are not tracked.
For example, `team-a-*` allows editing only existing maps with that name prefix.
If no map filter is configured, an editor can edit all maps. If a configured filter
matches no maps, an editor cannot edit any maps.

The map filter still restricts viewing for administrators, but their map editing
and management permissions are unrestricted. `nagvis/overview` remains required
to view the overview. User and role management, password changes, NagVis logout,
and action execution remain unavailable through this integration.

See the [NagVis permission documentation](https://docs.nagvis.org/1.9/en_US/authorisation_roles_perms.html)
for the module/action/object permission model.
