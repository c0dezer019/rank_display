<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Cleans up what older versions of this extension left behind: the
 * `rank_display` settings row and the "Rank Display" admin subnav item.
 * Safe to run on every request; it only deletes when a row still exists.
 *
 * Also makes sure `characters.rank` is nullable with a NULL default, so new
 * characters (create, join application, NPC) are saved with no rank instead of
 * a stale default. Existing rank values are not touched.
 *
 * The shared `manageext` menu category is left alone because other
 * extensions (e.g. Sim Central) put items in it.
 */
class RankDisplayInstaller
{
	public function install()
	{
		$ci =& get_instance();

		if ($ci->db->where('setting_key', 'rank_display')->count_all_results('settings') > 0) {
			$ci->db->delete('settings', array('setting_key' => 'rank_display'));
		}

		$link = 'extensions/rank_display/Manage/index';
		if ($ci->db->where('menu_link', $link)->count_all_results('menu_items') > 0) {
			$ci->db->delete('menu_items', array('menu_link' => $link));
		}

		$this->ensureNullableCharacterRank($ci);
	}

	/**
	 * Alter `characters.rank` to INT(10) NULL DEFAULT NULL only when it is not
	 * already nullable with a NULL default.
	 */
	private function ensureNullableCharacterRank($ci)
	{
		$table = $ci->db->dbprefix('characters');
		if (! $ci->db->table_exists('characters')) {
			return;
		}

		$column = $ci->db->query('SHOW COLUMNS FROM `'.$table.'` LIKE \'rank\'')->row();
		if (empty($column)) {
			return;
		}

		if (strtoupper($column->Null) === 'YES' && $column->Default === null) {
			return;
		}

		$ci->db->query('ALTER TABLE `'.$table.'` MODIFY `rank` INT(10) NULL DEFAULT NULL');
	}
}
