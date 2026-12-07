# Authorization

## Permissions

Name            | Description
----------------|------------
nagvis/overview | NagVis general overview
nagvis/edit     | Modify existing NagVis maps allowed by the map filter
nagvis/admin    | Edit all maps, manage maps and shared resources, and edit global configuration

## Restrictions

Name              | Description
------------------|------------
nagvis/map/filter | Comma-separated set of case insensitive map name patterns (wildcard: \*) a role is allowed to view and, with nagvis/edit, edit

Editors can modify existing maps and their objects. The map-management dialog
for creating, importing, renaming, and deleting maps requires `nagvis/admin`.
Map management, shared shapes and backgrounds, overview
editing, map HTML editing, and main configuration editing require `nagvis/admin`.
Administrators do not also need `nagvis/edit` to edit maps.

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
