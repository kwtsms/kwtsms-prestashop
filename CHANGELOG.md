<!--
FILE:      CHANGELOG.md
AUTHOR:    M Alhassoun
WHAT:      Changelog of the kwtSMS PrestaShop module.
WHY:       A customer-readable line for every user-visible change, collected before the next release.
USAGE:     Add entries under [Unreleased]; move them under a version heading at release time.
DEPENDS:   None.
-->
# Changelog

All notable changes to the kwtSMS PrestaShop module are documented in this file.

## [Unreleased]

## [1.2.0] - 2026-12-30

### Changed

- A notice shows on all kwtSMS tabs when kwtSMS refuses the saved API username or API password.
- The Refresh button on the Dashboard gets the new balance.
- Checkout and account pages wait at most 5 seconds for kwtSMS.
- PHP 8.5 is supported.

## [1.1.0] - 2026-12-28

### Changed

- The Arabic back office is complete: tabs, messages, event names, and the Help page. Right-to-left layout on all tabs.
- The connection message shows the reason that kwtSMS gives.
- The kwtSMS page is in the left menu, under Modules.
- The order status SMS shows the full status name. A new order sends one SMS to the customer, not two, when both order messages are on.
- Refresh Balance shows the new balance.
- A test in Test Mode says that the message is in the queue and is not delivered.
- Names in SMS are sent without links and are cut to 30 characters.

### Fixed

- Bug fixes.

## [1.0.3] - 2026-12-23

### Changed

- The module keeps its log only in the back office and writes no `kwtsms.log` file. The upgrade deletes files left by older versions; if one cannot be deleted, the module page shows its path. Please update.

## [1.0.2] - 2026-12-20

### Changed

- Arabic: Sender ID wording matches the kwtSMS portal.
- All colours of the module screens are now theme variables with the same default look, so a back-office theme can restyle them.

### Fixed

- The SMS log keeps decimal credit values from the kwtSMS API (for example 1.5); before, they were saved as whole numbers. Existing log rows are kept.

## [1.0.1] - 2026-11-07

### Added
- Integration name and version sent with requests.

### Changed
- Bundled kwtSMS PHP client updated.
- Bug fixes.

## [1.0.0]

- Initial release.
