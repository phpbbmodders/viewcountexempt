<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\viewcountexempt\controller;

use phpbb\config\config;
use phpbb\language\language;
use phpbb\log\log_interface;
use phpbb\request\request;
use phpbb\template\template;
use phpbb\user;

/**
 * ACP settings page: whose views are not counted
 */
class acp_controller
{
	/** @var config */
	protected $config;

	/** @var language */
	protected $language;

	/** @var log_interface */
	protected $log;

	/** @var request */
	protected $request;

	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** @var string URL of this ACP page */
	protected $u_action;

	/**
	 * @param config        $config
	 * @param language      $language
	 * @param log_interface $log
	 * @param request       $request
	 * @param template      $template
	 * @param user          $user
	 */
	public function __construct(config $config, language $language, log_interface $log, request $request, template $template, user $user)
	{
		$this->config = $config;
		$this->language = $language;
		$this->log = $log;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
	}

	/**
	 * @param string $u_action URL of this ACP page
	 */
	public function set_page_url($u_action)
	{
		$this->u_action = $u_action;
	}

	/**
	 * Show the settings form and save it when submitted.
	 */
	public function display_options()
	{
		$this->language->add_lang('acp_viewcountexempt', 'phpbbmodders/viewcountexempt');

		add_form_key('phpbbmodders_viewcountexempt_acp');

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key('phpbbmodders_viewcountexempt_acp'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->config->set('viewcountexempt_authors', (int) $this->request->variable('viewcountexempt_authors', false));
			$this->config->set('viewcountexempt_admins', (int) $this->request->variable('viewcountexempt_admins', false));

			$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_VIEWCOUNTEXEMPT_SETTINGS');

			trigger_error($this->language->lang('ACP_VIEWCOUNTEXEMPT_SAVED') . adm_back_link($this->u_action));
		}

		$this->template->assign_vars([
			'S_VIEWCOUNTEXEMPT_AUTHORS'	=> (bool) $this->config['viewcountexempt_authors'],
			'S_VIEWCOUNTEXEMPT_ADMINS'	=> (bool) $this->config['viewcountexempt_admins'],
			'U_ACTION'					=> $this->u_action,
		]);
	}
}
