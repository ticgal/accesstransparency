# Changelog for AccessTransparency

## [2.0.0-beta.1] - 2026-10-09
### Security
- A document download could be served without being recorded: an id with extra characters or leading zeros (`docid=5x` serves document 5), an array parameter (`itemtype[]`, `tickets_id[]`), or a High-Level API path with another case, extra slashes or an encoded id. The document and the API route are now resolved the way the core resolves them
- Saving the plugin settings requires re-authentication, like GLPI setup
- The Document and Profile tab classes are no longer database itemtypes: generic accesses by itemtype no longer query tables that do not exist

### Changed
- GLPI 12 support (requires GLPI 12.0)
- Classes moved to `src/` with the `GlpiPlugin\Accesstransparency` namespace. Their stored itemtype (automatic actions, display preferences...) is renamed on update
- CSV exports are built without `league/csv` (removed from GLPI 12) and start with a UTF-8 BOM, like the core exports
- GLPI 12 asks for re-authentication to read users: the Document tab, its CSV and the "opened from" item only show a name, so they keep checking the rights and the entity but not the re-authentication. The User CSV export asks for it, like the User form
- Unique Composer autoloader suffix: GLPI 12 does not load a plugin whose autoloader class collides with another plugin's
- PHPStan configuration works both locally and in CI, without the generic "class not found" ignores

## [1.3.1] - 2026-10-07
### Changed
- New installations keep the records for 12 months by default instead of keeping them all (existing installations keep their setting)
- The configuration page states that the core log and event purge settings do not apply to the records kept by the plugin
- The records of a user are deleted when the user is purged
- Update locales

### Security
- User tab, its CSV and single-item reads require the core `logs` right for item history rows and the `system_logs` right for event rows, on top of the plugin right
- Document downloads are recorded by the script that serves the request (a trailing path segment no longer skips the record) and for `GET /api.php/Management/Document/{id}/Download` (High-Level API); the raw download of the legacy REST API remains untracked
- A download made while impersonating is recorded against the impersonator, and the exclusion list is checked for both accounts
- The impersonated user is added to a history row only when the whole user name is the translated "impersonated by" sentence (any core language), so renaming a user can no longer copy their actions into another user's trail

### Fixed
- A history row whose source `glpi_logs` entry was purged by the core no longer breaks the User tab: the linked itemtype is now stored at ingestion (backfilled on update for the existing rows), and the actions that need it show the "not available" placeholder when it is unknown
- The automatic actions are registered when the plugin is installed or updated instead of on every request

## [1.3.0] - 2026-10-06
### Added
- Server-side tracking of document downloads, whatever the way the document is opened
- Item a document was opened from (ticket, change...) on the Document and User tabs
- Excluded logins: nothing is recorded for the listed accounts (e.g. service or inventory accounts)
- CSV export of the User and Document tabs, keeping the active filters
- Impersonation, massive action and setup events in the user history
- Migration of the document accesses of previous versions into the logs table
- Update locales

### Security
- Escape event messages before display (stored XSS through the failed login message)
- Check the plugin right and the item visibility on the Document tab and its content
- Hide the User tab without the plugin right
- Hide details of items the viewer cannot read (entity isolation)
- Remove the AJAX endpoint that allowed forging document access records
- Store and backfill the itemtype of events so their item visibility is checked; hide events whose item is unknown
- Events of unresolvable or removed itemtypes (e.g. of a disabled plugin) are hidden; only core "system" events are global
- Document accesses are recorded only when the file is actually served (exact script path, GET, successful response); the item it was opened from is kept only if it exists, the user can read it and the document is linked to it
- Document tab, its user filter and its CSV no longer show users of other entities the viewer can't read
- Close generic access to the log records (legacy REST API, search engine): they are only readable through the plugin tabs
- CSV exports require the same User/Document read right as the tabs
- Neutralise spreadsheet formulas in CSV exports and limit exports to 10,000 rows
- Attribute events to users only on whole-word login matches
- Attribute history entries only to the real actor id (and the impersonated user, verified against current names): ids typed in a display name are ignored

### Bugfix
- Log purge no longer deletes every record when the retention is not set
- Log ingestion no longer stalls on records that cannot be attributed to a user
- Database changes of upgrades are now applied (missing executeMigration())
- Automatic actions are removed on uninstall
- Faster User tab and purge (composite index, single DELETE)
- User tab no longer crashes when a record refers to an item of a disabled plugin (e.g. a Charges rule criterion)
- Event itemtypes are stored with their declared class name case
- Downloads from the ticket, change and problem timelines now keep the item they were opened from (they link with tickets_id/changes_id/problems_id)
- Log ingestion commits each batch of rows with its cursor: an interrupted run no longer loses nor duplicates rows
- Migration of the document accesses of previous versions is atomic and can be retried without duplicates
- Tab and CSV filters only accept known values (malformed filters no longer cause errors)
- Configuration only accepts the form fields and valid retention values; ingestion cursors can't be changed from the form

## [1.2.0] - 2026-07-03
### Added
- Document access tracking for documents accessed by users
- View of tracking information like historical data, event logs, and opened document
- Consolidate logs into a single table

## [1.1.0] - 2026-02-05
### Bugfix
- Fix RAM Consumption

## [1.0.1] - 2025-12-19
### Bugfix
- Fix users filters

## [1.0.0] - 2025-12-19
### Added
- Initial release