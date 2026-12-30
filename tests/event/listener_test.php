<?php
/**
 *
 * View Count Exempt extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\viewcountexempt\tests\event;

class listener_test extends \phpbb_test_case
{
	const AUTHOR = 5;
	const OTHER = 6;

	/**
	 * @param array      $settings     Values of the authors and admins settings
	 * @param array      $permissions  Permissions the user has
	 * @param int        $user_id      Current user
	 * @param int|string $topic_poster Author the database returns for the attachment's topic
	 * @param int        $queries      Queries expected
	 * @return \phpbbmodders\viewcountexempt\event\listener
	 */
	protected function get_listener(array $settings, array $permissions, $user_id, $topic_poster = self::AUTHOR, $queries = 0)
	{
		$auth = $this->createMock('\phpbb\auth\auth');
		$auth->method('acl_get')->willReturnCallback(function ($permission) use ($permissions) {
			return in_array($permission, $permissions, true) ? 1 : 0;
		});

		$db = $this->createMock('\phpbb\db\driver\driver_interface');
		$db->expects($this->exactly($queries))->method('sql_query');
		$db->method('sql_fetchfield')->willReturn($topic_poster);

		$user = $this->createMock('\phpbb\user');
		$user->data = ['user_id' => (string) $user_id];

		$config = new \phpbb\config\config([
			'viewcountexempt_authors'	=> $settings[0],
			'viewcountexempt_admins'	=> $settings[1],
		]);

		return new \phpbbmodders\viewcountexempt\event\listener($auth, $config, $db, $user, 'phpbb_topics');
	}

	/**
	 * Settings [authors, admins], permissions, user, topic author, is the view counted?
	 */
	public static function view_data()
	{
		return [
			'all off, author'				=> [[0, 0], [], self::AUTHOR, self::AUTHOR, true],
			'all off, admin'				=> [[0, 0], ['a_'], self::OTHER, self::AUTHOR, true],
			'authors on, author'			=> [[1, 0], [], self::AUTHOR, self::AUTHOR, false],
			'authors on, someone else'		=> [[1, 0], [], self::OTHER, self::AUTHOR, true],
			'authors on, guest topic'		=> [[1, 0], [], ANONYMOUS, ANONYMOUS, true],
			'admins on, admin'				=> [[0, 1], ['a_'], self::OTHER, self::AUTHOR, false],
			'admins on, member'				=> [[0, 1], [], self::OTHER, self::AUTHOR, true],
			'admins on, author'				=> [[0, 1], [], self::AUTHOR, self::AUTHOR, true],
			'permission, settings off'		=> [[0, 0], ['u_viewcountexempt'], self::OTHER, self::AUTHOR, false],
			'permission, guest'				=> [[0, 0], ['u_viewcountexempt'], ANONYMOUS, self::AUTHOR, false],
		];
	}

	/**
	 * @dataProvider view_data
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider('view_data')]
	public function test_topic_view($settings, $permissions, $user_id, $topic_poster, $counted)
	{
		$event = new \phpbb\event\data([
			'update_view_counters'	=> true,
			'update_count'			=> [1, 2],
			'topic_data'			=> ['topic_poster' => (string) $topic_poster],
		]);

		$this->get_listener($settings, $permissions, $user_id)->skip_topic_view($event);

		$this->assertSame($counted, $event['update_view_counters']);
		$this->assertSame([1, 2], $event['update_count']);
	}

	public function test_topic_view_stays_uncounted()
	{
		$event = new \phpbb\event\data([
			'update_view_counters'	=> false,
			'topic_data'			=> ['topic_poster' => self::AUTHOR],
		]);

		$this->get_listener([0, 0], [], self::OTHER)->skip_topic_view($event);

		$this->assertFalse($event['update_view_counters']);
	}

	/**
	 * A download is counted exactly when the user's topic view is.
	 *
	 * @dataProvider view_data
	 */
	#[\PHPUnit\Framework\Attributes\DataProvider('view_data')]
	public function test_download($settings, $permissions, $user_id, $topic_poster, $counted)
	{
		$attachment = ['attach_id' => 3, 'topic_id' => 9, 'in_message' => 0, 'is_orphan' => 0];
		$event = new \phpbb\event\data(['thumbnail' => false, 'attachment' => $attachment]);

		// The topic's author is only looked up when it can matter
		$queries = ($settings[0] && !in_array('u_viewcountexempt', $permissions, true)) ? 1 : 0;
		$this->get_listener($settings, $permissions, $user_id, $topic_poster, $queries)->skip_download($event);

		$this->assertSame(array_merge($attachment, ['is_orphan' => $counted ? 0 : 1]), $event['attachment']);
	}

	public function test_download_topic_missing()
	{
		$event = new \phpbb\event\data(['thumbnail' => false, 'attachment' => ['topic_id' => 9, 'in_message' => 0, 'is_orphan' => 0]]);

		$this->get_listener([1, 0], [], self::OTHER, false, 1)->skip_download($event);

		$this->assertSame(0, $event['attachment']['is_orphan']);
	}

	public function test_private_message_download_untouched()
	{
		$event = new \phpbb\event\data(['thumbnail' => false, 'attachment' => ['topic_id' => 0, 'in_message' => 1, 'is_orphan' => 0]]);

		$this->get_listener([1, 1], ['a_', 'u_viewcountexempt'], self::OTHER)->skip_download($event);

		$this->assertSame(0, $event['attachment']['is_orphan']);
	}

	public function test_thumbnail_needs_no_query()
	{
		$event = new \phpbb\event\data(['thumbnail' => true, 'attachment' => ['topic_id' => 9, 'in_message' => 0, 'is_orphan' => 0]]);

		$this->get_listener([1, 0], [], self::AUTHOR)->skip_download($event);

		$this->assertSame(0, $event['attachment']['is_orphan']);
	}

	public function test_permission_added()
	{
		$event = new \phpbb\event\data(['permissions' => ['u_other' => []]]);

		$this->get_listener([0, 0], [], self::OTHER)->add_permission($event);

		$this->assertSame(['u_other', 'u_viewcountexempt'], array_keys($event['permissions']));
	}
}
