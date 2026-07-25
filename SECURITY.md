# Security Policy

## Supported Versions

| Version | Supported          |
|---------|--------------------|
| 1.x     | ✅ Active support   |
| < 1.0   | ❌ Not supported    |

## Reporting a Vulnerability

If you discover a security vulnerability in this package, please report it responsibly.

**📧 Email:** [diggerwp@gmail.com](mailto:diggerwp@gmail.com)

### What to Include

- Description of the vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (if any)

### Response Timeline

| Stage | Timeline |
|-------|----------|
| Acknowledgment | Within **48 hours** |
| Initial assessment | Within **5 business days** |
| Fix & release | Within **30 days** (critical issues prioritized) |

## Scope

The following are in scope:

- Email injection vulnerabilities
- Header injection via mail headers
- Template rendering security issues
- Attachment path traversal
- Cross-site scripting (XSS) in email body rendering

The following are out of scope:

- Issues in dependencies (report to the dependency maintainer)
- Issues requiring physical access
- Social engineering attacks
- WordPress core vulnerabilities

## Disclosure Policy

- We follow **coordinated disclosure** practices
- Security fixes will be released as patch versions
- Public disclosure after the fix is available
- Credit will be given to the reporter (if desired)

## Best Practices

When using this package, we recommend:

- Always sanitize user input before passing to email methods
- Use `esc_html()` and `esc_url()` for content in email templates
- Validate file paths before attaching files
- Configure SMTP via a reputable WordPress SMTP plugin
- Keep the package updated to the latest version
