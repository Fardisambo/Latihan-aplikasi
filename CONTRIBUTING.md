# Contributing to Laporin Lingkungan

Terima kasih atas minat Anda untuk berkontribusi pada proyek Laporin Lingkungan! 

## 🚀 Cara Berkontribusi

### 1. Fork dan Clone Repository

```bash
# Fork repository ini di GitHub
# Kemudian clone ke local machine Anda
git clone https://github.com/fardisambo/LaporLingkungan.git
cd LaporLingkungan
```

### 2. Setup Development Environment

```bash
# Install dependencies (jika menggunakan Composer)
composer install

# Install frontend dependencies (jika menggunakan npm)
npm install

# Setup database
mysql -u root -p < database.sql

# Configure database connection
cp db.php.example db.php
# Edit db.php dengan konfigurasi database Anda
```

### 3. Buat Branch untuk Fitur Baru

```bash
# Buat branch baru untuk fitur Anda
git checkout -b feature/nama-fitur-anda

# Atau untuk bug fix
git checkout -b fix/nama-bug-anda
```

### 4. Development Guidelines

#### Coding Standards

**PHP:**
- Ikuti PSR-12 coding standards
- Gunakan meaningful variable names
- Tambahkan comments untuk logic yang kompleks
- Gunakan prepared statements untuk database queries
- Validasi semua input user

**HTML:**
- Gunakan semantic HTML5
- Tambahkan ARIA labels untuk accessibility
- Pastikan responsive design
- Optimize untuk SEO

**CSS:**
- Ikuti BEM methodology
- Gunakan CSS custom properties (variables)
- Prioritize mobile-first approach
- Minimize specificity conflicts

**JavaScript:**
- Gunakan ES6+ features
- Implement error handling
- Add JSDoc comments
- Follow functional programming principles

#### File Structure

```
LaporLingkungan/
├── index.php                 # Main entry point
├── daftar.php               # Registration page
├── db.php                   # Database configuration
├── css/
│   ├── style.css            # Main stylesheet
│   └── style.min.css        # Minified version
├── js/
│   ├── app.js               # Main JavaScript
│   └── app.min.js           # Minified version
├── adminpannel/             # Admin panel
├── user/                    # User panel
├── uploads/                 # File uploads
├── assets/                  # Static assets
└── docs/                    # Documentation
```

#### Database Guidelines

- Gunakan prepared statements
- Implement proper indexing
- Normalize database structure
- Add foreign key constraints
- Use appropriate data types

#### Security Guidelines

- Validate semua input
- Sanitize output
- Implement CSRF protection
- Use password hashing
- Set proper file permissions
- Implement rate limiting

### 5. Testing

```bash
# Run PHP tests
composer test

# Run JavaScript tests
npm test

# Check code quality
composer phpstan
composer phpcs
npm run lint
```

### 6. Commit dan Push

```bash
# Add changes
git add .

# Commit dengan conventional commits
git commit -m "feat: add new user dashboard feature"

# Push ke branch Anda
git push origin feature/nama-fitur-anda
```

### 7. Conventional Commits

Gunakan format commit message berikut:

```
type(scope): description

[optional body]

[optional footer]
```

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting, etc.)
- `refactor`: Code refactoring
- `test`: Adding or updating tests
- `chore`: Maintenance tasks

**Examples:**
```bash
git commit -m "feat(admin): add user management dashboard"
git commit -m "fix(auth): resolve login validation issue"
git commit -m "docs(readme): update installation instructions"
git commit -m "style(css): improve responsive design"
```

### 8. Pull Request

1. **Buat Pull Request** dari branch Anda ke `main`
2. **Isi template** PR dengan lengkap
3. **Tambahkan screenshots** jika ada perubahan UI
4. **Update documentation** jika diperlukan
5. **Test thoroughly** sebelum submit

#### PR Template

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
- [ ] Unit tests pass
- [ ] Manual testing completed
- [ ] Cross-browser testing done

## Screenshots (if applicable)
Add screenshots here

## Checklist
- [ ] Code follows project standards
- [ ] Self-review completed
- [ ] Documentation updated
- [ ] No breaking changes
```

## 🐛 Melaporkan Bug

### Bug Report Template

```markdown
**Bug Description:**
Clear description of the bug

**Steps to Reproduce:**
1. Go to '...'
2. Click on '...'
3. See error

**Expected Behavior:**
What should happen

**Actual Behavior:**
What actually happens

**Environment:**
- OS: [e.g., Windows 10, macOS]
- Browser: [e.g., Chrome 90, Firefox 88]
- PHP Version: [e.g., 7.4]
- Database: [e.g., MySQL 8.0]

**Screenshots:**
Add screenshots if applicable

**Additional Context:**
Any other context about the problem
```

## 💡 Mengusulkan Fitur

### Feature Request Template

```markdown
**Feature Description:**
Clear description of the feature

**Use Case:**
Why this feature is needed

**Proposed Solution:**
How you think it should be implemented

**Alternative Solutions:**
Other ways to solve the problem

**Additional Context:**
Any other relevant information
```

## 📋 Code Review Guidelines

### Untuk Reviewer

1. **Check Code Quality:**
   - Follows coding standards
   - Proper error handling
   - Security considerations
   - Performance implications

2. **Test Functionality:**
   - Manual testing
   - Edge cases
   - Cross-browser compatibility
   - Mobile responsiveness

3. **Review Documentation:**
   - Code comments
   - README updates
   - API documentation

### Untuk Author

1. **Self-Review:**
   - Test your changes thoroughly
   - Check for typos and errors
   - Ensure responsive design
   - Verify security measures

2. **Provide Context:**
   - Clear commit messages
   - Detailed PR description
   - Screenshots if needed
   - Testing instructions

## 🏆 Recognition

Kontributor yang signifikan akan:

- Ditambahkan ke daftar kontributor
- Diberikan akses write ke repository (jika diinginkan)
- Diundang ke tim maintainer

## 📞 Getting Help

Jika Anda membutuhkan bantuan:

- **Issues:** Buat issue di GitHub
- **Discussions:** Gunakan GitHub Discussions
- **Email:** support@laporinlingkungan.com

## 📄 License

Dengan berkontribusi, Anda setuju bahwa kontribusi Anda akan dilisensikan di bawah [MIT License](LICENSE).

---

**Terima kasih atas kontribusi Anda untuk membuat Laporin Lingkungan lebih baik! 🌱** 