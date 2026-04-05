# Library Management System - Frontend Documentation

## 📚 Overview
This is a complete library management system with a modern, responsive web interface. The system allows users to browse books, borrow/return items, and manage their library history while providing admin features for inventory management.

## 🎨 Frontend Structure

### Main Pages

#### 1. **index.php** - Homepage
- Welcome hero section
- Featured books grid (displays first 6 books)
- Book cards with title, author, Serial Number, and availability
- Call-to-action buttons for browsing or getting started
- Responsive design for all devices

#### 2. **login.php** - User Authentication
- Clean login form with email and password fields
- Error message display for failed login attempts
- Link to register page for new users
- Secure session management
- Role-based redirect (admin to admin dashboard, user to user dashboard)

#### 3. **register.php** - User Registration
- Full registration form with validation
- Fields: Name, Email, Password, Confirm Password, Account Type
- Account type selection (User or Admin)
- Email uniqueness validation
- Password strength requirements (minimum 6 characters)
- Success message with redirect to login

#### 4. **books_view.php** - Books Browse Page
- Complete book catalog display
- Book grid layout with cards
- Each card shows:
  - Book cover image
  - Title and author
  - Serial Number
  - Availability status
  - Borrow button/link
- Out of stock indicators
- Responsive grid that adapts to screen size

#### 5. **dashboard_new.php** - User Dashboard
- Welcome greeting with user's name
- Statistics cards showing:
  - Number of currently borrowed books
  - Total borrowing history
- Currently borrowed books section with:
  - Book display cards
  - Borrow date information
  - Return button for each book
- Borrowing history table showing:
  - Book titles and authors
  - Borrow and return dates
  - Status (Still Borrowed or returned)

#### 6. **heading.php** - Header Component
- Site logo/title
- Navigation links
- Compatible with legacy code structure

#### 7. **logout.php** - Logout Handler
- Destroys user session
- Redirects to homepage

### 8. **borrow.php** - Book Borrowing Logic
- Handles book borrowing requests
- Updates database with borrowing transaction
- Decrements book availability
- Secure user verification
- Prevents unauthorized borrowing

---

## 🎨 CSS Styling (style.css)

### Key Features
- **Modern Gradient Backgrounds**: Purple/blue gradient theme
- **Responsive Grid System**: Automatically adapts to screen sizes
- **Card-based Layout**: Book cards with hover effects
- **Professional Color Scheme**:
  - Primary: #3498db (Blue)
  - Secondary: #2c3e50 (Dark Blue)
  - Accent: #27ae60 (Green for success)
  - Background: Gradient purple

### Component Classes

#### Navigation & Header
- `.header-content` - Header layout container
- `.library-title` - Site title styling
- `nav` - Navigation bar styling
- `nav a` - Navigation links with hover effects

#### Forms & Inputs
- `.auth-container` - Authentication page layout
- `.auth-form` - Form container styling
- `.form-group` - Individual form field styling
- `.form-group input`, `select` - Input field styling with focus states

#### Book Display
- `.books-grid` - Responsive grid layout for books
- `.book-card` - Individual book card container
- `.book-image` - Book cover image area
- `.book-info` - Book details section
- `.book-title`, `.book-author` - Typography classes
- `.book-quantity` - Availability indicator
- `.book-action` - Action buttons area

#### Buttons
- `.btn-borrow` - Blue borrow button
- `.btn-return` - Green return button
- `.btn-delete` - Red delete button (admin)
- `.btn-edit` - Orange edit button (admin)
- `.hero-btn` - Large call-to-action button

#### Dashboard
- `.dashboard-container` - Dashboard layout
- `.stats-grid` - Statistics card grid
- `.stat-card` - Individual statistic card
- `table` - Data table styling

#### Messages
- `.error-message` - Red error alerts
- `.success-message` - Green success alerts

### Responsive Breakpoints
- **Desktop**: Full grid layout (up to 4 columns)
- **Tablet (768px)**: 2-3 column layout
- **Mobile (480px)**: Single column layout

---

## 📱 Responsive Design

