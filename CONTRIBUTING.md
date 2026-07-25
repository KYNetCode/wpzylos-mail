# Contributing to WPZylos Mail

Thank you for your interest in contributing to the WPZylos Mail package! We welcome contributions from the community.

## Development Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/KYNetCode/wpzylos-mail.git
   cd wpzylos-mail
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Run quality tools**
   ```bash
   composer qa
   ```

## Quality Tools

| Tool | Command | Purpose |
|------|---------|---------|
| PHPUnit | `composer test` | Run unit tests |
| PHPStan | `composer analyze` | Static analysis |
| PHPCS | `composer cs` | Check code style |
| PHPCS Fixer | `composer cs-fix` | Auto-fix code style |
| Full QA | `composer qa` | Run all of the above |

## Coding Standards

- Follow **PSR-12** coding standards
- Use `declare(strict_types=1)` in all PHP files
- Add comprehensive **PHPDoc** comments to all public methods
- Maintain **type hints** on all parameters and return types
- Write **unit tests** for new features and bug fixes

## Pull Request Guidelines

1. **Fork** the repository and create your branch from `main`
2. **Write tests** for any new functionality
3. **Run `composer qa`** and ensure all checks pass
4. **Update documentation** if you change public APIs
5. **Write clear commit messages** following [Conventional Commits](https://www.conventionalcommits.org/)
6. **Keep PRs focused** — one feature or fix per PR

## Reporting Issues

- Use [GitHub Issues](https://github.com/KYNetCode/wpzylos-mail/issues) for bug reports and feature requests
- Include PHP version, WordPress version, and steps to reproduce
- Search existing issues before creating new ones

## Code of Conduct

Be respectful, inclusive, and constructive. We follow the [Contributor Covenant](https://www.contributor-covenant.org/) code of conduct.

## License

By contributing, you agree that your contributions will be licensed under the [MIT License](LICENSE).
