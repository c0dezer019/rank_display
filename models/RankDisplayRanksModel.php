<?php

defined('BASEPATH') or exit('No direct script access allowed');

if (! class_exists('Ranks_model', false)) {
	require_once APPPATH.'models/Ranks_model.php';
}

/**
 * Ranks_model that copes with characters that have no rank. Installed over
 * $ci->ranks and $ci->rank by init.php.
 */
class RankDisplayRanksModel extends Ranks_model
{
	/**
	 * Core returns false when no rank matches (always the case for a NULL
	 * rank), but callers that ask for several fields index the result as an
	 * array. Return those fields as empty strings instead.
	 */
	public function get_rank($id = '', $return = '')
	{
		$rank = parent::get_rank($id, $return);

		if ($rank === false && is_array($return)) {
			return array_fill_keys($return, '');
		}

		return $rank;
	}
}
