# Contributing to Gallery Café

First off, thank you for considering contributing to Gallery Café! It's people like you that make this project better for everyone.

## 🤝 How Can I Contribute?

### Reporting Bugs
Before creating bug reports, please check the existing issues to avoid duplicates. When creating a bug report, include:

- **Clear title and description**
- **Steps to reproduce** the problem
- **Expected behavior** vs actual behavior
- **Screenshots** if applicable
- **Environment details** (OS, browser, PHP version, MySQL version)

### Suggesting Enhancements
Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, include:

- **Clear title and description** of the suggested enhancement
- **Why this enhancement would be useful** to most users
- **Possible implementation** if you have ideas

### Pull Requests
1. Fork the repository
2. Create a new branch (`git checkout -b feature/AmazingFeature`)
3. Make your changes
4. Test thoroughly
5. Commit with clear messages (`git commit -m 'Add some AmazingFeature'`)
6. Push to your branch (`git push origin feature/AmazingFeature`)
7. Open a Pull Request

## 📝 Coding Standards

### PHP Code
- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Add comments for complex logic
- Always use prepared statements for database queries
- Handle errors gracefully

Example:
```php
// Good
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);

// Bad
$query = "SELECT * FROM users WHERE email = '$email'";
```

### JavaScript Code
- Use ES6+ features when possible
- Use `const` and `let` instead of `var`
- Add comments for complex functions
- Handle errors properly

### HTML/CSS
- Use semantic HTML5 tags
- Keep CSS organized and commented
- Follow mobile-first responsive design
- Ensure accessibility (ARIA labels, alt text)

## 🔒 Security Guidelines

- **Never commit** sensitive data (passwords, API keys, etc.)
- Always hash passwords using `password_hash()`
- Use prepared statements for SQL queries
- Validate and sanitize all user inputs
- Implement proper session management

## 🧪 Testing

Before submitting a PR, please test:
- [ ] All existing features still work
- [ ] New features work as expected
- [ ] No PHP errors or warnings
- [ ] No JavaScript console errors
- [ ] Works on different browsers (Chrome, Firefox, Safari)
- [ ] Responsive design works on mobile devices
- [ ] Database queries are efficient

## 📋 Areas for Contribution

We especially welcome contributions in these areas:

### High Priority
- [ ] Add password reset functionality
- [ ] Implement email notifications for orders/reservations
- [ ] Add customer order history page
- [ ] Improve error handling and validation
- [ ] Add unit tests

### Medium Priority
- [ ] Payment gateway integration
- [ ] Advanced search and filtering
- [ ] Customer reviews and ratings
- [ ] Multi-language support
- [ ] PDF invoice generation

### Nice to Have
- [ ] Dark mode theme
- [ ] Progressive Web App (PWA) features
- [ ] Social media integration
- [ ] Analytics dashboard
- [ ] Export data functionality

## 🎨 Design Contributions

We welcome design improvements! Please:
- Maintain the current color scheme or suggest a complete redesign
- Ensure accessibility standards (WCAG 2.1)
- Keep mobile responsiveness in mind
- Provide mockups or prototypes when possible

## 📚 Documentation Contributions

Help improve documentation by:
- Fixing typos or unclear instructions
- Adding examples and use cases
- Creating video tutorials
- Translating documentation to other languages

## 🔄 Commit Message Guidelines

Use clear and meaningful commit messages:

- ✨ `feat: Add customer order history page`
- 🐛 `fix: Resolve login redirect issue`
- 📝 `docs: Update setup instructions`
- 💄 `style: Improve mobile responsiveness`
- ♻️ `refactor: Simplify database connection logic`
- ⚡ `perf: Optimize image loading`
- 🔒 `security: Fix SQL injection vulnerability`

## 📞 Getting Help

If you need help:
- Check the [README.md](README.md) and [SETUP_GUIDE.md](SETUP_GUIDE.md)
- Open an issue with the `question` label
- Join our community discussions

## 📄 License

By contributing, you agree that your contributions will be licensed under the same license as the project (MIT License).

## 🙏 Recognition

Contributors will be recognized in:
- The project's README
- Release notes
- Special thanks section

---

Thank you for contributing to Gallery Café! 🎉
