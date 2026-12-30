# TODO

- Optional: count only the first view of a topic in a session. phpBB's own repeat-view check looks for `'&t=' . $topic_id` in `session_page`, so reloads of `viewtopic.php?t=N` and `viewtopic.php?p=N` (the links phpBB itself makes) count every time, and a view of topic 1 right after topic 12 is skipped. A maintainer said in [PHPBB-16989](https://tracker.phpbb.com/browse/PHPBB-16989) that counting every view is intended, so this would be opt-in. Matching `t=` as a whole value and mapping `p=` to its topic would fix both cases.
- Add an `extra.version-check` block once the extension has a phpBB.com listing.
