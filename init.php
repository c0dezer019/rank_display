<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once dirname(__FILE__).'/controllers/Installer.php';
require_once dirname(__FILE__).'/events/hide_ranks.php';

// Remove the settings row and subnav item left by older versions.
(new \RankDisplayInstaller())->install();

// Extensions initialize after the controller constructor, so Nova has already
// loaded the characters model as $ci->char. Replace those instances with the
// overrides. The ranks model is loaded under both aliases Nova uses, so later
// $this->load->model() calls for them are no-ops and keep the override.
require_once dirname(__FILE__).'/models/RankDisplayCharactersModel.php';
require_once dirname(__FILE__).'/models/RankDisplayRanksModel.php';

$ci =& get_instance();
$overrides = array(
	'char' => array('characters_model', '\\RankDisplayCharactersModel'),
	'ranks' => array('ranks_model', '\\RankDisplayRanksModel'),
	'rank' => array('ranks_model', '\\RankDisplayRanksModel'),
);
foreach ($overrides as $alias => $override) {
	if (! isset($ci->$alias)) {
		$ci->load->model($override[0], $alias);
	}
	if (! ($ci->$alias instanceof $override[1])) {
		$ci->$alias = new $override[1]();
	}
}
