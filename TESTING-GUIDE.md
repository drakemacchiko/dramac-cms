# 🧪 DRAMAC CMS - TESTING SETUP & SCENARIOS GUIDE

## 🚀 **ENVIRONMENT SETUP PREREQUISITES**

### **Step 1: Install Required Software**
1. **Install PHP 8.2+**
   - Download from: https://windows.php.net/download/
   - Add to Windows PATH environment variable
   - Enable required extensions in php.ini:
     - extension=pdo_mysql
     - extension=mbstring
     - extension=openssl
     - extension=curl
     - extension=gd
     - extension=zip

2. **Install Composer**
   - Download from: https://getcomposer.org/download/
   - Follow Windows installation wizard

3. **Install Node.js & NPM**
   - Download from: https://nodejs.org/
   - Choose LTS version (18.x or 20.x)

4. **Install MySQL**
   - Use XAMPP: https://www.apachefriends.org/
   - Or MySQL standalone: https://dev.mysql.com/downloads/mysql/

### **Step 2: Project Setup Commands**
Run these commands in PowerShell from the project directory:

```powershell
# Navigate to project
cd f:\dramac-cms

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file (edit manually)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=dramac_cms
# DB_USERNAME=root
# DB_PASSWORD=

# Run database migrations and seeders
php artisan migrate:fresh --seed

# Build frontend assets
npm run build

# Create storage symlink
php artisan storage:link

# Start development server
php artisan serve
```

---

## 🧪 **COMPREHENSIVE TESTING SCENARIOS**

### **SCENARIO 1: ADMIN PANEL TESTING** 🔧

#### **Test 1.1: Admin Login & Dashboard**
```
URL: http://localhost:8000/admin
Expected: Filament login page
```

**Steps:**
1. Use seeded admin credentials (check DatabaseSeeder.php)
2. Login successfully
3. Verify dashboard loads with tenant-specific data
4. Check navigation menu shows all resources

**Expected Results:**
- [ ] Login successful with seeded credentials
- [ ] Dashboard displays content statistics
- [ ] Navigation shows: Pages, Posts, Media, Users, Settings
- [ ] No errors in browser console

#### **Test 1.2: Page Management**
```
Action: Create and manage pages
Resource: PageResource
```

**Steps:**
1. Navigate to Pages → Create
2. Fill in form:
   - Title: "Test Page"
   - Slug: Auto-generated "test-page"
   - Content: Rich text with formatting
   - Meta Title: "Test Page SEO Title"
   - Meta Description: "This is a test page"
   - Status: Published
3. Save and verify redirect to Pages list
4. Edit the page and change status to Draft
5. Create child page with parent relationship

**Expected Results:**
- [ ] Rich text editor loads and functions
- [ ] Slug auto-generation works
- [ ] SEO fields save correctly
- [ ] Page hierarchy (parent/child) works
- [ ] Status changes reflect in list view
- [ ] Form validation works for required fields

#### **Test 1.3: Blog Post Management**
```
Action: Create blog posts with categories and tags
Resource: PostResource
```

**Steps:**
1. Navigate to Posts → Create
2. Create categories and tags inline
3. Fill comprehensive post form:
   - Title: "My First Blog Post"
   - Content: Rich text with images
   - Categories: Create "Technology", "News"
   - Tags: Create "laravel", "cms", "tutorial"
   - Featured image upload
   - Publishing schedule
4. Test bulk actions (publish multiple posts)

**Expected Results:**
- [ ] Categories and tags create-on-demand works
- [ ] Featured image upload and preview works
- [ ] Publishing schedule functions
- [ ] Rich text editor supports media embedding
- [ ] Bulk actions work correctly
- [ ] Related content suggestions appear

#### **Test 1.4: Media Library Management**
```
Action: Upload and manage various file types
Resource: MediaResource
```

**Steps:**
1. Navigate to Media → Create
2. Upload different file types:
   - Images: JPG, PNG, WebP
   - Documents: PDF, DOCX
   - Videos: MP4 (small file)
3. Edit media metadata:
   - Alt text
   - Descriptions
   - Captions
4. Test file type filtering
5. Test search functionality

**Expected Results:**
- [ ] Multiple file types upload successfully
- [ ] File type detection works correctly
- [ ] Image preview/thumbnails display
- [ ] Metadata saves correctly
- [ ] Search and filtering work
- [ ] File size limits enforced
- [ ] Download functionality works

#### **Test 1.5: User Management**
```
Action: Manage users with different roles
Resource: UserResource
```

**Steps:**
1. Create new users with different roles:
   - Tenant Admin
   - Editor
2. Test role-based permissions
3. Test user activation/deactivation
4. Test email verification workflow
5. Test user profile management

**Expected Results:**
- [ ] Users create with proper role assignment
- [ ] Role-based access control works
- [ ] User status management functions
- [ ] Profile information saves correctly
- [ ] Avatar upload works
- [ ] Bulk user operations work

