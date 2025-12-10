# Setup & Testing Guide

## Quick Start

### Option 1: Using Windows XAMPP (Recommended)

1. **Download and Install XAMPP:**
   - Visit: https://www.apachefriends.org/download.html
   - Download XAMPP for Windows
   - Run installer and install to default location

2. **Copy Project:**
   ```
   C:\xampp\htdocs\application_website\
   (Copy all project files here)
   ```

3. **Start XAMPP:**
   - Open XAMPP Control Panel
   - Click "Start" next to Apache
   - Click "Start" next to MySQL (optional)

4. **Access Application:**
   - Open browser
   - Go to: `http://localhost/application_website/`
   - Fill out form and test submission

5. **View Logs:**
   - Submissions saved to: `submissions.log`
   - Check with: `type submissions.log` in PowerShell

---

### Option 2: Using PHP Built-in Server

**Prerequisites:** PHP installed and in system PATH

```powershell
# Navigate to project
cd 'd:\web_tech_project\application_website'

# Start server
php -S localhost:8000

# In browser: http://localhost:8000
```

---

### Option 3: Using Docker (Advanced)

Create `Dockerfile`:
```dockerfile
FROM php:8.0-apache
COPY . /var/www/html/
RUN a2enmod rewrite
EXPOSE 80
```

```powershell
# Build and run
docker build -t registration-app .
docker run -p 8000:80 registration-app
```

---

## Project Files Overview

```
d:\web_tech_project\application_website\
│
├── index.html              # Main registration form
├── styles.css              # Form styling & layout
├── script.js               # jQuery validation & AJAX
├── process_form.php        # Backend form processor
├── submissions.log         # User submissions (auto-created)
│
├── README.md               # Full documentation
├── DEPLOYMENT.md           # Cloud hosting guide
└── SETUP.md               # This file
```

---

## Form Features

### ✅ Validation
- Real-time client-side validation using jQuery
- Email format checking
- Phone number validation
- Age verification (18+ required)
- Custom error messages

### ✅ Submission
- AJAX-based form submission
- No page reload
- Formatted success modal
- Data echoed back to user

### ✅ Design
- Professional gradient UI
- Mobile-responsive
- Smooth animations
- Accessible form inputs

---

## Testing Checklist

### 1. Form Display
- [ ] Page loads without errors
- [ ] All form fields visible
- [ ] CSS styling applied correctly
- [ ] Responsive on mobile

### 2. Client-Side Validation
Test each validation:

```javascript
// Empty form
- Click Submit → Should show errors

// Invalid email
Email: "notanemail"
- Should show: "Please enter a valid email address"

// Phone too short
Phone: "123"
- Should show: "Please enter a valid phone number"

// Age under 18
DOB: (any date making age < 18)
- Should show: "You must be at least 18 years old"

// Missing required fields
- Don't fill any field, click Submit
- Should highlight missing fields in red
```

### 3. Form Submission
```javascript
// Complete valid form
- Fill all fields correctly
- Click "Submit Application"
- Success modal should appear
- All data should be displayed formatted
- Check browser console for no errors
```

### 4. Error Handling
```javascript
// Unchecked terms
- Leave "I agree to terms" unchecked
- Click Submit
- Should show error message

// Invalid dates
- Enter date before 1906 (would be 118+ years old)
- Should show age validation error
```

### 5. Reset Button
```javascript
- Fill some fields
- Click "Clear Form"
- All fields should be empty
- All errors should clear
```

---

## Test Data

Use this sample data to test:

```
First Name: John
Last Name: Doe
Email: john.doe@email.com
Phone: +1-555-123-4567
Address: 123 Main Street, Apt 456
City: New York
State: New York
Zip Code: 10001
Date of Birth: 1995-05-15
Gender: Male
Qualification: Bachelor's Degree
Experience: 5
Terms: ✓ Checked
```

---

## Browser Console Testing

Open DevTools (F12) and test:

```javascript
// Check jQuery loaded
console.log(jQuery);
// Should show jQuery object, not undefined

// Test form validation
$('#registrationForm').find('input').length;
// Should return number of inputs

// Test AJAX call
$.ajax({
    url: 'process_form.php',
    type: 'POST',
    data: {test: 'value'}
}).done(function(data) {
    console.log('AJAX success:', data);
});
```

---

## Common Issues & Solutions

### Issue: CSS not loading
**Solution:**
- Check file path in index.html
- Ensure styles.css in same directory
- Hard refresh browser (Ctrl+Shift+R)

### Issue: jQuery not loading
**Solution:**
- Check internet connection (loads from CDN)
- Use local jQuery copy if offline:
```html
<script src="jquery-3.6.0.min.js"></script>
```

