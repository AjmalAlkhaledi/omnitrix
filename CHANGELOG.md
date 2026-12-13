# Changelog

All notable changes to the application template are documented in this file. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

## [0.5.0] - 2026-12-13

- Requires stable `omnitrix/core` `^0.5`. New projects use SQLite and require `ext-pdo_sqlite`.
  Run `php omnitrix migrate` to create `database/database.sqlite`. Existing applications
  pinned to `^0.4` do not upgrade automatically.

## [0.5.0-beta] - 2026-12-13

- New projects use SQLite at `database/database.sqlite` and require `ext-pdo_sqlite` instead of `ext-pdo_mysql`.
- Requires `omnitrix/core` `^0.5@beta`. Existing applications on `^0.4` are not upgraded automatically.

## [0.4.0] - 2026-11-23

### Added

- `config/filesystems.php` (local, public and S3 disks), `storage/app/{private,public}`, and
  `StorageRoutes` in `routes/api.php`.
- `app.maintenance` for `php omnitrix down` / `up`.

### Changed

- `composer create-project` generates `APP_KEY` (`php omnitrix key:generate`).
- Requires `omnitrix/core` `^0.4`.
- PHPUnit 13 on PHP 8.4 and later (12 on PHP 8.3).

## [0.3.0] - 2026-11-21

### Added

- Users with hashed passwords, API tokens, e-mail verification and password reset
  (`AuthRoutes`), policies, notifications and a `UserFactory`; migrations for passwords,
  personal access tokens, notifications and password reset tokens.
- Configuration for hashing, encryption keys (`APP_KEY`, `key:generate`), `APP_URL`, events, rate
  limiting, sessions, mail, authentication and broadcasting; commented examples for Redis Cluster,
  PostgreSQL and scheduled tasks.

### Changed

- Requires `omnitrix/core` `^0.3`.
- `POST /api/users` requires a password (at least 8 characters).

## [0.2.0] - 2026-11-21

### Changed

- Requires `omnitrix/core` `^0.2` (row and query cache; see `config/database.php`).
- CI builds OpenSwoole 26.2 from source.

## [0.1.0] - 2026-11-14

### Added

- Application template: `bootstrap.php`, `config/`, `routes/api.php`, example `User` and `Post`
  models with migrations and a seeder, `UserController`, `SendWelcomeEmail` job, the `omnitrix`
  command line, and unit and feature tests.