#### **Test 1.6: Settings Management**
```
Action: Configure tenant-specific settings
Resource: SettingsResource
```

**Steps:**
1. Create different setting types:
   - Text: Site Name
   - Boolean: Maintenance Mode
   - Select: Theme Selection
   - File: Logo Upload
   - JSON: Configuration Data
2. Test setting groups
3. Test public/private setting flags

**Expected Results:**
- [ ] All setting types work correctly
- [ ] File uploads for settings work
- [ ] JSON settings validate
- [ ] Setting groups organize correctly
- [ ] Public/private flags function

---

### **SCENARIO 2: FRONTEND WEBSITE TESTING** 🌐

#### **Test 2.1: Homepage & Navigation**
```
URL: http://localhost:8000/
Expected: Frontend homepage
```

**Steps:**
1. Visit homepage
2. Test responsive navigation
3. Check mobile menu functionality
4. Verify SEO meta tags (view source)
5. Test search functionality

**Expected Results:**
- [ ] Homepage loads with recent content
- [ ] Navigation menu displays correctly
- [ ] Mobile responsiveness works
- [ ] Meta tags properly set
- [ ] Search returns relevant results
- [ ] No console errors

#### **Test 2.2: Page Display & Hierarchy**
```
URL: http://localhost:8000/{page-slug}
Expected: Individual page display
```

**Steps:**
1. Visit created pages from admin
2. Test page hierarchy with breadcrumbs
3. Check child page navigation
4. Verify SEO optimization
5. Test social sharing buttons

**Expected Results:**
- [ ] Pages display with proper formatting
- [ ] Breadcrumbs show page hierarchy
- [ ] Child pages list correctly
- [ ] Schema markup present (check source)
- [ ] Social sharing buttons work
- [ ] Featured images display correctly

#### **Test 2.3: Blog Functionality**
```
URL: http://localhost:8000/blog
Expected: Blog listing and individual posts
```

**Steps:**
1. Visit blog index page
2. Test category and tag filtering
3. Visit individual blog posts
4. Test related posts functionality
5. Check author information display
6. Test reading time calculation

**Expected Results:**
- [ ] Blog listing shows posts correctly
- [ ] Category/tag filtering works
- [ ] Individual posts display properly
- [ ] Related posts appear
- [ ] Author info and avatars show
- [ ] Reading time calculates correctly
- [ ] Featured posts highlight

#### **Test 2.4: Search & Contact Forms**
```
URL: http://localhost:8000/search
URL: http://localhost:8000/contact
```

**Steps:**
1. Test search across pages and posts
2. Verify search result relevance
3. Test contact form submission
4. Check form validation
5. Test spam protection (if implemented)

**Expected Results:**
- [ ] Search returns relevant results
- [ ] Search results display correctly
- [ ] Contact form submits successfully
- [ ] Form validation works
- [ ] Success/error messages display
- [ ] Anti-spam measures function

---

### **SCENARIO 3: API TESTING** 🔌

#### **Test 3.1: Public API Endpoints**
```
Base URL: http://localhost:8000/api
Authentication: None required for public endpoints
```

**Test using curl or Postman:**

```bash
# Test Pages API
curl -X GET "http://localhost:8000/api/pages" \
  -H "Accept: application/json"

# Test individual page
curl -X GET "http://localhost:8000/api/pages/test-page" \
  -H "Accept: application/json"

# Test Posts API
curl -X GET "http://localhost:8000/api/posts" \
  -H "Accept: application/json"

# Test with filters
curl -X GET "http://localhost:8000/api/posts?category=technology&search=laravel" \
  -H "Accept: application/json"

# Test Media API
curl -X GET "http://localhost:8000/api/media" \
  -H "Accept: application/json"
```

**Expected Results:**
- [ ] All endpoints return JSON responses
- [ ] Pagination works correctly
- [ ] Filtering and search function
- [ ] Rate limiting is enforced
- [ ] Proper HTTP status codes
- [ ] No sensitive data exposed

#### **Test 3.2: Authenticated API Endpoints**
```
Authentication: Laravel Sanctum tokens required
```

**Steps:**
1. Create API token through admin panel
2. Test CRUD operations:
   - Create page via API
   - Update post via API
   - Delete media via API
3. Test authorization (tenant isolation)

**Expected Results:**
- [ ] Token authentication works
- [ ] CRUD operations function
- [ ] Tenant isolation enforced
- [ ] Proper error responses for unauthorized access

---

### **SCENARIO 4: PERFORMANCE TESTING** ⚡

#### **Test 4.1: Caching System**
```
Focus: Cache functionality and performance
```

**Steps:**
1. Check page load times (first visit vs cached)
2. Test cache headers in browser developer tools
3. Verify Redis/cache storage is working
4. Test cache invalidation on content updates
5. Monitor database query counts