### Mobile Features
- Flexible navigation bar
- Single-column book grid on small screens
- Touch-friendly button sizes
- Optimized form inputs for mobile keyboards
- Readable font sizes at all resolutions

### Tested Screen Sizes
- Desktop: 1920px and larger
- Tablet: 768px - 1024px
- Mobile: 320px - 768px

---

## 🔐 Security Features

1. **SQL Injection Prevention**
   - Prepared statements for all database queries
   - Parameter binding for user inputs

2. **Session Management**
   - Session-based authentication
   - Role-based access control (User vs Admin)
   - Automatic redirect for unauthorized access

3. **Password Security**
   - Password hashing with PHP's password_hash()
   - Password verification with password_verify()
   - Minimum password requirements (6 characters)

4. **Input Validation**
   - Email format validation
   - Required field validation
   - Numeric validation for book IDs

---

## 🎯 User Flow

### For New Users
1. Visit homepage (index.php)
2. Click "Get Started" or "Sign Up"
3. Register account (register.php)
4. Login with credentials (login.php)
5. Redirected to user dashboard

### For Existing Users
1. Login (login.php)
2. View dashboard (dashboard_new.php)
3. Browse books (books_view.php)
4. Borrow a book (borrow.php)
5. Manage borrowed books on dashboard

### For Admin Users
1. Login with admin account
2. Redirected to admin dashboard
3. Manage book inventory
4. View user borrowing records
5. Generate reports

---

## 🚀 Getting Started

### Prerequisites
- PHP 7.0+
- MySQL/MariaDB
- XAMPP or similar local server

### Installation
1. Extract files to `htdocs/library/`
2. Create database from `database/librarydb.sql`
3. Update `db.php` with database credentials
4. Access via `http://localhost/library/image/`

### File Structure
```
library/
├── db.php (Database configuration)
├── image/
│   ├── index.php (Homepage)
│   ├── login.php (Login page)
│   ├── register.php (Registration page)
│   ├── books_view.php (Browse books)
│   ├── dashboard_new.php (User dashboard)
│   ├── borrow.php (Borrowing logic)
│   ├── logout.php (Logout handler)
│   ├── heading.php (Header component)
│   ├── style.css (All styling)
│   └── db.php (Database connection)
├── admin/
│   ├── dashboard.php (Admin dashboard)
│   ├── add_book.php (Add new books)
│   ├── manage_users.php (User management)
│   └── ... (other admin pages)
└── database/
    └── librarydb.sql (Database schema)
```

---

## 🎨 Color Palette

| Color | Hex | Usage |
|-------|-----|-------|
| Primary Blue | #3498db | Buttons, Links, Focus states |
| Dark Blue | #2c3e50 | Headers, Dark text |
| Green | #27ae60 | Success, Return actions |
| Red | #e74c3c | Danger, Delete actions |
| Orange | #f39c12 | Edit actions |
| Light Gray | #ecf0f1 | Backgrounds, Borders |
| Dark Gray | #7f8c8d | Secondary text |

---

## 📊 Database Tables Referenced

### books
- `id` - Book identifier
- `title` - Book title
- `author` - Author name
- `isbn` - Serial number
- `quantity` - Available copies
- `image` - Book cover image path

### users
- `id` - User identifier
- `name` - Full name
- `email` - Email address
- `password` - Hashed password
- `role` - User role (user/admin)

### borrowings/transactions
- `id` - Transaction ID
- `user_id` - User who borrowed
- `book_id` - Book borrowed
- `borrow_date`/`issue_date` - Borrowing date
- `return_date` - Return date (NULL if still borrowed)
- `status` - Transaction status

---

## 🔧 Future Enhancements

- [ ] Book search and filter functionality
- [ ] User profile page with settings
- [ ] Email notifications for due dates
- [ ] Book reviews and ratings
- [ ] Advanced admin reporting
- [ ] Dark mode toggle
- [ ] Wishlist functionality
- [ ] Book recommendations

---

## 📞 Support

For issues or questions, contact the library administration or check the admin dashboard for system information.

---

**Last Updated**: April 5, 2026
**Version**: 1.0
**Status**: Production Ready
