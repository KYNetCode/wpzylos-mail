# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## v1.0.0 - 2026-07-25

First stable release of wpzylos-mail

## [Unreleased]

### Added

- Fluent `Mailable` builder with chainable API (to, cc, bcc, subject, html, text, view, line, greeting, action, attach)
- `MailManager` central mail service with configurable defaults
- PHP template rendering for email bodies
- Built-in responsive HTML email layout
- Integration with `wp_mail()` for SMTP plugin compatibility
- `MailServiceProvider` for container registration
