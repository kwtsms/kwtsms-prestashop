<!--
FILE:      CHANGELOG.md
CREATED:   2026-11-05 14:59 +03
TASK:      #939
AUTHOR:    M Alhassoun
WHAT:      Changelog of the kwtSMS PrestaShop module.
WHY:       A customer-readable line for every user-visible change, collected before the next release.
USAGE:     Add entries under [Unreleased]; move them under a version heading at release time.
DEPENDS:   None.
-->
# Changelog

All notable changes to the kwtSMS PrestaShop module are documented in this file.

## [Unreleased]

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
