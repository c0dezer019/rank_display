<?php

$this->event->listen(['template', 'render', 'output'], function($event) {
	$path = dirname(__FILE__).'/../assets/js/hide_ranks.js';
	$script = file_get_contents($path);
	if ($script === false) {
		return;
	}

	$rankNames = array();
	$characterRankLabels = array();
	$ci =& get_instance();
	$ci->load->model('ranks_model', 'rank_display_ranks');
	$ranks = $ci->rank_display_ranks->get_ranks('', '');
	foreach ($ranks->result() as $rank) {
		if (! empty($rank->rank_name)) {
			$rankNames[] = html_entity_decode($rank->rank_name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		}
		if (! empty($rank->rank_short_name)) {
			$rankNames[] = html_entity_decode($rank->rank_short_name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		}
	}
	$rankNames = array_values(array_unique($rankNames));

	$ci->db->select('ranks.rank_name, ranks.rank_short_name, characters.first_name, characters.last_name, characters.suffix');
	$ci->db->from('characters');
	$ci->db->join('ranks', 'ranks.rank_id = characters.rank');
	$characterRanks = $ci->db->get();
	foreach ($characterRanks->result() as $character) {
		$nameParts = array_filter(array(
			html_entity_decode($character->first_name, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
			html_entity_decode($character->last_name, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
			html_entity_decode($character->suffix, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
		));
		$name = implode(' ', $nameParts);
		if ($name === '') {
			continue;
		}

		foreach (array($character->rank_name, $character->rank_short_name) as $rankName) {
			$rankName = html_entity_decode((string) $rankName, ENT_QUOTES | ENT_HTML5, 'UTF-8');
			if ($rankName !== '') {
				$characterRankLabels[] = array(
					'display' => $rankName.' '.$name,
					'name' => $name,
				);
			}
		}
	}
	$rankNamesJson = json_encode($rankNames, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$rankNamesJson = ($rankNamesJson === false) ? '[]' : $rankNamesJson;
	$characterRankLabelsJson = json_encode($characterRankLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	$characterRankLabelsJson = ($characterRankLabelsJson === false) ? '[]' : $characterRankLabelsJson;
	$script = 'window.rankDisplayNames = '.$rankNamesJson.';window.characterRankDisplayLabels = '.$characterRankLabelsJson.';'.$script;

	$tag = '<script type="text/javascript">'.$script.'</script>';
	if (strpos($event['output'], '</body>') !== false) {
		$event['output'] = str_replace('</body>', $tag.'</body>', $event['output']);
	} else {
		$event['output'] .= $tag;
	}
});
