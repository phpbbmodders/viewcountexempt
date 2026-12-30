<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\viewcountexempt\acp;

/**
 * ACP module information
 */
class main_info
{
	public function module()
	{
		return [
			'filename'	=> '\phpbbmodders\viewcountexempt\acp\main_module',
			'title'		=> 'ACP_VIEWCOUNTEXEMPT',
			'modes'		=> [
				'settings'	=> [
					'title'	=> 'ACP_VIEWCOUNTEXEMPT_SETTINGS',
					'auth'	=> 'ext_phpbbmodders/viewcountexempt && acl_a_board',
					'cat'	=> ['ACP_VIEWCOUNTEXEMPT'],
				],
			],
		];
	}
}
