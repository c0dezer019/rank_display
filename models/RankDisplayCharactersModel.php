<?php

defined('BASEPATH') or exit('No direct script access allowed');

if (! class_exists('Characters_model', false)) {
	require_once APPPATH.'models/Characters_model.php';
}

/**
 * Characters_model with ranks switched off. Installed over $ci->char by
 * init.php, so no files in the Nova application folder are touched.
 */
class RankDisplayCharactersModel extends Characters_model
{
	/**
	 * Characters are created without a rank (NULL), whichever path creates
	 * them (create form, join application, install).
	 */
	public function create_character($data = '')
	{
		if (! is_array($data)) {
			$data = array();
		}

		$data['rank'] = null;

		return parent::create_character($data);
	}

	/**
	 * Author names never include a rank, whatever the caller asks for. This
	 * covers posts, logs, news, wiki, messages, dropdowns and emails alike.
	 * With no rank requested the parent does not join ranks at all.
	 */
	public function get_character_name($character = '', $showRank = false, $showShortRank = false, $showBioLink = false)
	{
		return parent::get_character_name($character, false, false, $showBioLink);
	}

	public function get_characters_for_position($position = '', $order = '')
	{
		$this->db->from('characters');
		$this->db->join('ranks', 'ranks.rank_id = characters.rank', 'left');
		$this->db->where('crew_type !=', 'pending');
		$this->db->where('position_1', $position);
		$this->db->or_where('position_2', $position);

		if (! empty($order)) {
			if (is_array($order)) {
				foreach ($order as $field => $order) {
					$this->db->order_by($field, $order);
				}
			}
		}

		return $this->db->get();
	}

	public function get_coc()
	{
		$this->db->from('coc');
		$this->db->join('characters', 'characters.charid = coc.coc_crew');
		$this->db->join('positions', 'positions.pos_id = characters.position_1');
		$this->db->join('ranks', 'ranks.rank_id = characters.rank', 'left');
		$this->db->order_by('coc_order', 'asc');

		return $this->db->get();
	}
}
