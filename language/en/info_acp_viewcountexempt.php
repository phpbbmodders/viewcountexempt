<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * ACP module titles and log [English]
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
	'ACP_VIEWCOUNTEXEMPT'			=> 'View Count Exempt',
	'ACP_VIEWCOUNTEXEMPT_SETTINGS'	=> 'View Count Exempt settings',
	'LOG_VIEWCOUNTEXEMPT_SETTINGS'	=> '<strong>Altered View Count Exempt settings</strong>',
]);
