# Linked Accounts
Linked Accounts is a phpBB extension that allows your users to link all their owned accounts so they can switch between them without having to type the password every time.

## Requirements
- phpBB 3.3

## Features
- **Account linking**. Link all your owned accounts to easily switch between them without having to type your password
- **Bidirectional links**. A link created from account A to B will automatically allow account B to switch to A.
- **Permission-ready**. Choose which groups can use the account switching features.
- **User selection menu**. Find the username of the account you want to link without having to type it. (Because this extension is about not typing, right?).
- **Post as another user**. If you have an account linked to a second one, you can create a post as the second account without leaving your main account.
- **phpBB integration**. The extension beautifuly behaves as if the linking account system was part of the phpBB core.
- AJAX switching, security features, customization, account links lists **and much more**.

## Links
- 📦 [Download the latest release](https://github.com/Flerex/linkedaccounts/releases).
- 🐞 Report bugs to the [Issue Tracker](https://github.com/Flerex/linkedaccounts/issues).

## Releasing

Open development pull requests against `develop`. For a release, bump the stable version in `composer.json` and merge the release changes into `main` through a pull request. Use a merge commit to retain the release branch history.

GitHub Actions prepares a draft `v<version>` release with a generated changelog and attaches `linkedaccounts-v<version>.zip`. Review the draft, then use that ZIP for [phpBB Extensions Database review](https://www.phpbb.com/extensions/rules-and-policies/validation-policy/). The archive contains `flerex/linkedaccounts/` so it can also be extracted into a phpBB installation's `ext/` directory.

## License
[GNU Public License v2](license.txt)
