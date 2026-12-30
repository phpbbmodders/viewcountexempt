<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * ACP settings page [English]
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_VIEWCOUNTEXEMPT_SETTINGS_EXPLAIN'	=> 'Choose whose views are left out of topic view counts. The view and download counts of files attached to posts follow the same rules. To leave out other users or groups, give them the user permission “Views do not count in topic and attachment counts”.',
	'ACP_VIEWCOUNTEXEMPT_WHO'				=> 'Views that do not count',
	'ACP_VIEWCOUNTEXEMPT_AUTHORS'			=> 'Leave out topic authors',
	'ACP_VIEWCOUNTEXEMPT_AUTHORS_EXPLAIN'	=> 'Members do not add views to the topics they started. Guests are still counted.',
	'ACP_VIEWCOUNTEXEMPT_ADMINS'			=> 'Leave out administrators',
	'ACP_VIEWCOUNTEXEMPT_ADMINS_EXPLAIN'	=> 'Users with any administrator permission do not add views to any topic.',
	'ACP_VIEWCOUNTEXEMPT_SAVED'				=> 'View Count Exempt settings saved.',
]);
