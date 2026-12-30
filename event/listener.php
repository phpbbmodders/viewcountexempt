<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\viewcountexempt\event;

use phpbb\auth\auth;
use phpbb\config\config;
use phpbb\db\driver\driver_interface;
use phpbb\user;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Leaves exempt users' views out of the topic view and attachment counts
 */
class listener implements EventSubscriberInterface
{
	/** @var auth */
	protected $auth;

	/** @var config */
	protected $config;

	/** @var driver_interface */
	protected $db;

	/** @var user */
	protected $user;

	/** @var string */
	protected $topics_table;

	/**
	 * @param auth             $auth         Auth object
	 * @param config           $config       Config object
	 * @param driver_interface $db           Database object
	 * @param user             $user         User object
	 * @param string           $topics_table Name of the topics table
	 */
	public function __construct(auth $auth, config $config, driver_interface $db, user $user, $topics_table)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->db = $db;
		$this->user = $user;
		$this->topics_table = $topics_table;
	}

	/**
	 * @return array
	 */
	public static function getSubscribedEvents()
	{
		return [
			'core.permissions'								=> 'add_permission',
			'core.viewtopic_modify_view_counter_update'		=> 'skip_topic_view',
			// Runs last, so other extensions get the attachment data unchanged
			'core.download_file_send_to_browser_before'		=> ['skip_download', -100],
		];
	}

	/**
	 * Add the permission to the permission pages.
	 *
	 * @param \phpbb\event\data $event
	 */
	public function add_permission($event)
	{
		$permissions = $event['permissions'];
		$permissions['u_viewcountexempt'] = ['lang' => 'ACL_U_VIEWCOUNTEXEMPT', 'cat' => 'misc'];
		$event['permissions'] = $permissions;
	}

	/**
	 * Don't count an exempt user's topic view, nor the attachments shown in its posts.
	 *
	 * @param \phpbb\event\data $event
	 */
	public function skip_topic_view($event)
	{
		if ($event['update_view_counters'] && ($this->is_exempt() || $this->is_topic_author($event['topic_data']['topic_poster'])))
		{
			$event['update_view_counters'] = false;
		}
	}

	/**
	 * Don't count an exempt user's download of a file attached to a post.
	 *
	 * phpBB counts these downloads apart from topic views and has no switch for
	 * it. It doesn't count orphaned attachments, and after this event it uses
	 * is_orphan for nothing else, so marking the attachment as one for the rest
	 * of this request skips only the count.
	 *
	 * @param \phpbb\event\data $event
	 */
	public function skip_download($event)
	{
		$attachment = $event['attachment'];

		// Private messages have no topic, and phpBB doesn't count thumbnails or orphans
		if ($event['thumbnail'] || $attachment['in_message'] || $attachment['is_orphan'])
		{
			return;
		}

		if ($this->is_exempt() || $this->is_author_of_topic_id($attachment['topic_id']))
		{
			$attachment['is_orphan'] = 1;
			$event['attachment'] = $attachment;
		}
	}

	/**
	 * Is the user exempt in every topic?
	 *
	 * @return bool
	 */
	protected function is_exempt()
	{
		return $this->auth->acl_get('u_viewcountexempt')
			|| ($this->config['viewcountexempt_admins'] && $this->auth->acl_get('a_'));
	}

	/**
	 * Is the user the author of a topic, with authors' views not counted?
	 *
	 * @param int|string $topic_poster User id of the topic's author
	 * @return bool
	 */
	protected function is_topic_author($topic_poster)
	{
		// All guests share one user id, so a guest is never known to be the author
		return $this->config['viewcountexempt_authors']
			&& (int) $this->user->data['user_id'] !== ANONYMOUS
			&& (int) $this->user->data['user_id'] === (int) $topic_poster;
	}

	/**
	 * The same for a topic whose data isn't loaded. Only asks the database when the setting is on.
	 *
	 * @param int|string $topic_id
	 * @return bool
	 */
	protected function is_author_of_topic_id($topic_id)
	{
		if (!$this->config['viewcountexempt_authors'])
		{
			return false;
		}

		$sql = 'SELECT topic_poster
			FROM ' . $this->topics_table . '
			WHERE topic_id = ' . (int) $topic_id;
		$result = $this->db->sql_query($sql);
		$topic_poster = $this->db->sql_fetchfield('topic_poster');
		$this->db->sql_freeresult($result);

		return $this->is_topic_author($topic_poster);
	}
}
