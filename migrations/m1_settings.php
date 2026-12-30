<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\viewcountexempt\migrations;

/**
 * Adds the permission, the settings and their ACP page.
 */
class m1_settings extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['viewcountexempt_authors']);
	}

	public static function depends_on()
	{
		return ['\phpbb\db\migration\data\v330\v330'];
	}

	public function update_data()
	{
		return [
			// Given to no user, group or role
			['permission.add', ['u_viewcountexempt']],

			// 1 = topic authors' views of their own topics don't count
			['config.add', ['viewcountexempt_authors', 0]],
			// 1 = administrators' views don't count
			['config.add', ['viewcountexempt_admins', 0]],

			['module.add', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_VIEWCOUNTEXEMPT']],
			['module.add', ['acp', 'ACP_VIEWCOUNTEXEMPT', [
				'module_basename'	=> '\phpbbmodders\viewcountexempt\acp\main_module',
				'modes'				=> ['settings'],
			]]],
		];
	}
}
