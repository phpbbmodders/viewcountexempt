# View Count Exempt

[![Tests](https://github.com/phpbbmodders/viewcountexempt/actions/workflows/tests.yml/badge.svg)](https://github.com/phpbbmodders/viewcountexempt/actions/workflows/tests.yml) [![Lint](https://github.com/phpbbmodders/viewcountexempt/actions/workflows/lint.yml/badge.svg)](https://github.com/phpbbmodders/viewcountexempt/actions/workflows/lint.yml)

Stops chosen users, admins and topic authors from adding to topic view and attachment counts.

## Features

- A user permission, **Views do not count in topic and attachment counts**, for any users or groups. Nobody has it at first.
- A setting that leaves out topic authors in the topics they started. Guests are always counted here, because phpBB can't tell one guest from another.
- A setting that leaves out administrators.
- Attachments follow the topic: when a user's view of a topic isn't counted, neither are the images shown in it nor the files they download from it. Attachments in private messages are counted as before.
- Both settings are off at first, so nothing changes until you turn them on. Counts from before are not changed.

Requested on phpBB.com: [Prevent view count increasing](https://www.phpbb.com/community/viewtopic.php?p=16140973#p16140973).

## Screenshots

<a href="docs/images/screenshots/viewcountexempt-acp-settings.png"><img src="docs/images/screenshots/viewcountexempt-acp-settings.png" alt="The settings page, with both settings turned on" width="640" height="122"></a>

<a href="docs/images/screenshots/viewcountexempt-permission.png"><img src="docs/images/screenshots/viewcountexempt-permission.png" alt="The permission in the Misc tab of a group's user permissions" width="640" height="330"></a>

With captions: [all screenshots](docs/images/screenshots/README.md).

## Requirements

- phpBB 3.3.20 or later
- PHP 8.1 or later

## Installation

1. Download the extension and copy it to `ext/phpbbmodders/viewcountexempt/`, or clone it there:
   ```
   git clone https://github.com/phpbbmodders/viewcountexempt.git ext/phpbbmodders/viewcountexempt/
   ```
2. Enable **View Count Exempt** in **ACP → Customise → Manage extensions**.
3. Choose whose views are left out in **ACP → Extensions → View Count Exempt → View Count Exempt settings**.

## TODO

Ideas not yet built, practical and speculative alike: [`docs/TODO.md`](docs/TODO.md).

## Contributing

Contributions are welcome!

- **Bug reports**: [Open an issue](https://github.com/phpbbmodders/viewcountexempt/issues).
- **Everything else** (questions, feature requests, ideas, general discussion): [Use Discussions](https://github.com/orgs/phpbbmodders/discussions), or the [community forum](https://www.phpbbmodders.com/community/).
- Pull requests are welcome for bug fixes or discussed features.

## Acknowledgments

- Code review, bug fixes, and documentation assisted by [Claude](https://www.anthropic.com/claude).

## License

This extension is licensed under the **GNU General Public License v2.0**.

See [license.txt](license.txt) for more information.