**Expected Results:**
- [ ] Cache headers present (X-Cache: HIT/MISS)
- [ ] Significant speed improvement on cached requests
- [ ] Cache invalidates on content changes
- [ ] Database queries optimized with caching

#### **Test 4.2: Image Optimization**
```
Focus: Image processing and optimization
```

**Steps:**
1. Upload large images through media manager
2. Check if images are optimized/resized
3. Test WebP conversion (if enabled)
4. Verify responsive image generation
5. Check file size reductions

**Expected Results:**
- [ ] Large images are automatically resized
- [ ] File sizes reduced appropriately
- [ ] Multiple image sizes generated
- [ ] WebP format used where supported
- [ ] Responsive images load correctly

---

### **SCENARIO 5: SECURITY TESTING** 🔒

#### **Test 5.1: Multi-Tenant Isolation**
```
Focus: Ensure tenant data isolation
```

**Steps:**
1. Create multiple tenant accounts
2. Login to different tenant admin panels
3. Verify users only see their tenant's data
4. Test API endpoints with different tenant contexts
5. Attempt to access other tenant's data

**Expected Results:**
- [ ] Complete data isolation between tenants
- [ ] No cross-tenant data leakage
- [ ] API respects tenant boundaries
- [ ] Unauthorized access properly blocked

#### **Test 5.2: Role-Based Access Control**
```
Focus: User permissions and role enforcement
```

**Steps:**
1. Login with different user roles
2. Test access to restricted resources
3. Verify editors can't access user management
4. Test super admin can see all tenants
5. Check API authentication and authorization

**Expected Results:**
- [ ] Role permissions strictly enforced
- [ ] Unauthorized actions blocked
- [ ] Appropriate error messages displayed
- [ ] No privilege escalation possible

---

## 📊 **TESTING CHECKLIST**

### **Phase 2.1 - Filament Admin Testing**
- [ ] Admin login and authentication
- [ ] PageResource CRUD operations
- [ ] PostResource with categories/tags
- [ ] MediaResource file uploads
- [ ] UserResource role management
- [ ] SettingsResource configuration
- [ ] Bulk actions functionality
- [ ] Search and filtering
- [ ] Form validation
- [ ] Tenant data isolation

### **Phase 2.2 - Frontend Testing**
- [ ] Homepage and navigation
- [ ] Page display and hierarchy
- [ ] Blog listing and individual posts
- [ ] Search functionality
- [ ] Contact forms
- [ ] SEO meta tags and schema markup
- [ ] Responsive design
- [ ] Social sharing
- [ ] Performance optimization

### **API Testing**
- [ ] Public endpoints (GET requests)
- [ ] Authenticated endpoints (CRUD)
- [ ] Rate limiting
- [ ] Tenant-aware responses
- [ ] Proper error handling
- [ ] JSON response format

### **Performance & Security**
- [ ] Caching system functionality
- [ ] Image optimization
- [ ] Multi-tenant isolation
- [ ] Role-based access control
- [ ] Data validation and sanitization

---

## 🐛 **TROUBLESHOOTING GUIDE**

### **Common Issues & Solutions**

#### **Database Connection Issues**
```
Error: Could not connect to database
Solution: 
- Check MySQL is running
- Verify .env database configuration
- Run: php artisan config:clear
```

#### **File Upload Issues**
```
Error: File uploads failing
Solution:
- Check storage/app/public directory exists
- Run: php artisan storage:link
- Verify file permissions
```

#### **Cache Issues**
```
Error: Changes not reflecting
Solution:
- Clear application cache: php artisan cache:clear
- Clear view cache: php artisan view:clear
- Clear config cache: php artisan config:clear
```

#### **Frontend Asset Issues**
```
Error: Styles/scripts not loading
Solution:
- Run: npm run build
- Check public/build directory exists
- Verify Vite configuration
```

---

## 📈 **SUCCESS METRICS**

After completing all tests, you should have:

- ✅ **Functional Admin Panel**: All 5 resources working
- ✅ **Complete Frontend**: Pages, blog, search functioning
- ✅ **Working APIs**: Full CRUD operations available
- ✅ **Performance Optimized**: Caching and optimization active
- ✅ **Security Verified**: Multi-tenant isolation confirmed
- ✅ **Content Management**: End-to-end workflow tested

---

## 🎯 **NEXT STEPS AFTER TESTING**

1. **Document Issues**: Note any bugs or improvements needed
2. **Performance Baseline**: Record load times and optimization metrics
3. **User Feedback**: Gather feedback on admin interface usability
4. **Production Readiness**: Assess if ready for client demonstrations
5. **Phase 3 Planning**: Prepare for theming and customization features

---

*Testing Guide Created: November 5, 2025*  
*For: Dramac CMS Phase 2 Complete Testing*  
*Next: Phase 3 Frontend & Theming System*