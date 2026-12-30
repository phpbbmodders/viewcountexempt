<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * Permission name [English]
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
	'ACL_U_VIEWCOUNTEXEMPT'	=> 'Views do not count in topic and attachment counts',
]);
