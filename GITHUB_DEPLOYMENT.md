# GitHub Deployment Guide for Prac6

## ✅ Fixed Issues
- All inline CSS has been removed and consolidated into `style.css`
- All PHP and HTML files now properly reference the external CSS file
- Consistent styling across all pages (index.html, success.php, error.php, view_registrations.php)
- Removed css folder and basic_style.css - now using single style.css file

## 📁 File Structure for GitHub
```
prac6/
├── index.html              # Main registration form
├── success.php             # Registration success page
├── error.php               # Registration error page  
├── view_registrations.php  # View all registrations
├── process_registration.php # Form processing
├── style.css               # All styles consolidated here
├── js/
│   └── basic_script.js     # JavaScript functionality
└── GITHUB_DEPLOYMENT.md    # This guide
```

## 🚀 GitHub Pages Deployment Steps

### 1. Upload Files to GitHub
1. Create a new repository on GitHub
2. Upload all files maintaining the folder structure above
3. Make sure the `css/` folder and `basic_style.css` are uploaded

### 2. Enable GitHub Pages
1. Go to your repository Settings
2. Scroll to "Pages" section
3. Select source: "Deploy from a branch"
4. Choose branch: "main" or "master"
5. Choose folder: "/ (root)"
6. Click "Save"

### 3. Important Notes for GitHub Pages

#### ⚠️ PHP Limitations
- GitHub Pages only supports static files (HTML, CSS, JS)
- PHP files will NOT work on GitHub Pages
- Consider using:
  - **Netlify**: Supports PHP through serverless functions
  - **Vercel**: Good for PHP projects
  - **Heroku**: Full PHP support
  - **000webhost**: Free PHP hosting

#### ✅ What Will Work on GitHub Pages
- `index.html` - Will work perfectly with full styling
- CSS files - All styling will load correctly
- JavaScript files - All functionality will work

#### ❌ What Won't Work on GitHub Pages
- `process_registration.php` - Form processing
- `success.php` - Success page
- `error.php` - Error page  
- `view_registrations.php` - Data viewing

### 4. Alternative Solutions

#### Option A: Static Demo Version
Create `demo.html` that showcases the form design:
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration Demo - Meet Savani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Copy content from index.html -->
    <!-- Add note: "Demo version - form processing requires PHP server" -->
</body>
</html>
```

#### Option B: Use Alternative Hosting
1. **Netlify** (Recommended for PHP):
   - Drag & drop your folder to netlify.app
   - Supports form processing without PHP

2. **Vercel**:
   - Connect your GitHub repo
   - Deploy with PHP support

3. **InfinityFree** or **000webhost**:
   - Free PHP hosting
   - Upload files via FTP

### 5. Troubleshooting CSS Issues

#### If CSS doesn't load on GitHub Pages:
1. Check file paths are correct: `href="style.css"`
2. Ensure CSS file is in the repository
3. Check browser developer tools for 404 errors
4. Make sure filenames match exactly (case-sensitive)

#### Browser Cache Issues:
- Press Ctrl+F5 (Windows) or Cmd+Shift+R (Mac) to force refresh
- Or add version parameter: `href="style.css?v=1"`

### 6. Test Your Deployment

1. Open your GitHub Pages URL
2. Check if `index.html` loads with proper styling
3. Test responsive design on mobile
4. Verify all CSS animations and effects work

## 📝 Quick Fix Checklist

- ✅ All files use `<link rel="stylesheet" href="style.css">`
- ✅ No inline styles in HTML/PHP files
- ✅ CSS file exists at `style.css` (root level)
- ✅ File paths are relative (no absolute paths)
- ✅ All files uploaded to GitHub with correct structure

## 🎯 Result
Your registration form will now display perfectly on any hosting platform that supports the file structure, with beautiful, consistent styling across all pages!