### Issue: Form doesn't submit
**Solution:**
```powershell
# Check process_form.php exists
Get-ChildItem 'd:\web_tech_project\application_website\process_form.php'

# Check browser console for errors (F12)
# Check Network tab for AJAX requests
# Verify Content-Type in PHP headers
```

### Issue: PHP code displays as text
**Solution:**
- Ensure using proper web server (Apache/XAMPP)
- Not just opening HTML file directly
- PHP requires server to execute

### Issue: Success message doesn't show
**Solution:**
- Check browser console for JavaScript errors
- Verify PHP file location
- Allow mixed content if using HTTP on HTTPS

---

## Performance Testing

### Load Testing
```powershell
# Using Apache Bench (if installed)
ab -n 100 -c 10 http://localhost/application_website/

# n = total requests
# c = concurrent requests
```

### Response Time
- Form load: < 1 second
- Form submit: < 500ms
- Success display: instant

---

## Security Testing

### XSS Prevention
```javascript
// Test HTML injection
Name: <script>alert('XSS')</script>
// Should not execute script
// Should escape HTML tags
```

### SQL Injection (if DB added)
```
Email: " OR 1=1 --
// Should not break query
// Data should be sanitized
```

### CSRF Protection
- Current version uses POST method
- For production, add CSRF tokens to PHP:
```php
// Generate token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Validate in form submission
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token validation failed');
}
```

---

## Data Storage

### Current Method
- Data logged to `submissions.log`
- Plain text, newline-delimited JSON
- Format: `{"firstName":"John",...}`

### Upgrade Options

**Option 1: Database**
```php
// Add to process_form.php
$conn = new mysqli("localhost", "user", "password", "database");
$sql = "INSERT INTO applications (firstName, lastName, email) 
        VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $firstName, $lastName, $email);
$stmt->execute();
```

**Option 2: JSON File**
```php
$data = json_decode(file_get_contents('submissions.json'), true) ?? [];
$data[] = $submissionData;
file_put_contents('submissions.json', json_encode($data));
```

**Option 3: Email Notification**
```php
mail($email, "Application Received", 
     "Thank you for your application, $firstName");
```

---

## Deployment Steps

1. **Local Testing** (completed)
2. **Choose hosting** (see DEPLOYMENT.md)
3. **Upload files** via FTP or control panel
4. **Test live** version
5. **Set up domain** (if using paid host)
6. **Enable SSL** (free with most hosts)
7. **Share URL** with users

---

## File Permissions

For web hosting, set proper permissions:

```bash
# On Linux/Unix server via SSH
chmod 644 *.html *.css *.js
chmod 644 *.php
chmod 755 .
chmod 666 submissions.log
```

---

## Browser Support

| Browser | Version | Support |
|---------|---------|---------|
| Chrome | 90+ | ✅ Full |
| Firefox | 88+ | ✅ Full |
| Safari | 14+ | ✅ Full |
| Edge | 90+ | ✅ Full |
| IE | 11 | ❌ No |
| Mobile Safari | iOS 12+ | ✅ Full |
| Chrome Mobile | 90+ | ✅ Full |

---

## Troubleshooting Logs

### PHP Error Logs
```powershell
# XAMPP on Windows
type 'C:\xampp\apache\logs\error.log'

# On Linux
tail -f /var/log/apache2/error.log
```

### Submission Logs
```powershell
# View submissions
type 'd:\web_tech_project\application_website\submissions.log'

# Or with PowerShell
Get-Content 'd:\web_tech_project\application_website\submissions.log'
```

### Browser Network Logs
1. Open DevTools (F12)
2. Go to "Network" tab
3. Submit form
4. Look for POST request to `process_form.php`
5. Check Response tab for server response

---

## Next Steps

1. ✅ Test locally using XAMPP/PHP server
2. ✅ Verify all validations work
3. ✅ Check success modal displays
4. ✅ Choose cloud hosting platform
5. ✅ Upload to cloud (see DEPLOYMENT.md)
6. ✅ Test live version
7. ✅ Share with users/submit assignment

---

## Support Resources

- **jQuery Docs**: https://api.jquery.com/
- **PHP Docs**: https://www.php.net/docs.php
- **CSS Reference**: https://developer.mozilla.org/en-US/docs/Web/CSS
- **XAMPP**: https://www.apachefriends.org/
- **Form Validation**: https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation

---

**Version**: 1.0
**Last Updated**: December 2025

For deployment instructions, see `DEPLOYMENT.md`
For full documentation, see `README.md`
