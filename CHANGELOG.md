# Changelog

All notable changes to `filament-users` will be documented in this file.

## v2.6.1 - 2026-12-25

### What's Changed

ci: fix the test matrix

- drop Laravel 11, blocked by Composer because of security advisories
- allow Pest 4, required to install the dev dependencies with Laravel 13
- install the Filament version declared by each job

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.6.0...v2.6.1

## v2.6.0 - 2026-12-25

### What's Changed

feat: make the new credentials notification configurable
The class sent by the "new password" action is read from
filament-users.notifications.new_credentials and falls back to NewCredentials.

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.5.3...v2.6.0

## v2.5.3 - 2026-10-28

### What's Changed

* fix: allow UsersWidget view when Filament Shield is not installed
  Add a guard clause in canView() to return true if Filament Shield is not
  installed, preventing errors when the widget is accessed without Shield
  permissions configured.

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.5.2...v2.5.3

## v2.5.2 - 2026-10-05

### What's Changed

* Enhance UserResource: make email copyable, disable record URL, and require confirmation on impersonate

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.5.1...v2.5.2

## v2.5.1 - 2026-07-18

### What's Changed

* Added support to Laravel 13
* Bump actions/checkout from 6 to 7 by @dependabot\[bot\] in https://github.com/panservicesas/filament-users/pull/15

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.5.0...v2.5.1

## v2.5.0 - 2026-06-14

### What's Changed

* Added generateRandomPassword utils
* Updated password generation for actions and live button
* Bump dependabot/fetch-metadata from 2.5.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/panservicesas/filament-users/pull/14
* Bump actions/checkout from 5 to 6 by @dependabot\[bot\] in https://github.com/panservicesas/filament-users/pull/12

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.4.0...v2.5.0

## v2.4.0 - 2026-03-04

### What's Changed

* Added config option for choose roles input type(select or checkbox)
* Added bulk action for assign role to multiple users

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.3.0...v2.4.0

## v2.3.0 - 2026-02-23

### What's Changed

* Update sub_navigation_position and add global_search to config example
* Removed redirectTo method from Impersonate action (use env or config variable instead)

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.2.0...v2.3.0

## v2.2.0 - 2026-02-17

### What's Changed

* Added ability to enable and customize title/attributes for global search

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.1.2...v2.2.0

## v2.1.1 - 2026-01-22

### What's Changed

* Added missing migration for filament authentication plugin
* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/panservicesas/filament-users/pull/11

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.1.0...v2.1.1

## v1.7.4 - 2026-01-17

### What's Changed

* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/panservicesas/filament-users/pull/10
* Bump actions/checkout from 5 to 6 by @dependabot\[bot\] in https://github.com/panservicesas/filament-users/pull/9

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.7.3...v1.7.4

## v2.1.0 - 2026-01-17

### What's Changed

* Add support to Filament 5

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.0.7...v2.1.0

## v2.0.7 - 2025-12-06

### What's Changed

* Removed filament-api (future implementation of standard Laravel API structure)

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.0.6...v2.0.7

## v2.0.6 - 2025-11-21

### What's Changed

* Enhanched users filter with multiselect roles
* Fixed modal creation width

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.0.5...v2.0.6

## v2.0.5 - 2025-11-02

### What's Changed

* Add checkbox list for manage roles

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.0.4...v2.0.5

## v2.0.4 - 2025-10-23

### What's Changed

* Optimized widget

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.0.3...v2.0.4

## v2.0.3 - 2025-10-22

### What's Changed

* Fixed user widget policy and permission

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.0.2...v2.0.3

## v2.0.2 - 2025-10-21

### What's Changed

* Fixed API paths and permissions

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v2.0.1...v2.0.2

## v2.0.0 - 2025-10-19

### What's Changed

* Add support to Filament v4

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.7.3...v2.0.0

## v2.0.1 - 2025-10-19

### What's Changed

* Add support to Filament v4

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.7.3...v2.0.1

## v1.7.3 - 2025-10-19

### What's Changed

* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot\[bot\] in https://github.com/panservicesas/filament-users/pull/8

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.7.2...v1.7.3

## v1.7.2 - 2025-10-11

### What's Changed

* Unset generate_password before update user model

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.7.1...v1.7.2

## v1.7.0 - 2025-07-13

### What's Changed

* Fixed delete button visbility into EditUser Page
* Added functionality to disable 2FA when using Filament Breezy

## v1.6.0 - 2025-07-12

### What's Changed

* Added about command section.
* Disable user 2FA when using Filament Breezy
* Ignore empty password field for update action

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.5.4...v1.6.0

## v1.5.4 - 2025-07-05

### What's Changed

* Removed password hash during field hydratation

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.5.3...v1.5.4

## v.1.5.4 - 2025-07-05

### What's Changed

* Removed password hash during field hydratation

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.5.3...v.1.5.4

## v1.5.3 - 2025-06-30

### What's Changed

* Added widgets autodiscover

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.5.2...v1.5.3

## v1.5.2 - 2025-06-17

### What's Changed

* Updated API Group
* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot in https://github.com/panservicesas/filament-users/pull/5

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.5.1...v1.5.2

## v1.5.1 - 2025-05-25

### What's Changed

### What's Changed

* Add Spanish translations by @gboquizosanchez in https://github.com/panservicesas/filament-users/pull/4

### New Contributors

* @gboquizosanchez made their first contribution in https://github.com/panservicesas/filament-users/pull/4

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.5.0...v1.5.1

## v1.5.0 - 2025-05-17

### What's Changed

* Fixed issue #2 (Thanks to @nikosid for reporting)
* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot in https://github.com/panservicesas/filament-users/pull/1

### New Contributors

* @dependabot made their first contribution in https://github.com/panservicesas/filament-users/pull/1

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.4.1...v1.5.0

## v1.4.1 - 2025-04-05

### What's Changed

* Added utils for manage extra plugin check

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.4.0...v1.4.1

## v1.4.0 - 2025-04-05

### What's Changed

* Added API support for filament-api-service

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.3.1...v1.4.0

## v1.3.1 - 2025-04-03

### What's Changed

* Fixed cache key for roles widget
* Fixed sub_navigation_position config label

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.3.0...v1.3.1

## v1.3.0 - 2025-04-02

### What's Changed

* Enhanched widget with roles and permissione count
* Fixed widget permission name

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.2.2...v1.3.0

## v1.2.2 - 2025-03-31

### What's Changed

* Customizable subNavigationPosition for User resource
* Updated README

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.2.1...v1.2.2

## v1.2.1 - 2025-03-31

### What's Changed

* Optimized last_login_at field with placeholder for empty state
* Updated README

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.2.0...v1.2.1

## v1.2.0 - 2025-03-31

### What's Changed

* Fixed plugin class.
* Updated README.

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.1.0...v1.2.0

## v1.1.0 - 2025-03-31

### What's Changed

* Fixed edit user roles assignment. Enhanched and optimized User resource class
* Added User resource filters for roles and created at fields
* Updated README.

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.0.0...v1.1.0

## v1.0.0 - 2025-03-30

### What's Changed

* Customizable slug
* Added filament-impersonate plugin support

**Full Changelog**: https://github.com/panservicesas/filament-users/compare/v1.0.0-beta...v1.0.0
