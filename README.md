# Rank Display Extension

Hides ranks whenever the extension is enabled. There are no settings and no admin page. A small DOM script removes rank images, rank form fields, rank-history tabs, rank catalogue links, and visible rank prefixes. It changes display only, with one schema change: `characters.rank` is set to `NULL DEFAULT NULL` so new characters are created with no rank (existing rank values are kept).

`init.php` replaces the `char`, `ranks` and `rank` models with overrides in `models/`; no Nova files are edited. `RankDisplayCharactersModel` forces `rank` to NULL in `create_character()` for every creation path, never includes a rank in `get_character_name()` (posts, logs, news, wiki, messages, dropdowns, emails), and LEFT JOINs ranks in `get_characters_for_position` and `get_coc`. `RankDisplayRanksModel::get_rank()` returns empty strings instead of `false` when asked for several fields of a missing rank.

Enable it in `application/config/extensions.php` by including `rank_display` in the `extensions.enabled` list. Remove it from that list to show ranks again.

Upgrading from older versions: `controllers/Installer.php` deletes the old `rank_display` row in `settings` and the "Rank Display" item in the admin subnav (`menu_items`) the first time Nova loads the extension. The shared `manageext` menu category is not touched. No other database migration is required.
