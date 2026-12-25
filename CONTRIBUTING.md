# Contributing to StudyFlow

Thanks for considering a contribution!

## Before you start

- Check existing issues to avoid duplicate work.
- For significant changes, open an issue first to explain the idea.
- Keep changes focused and explain why they are useful.

## Development

1. Fork the repository.
2. Create a branch: `git checkout -b feature/your-change`.
3. Make and test your changes locally with PHP 8+.
4. Commit with a clear message.
5. Open a pull request describing the change and how you tested it.

## Code guidelines

- Escape output with `htmlspecialchars`.
- Validate user input on the server.
- Keep forms protected with the existing CSRF token pattern.
- Do not commit secrets, passwords, or private user data.
