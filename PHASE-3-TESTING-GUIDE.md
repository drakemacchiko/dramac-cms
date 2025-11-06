# TESTING GUIDE - PHASE 3
## Frontend & Theming System Testing

### 🎯 Testing Overview

This guide provides comprehensive testing procedures for Phase 3 features of the Dramac CMS, covering frontend functionality, theming system, API endpoints, admin interfaces, and performance optimization.

---

## 🧪 Pre-Testing Setup

### Environment Requirements
```bash
# Ensure you have the following installed:
- PHP 8.2+
- Laravel 11
- Node.js 18+
- Redis (recommended for caching)
- MySQL 8.0+
```

### Database Setup
```bash
# Run migrations for Phase 3 tables
php artisan migrate

# Seed test data (optional)
php artisan db:seed

# Clear and warm up caches
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

### Test Data Creation
```bash
# Create test tenant and user
php artisan tinker

# In tinker:
$tenant = App\Models\Tenant::create(['name' => 'Test Tenant', 'domain' => 'test.local']);
$user = App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password'),
    'tenant_id' => $tenant->id
]);
```

---

## 🎨 Frontend Theme System Testing

### Test 1: Basic Theme Rendering
**Objective**: Verify that the frontend displays correctly with default theme

**Steps**:
1. Navigate to your site's homepage
2. Verify page loads without errors
3. Check responsive design on mobile/tablet/desktop
4. Validate HTML structure and CSS loading

**Expected Results**:
- Page loads in <3 seconds
- All CSS and JavaScript files load successfully
- Mobile navigation works properly
- No console errors

### Test 2: Theme Customization
**Objective**: Test theme settings functionality

**Steps**:
1. Log into admin panel (/admin)
2. Navigate to "Theme Settings"
3. Change primary color to #ff6b6b
4. Upload a custom logo
5. Save changes and view frontend

**Expected Results**:
- Color changes reflect immediately
- Logo appears in header
- Changes persist after page reload
- Tenant isolation maintained

### Test 3: Multi-Device Compatibility
**Objective**: Ensure responsive design works across devices

**Test Matrix**:
| Device | Screen Size | Expected Layout |
|--------|-------------|-----------------|
| Mobile | 375px | Single column, collapsed menu |
| Tablet | 768px | Two columns, expanded menu |
| Desktop | 1200px+ | Full layout, all elements visible |

---

## 🧭 Navigation System Testing

### Test 4: Menu Builder Interface
**Objective**: Verify drag-and-drop menu builder works

**Steps**:
1. Go to Admin → Navigation Menus
2. Create new menu named "Main Menu"
3. Add menu items using drag-and-drop
4. Create nested menu structure
5. Save and assign to "header" location

**Expected Results**:
- Drag-and-drop functions smoothly
- Nested items display with proper indentation
- Menu appears on frontend correctly
- Mobile menu collapses/expands properly

### Test 5: Navigation Rendering
**Objective**: Test navigation display and functionality

**Steps**:
1. Create menu with external and internal links
2. Include nested submenus (2-3 levels deep)
3. Set some items as "active"
4. View on frontend and test all links

**Expected Results**:
- All links navigate correctly
- Active states display properly
- Dropdown menus work on hover/click
- Breadcrumbs generate automatically

---

## 🔌 Widget System Testing

### Test 6: Widget Configuration
**Objective**: Test widget creation and management

**Steps**:
1. Go to Admin → Widgets
2. Create "Recent Posts" widget for sidebar
3. Configure to show 5 most recent posts
4. Create "Contact Info" widget for footer
5. Arrange widgets using drag-and-drop

**Expected Results**:
- Widgets save configuration correctly
- Drag-and-drop reordering works
- Widget settings persist
- Changes reflect on frontend immediately

### Test 7: Widget Display
**Objective**: Verify widgets render correctly on frontend

**Steps**:
1. Visit pages with sidebar widgets
2. Check footer widgets on all pages
3. Verify widget content updates dynamically
4. Test widget caching behavior

**Expected Results**:
- Widgets appear in correct positions
- Content updates automatically
- No layout breaking issues
- Performance remains optimal

---

## 📝 Contact Form System Testing

### Test 8: Form Builder Interface
**Objective**: Test contact form creation

**Steps**:
1. Go to Admin → Contact Forms
2. Create new form "Contact Us"
3. Add fields: name, email, subject, message
4. Configure validation rules
5. Enable reCAPTCHA protection

**Expected Results**:
- Form builder interface is intuitive
- Field types work correctly
- Validation rules save properly
- Preview function displays accurately

### Test 9: Form Submission Testing
**Objective**: Test form functionality and spam protection

**Steps**:
1. Navigate to contact page on frontend
2. Submit form with valid data
3. Submit form with invalid data
4. Test reCAPTCHA functionality
5. Check submission inbox in admin

**Expected Results**:
- Valid submissions go through
- Invalid submissions show errors
- reCAPTCHA blocks bot submissions
- Submissions appear in admin inbox
- Email notifications sent (if configured)

### Test 10: Anti-Spam Protection
**Objective**: Verify spam protection mechanisms

**Test Scenarios**:
- Rapid form submissions (rate limiting)
- Missing reCAPTCHA (should fail)
- Honeypot field detection
- XSS attempt in form fields

**Expected Results**:
- Rate limiting blocks rapid submissions
- Security measures prevent spam
- XSS attempts are sanitized
- No security vulnerabilities exposed

---

## 🚀 API Endpoint Testing

### Test 11: API Authentication
**Objective**: Test API authentication and rate limiting

**Steps**:
```bash
# Test without authentication
curl -X GET http://your-site.com/api/pages

# Create API token in admin
# Test with authentication
curl -X GET http://your-site.com/api/pages \
  -H "Authorization: Bearer YOUR_TOKEN"

# Test rate limiting
for i in {1..70}; do curl -X GET http://your-site.com/api/pages; done
```

**Expected Results**:
- Unauthenticated requests return 401 for protected endpoints
- Authenticated requests return data
- Rate limiting kicks in after 60 requests/minute
- Proper error messages returned

### Test 12: API Data Integrity
**Objective**: Verify API returns correct, tenant-scoped data

**Test Matrix**:
| Endpoint | Method | Expected Response |
|----------|--------|-------------------|
| /api/pages | GET | Paginated page list |
| /api/pages/{slug} | GET | Single page data |
| /api/posts | GET | Paginated post list |
| /api/navigation | GET | Menu structures |
| /api/widgets | GET | Widget configurations |

**Validation Points**:
- Data belongs to correct tenant
- Pagination works correctly
- Filtering and sorting function
- Response format is consistent

---

## ⚡ Performance Testing

### Test 13: Caching System
**Objective**: Verify caching improves performance

**Steps**:
1. Clear all caches: `php artisan cache:clear`
2. Load homepage and measure response time
3. Reload same page and measure again
4. Check cache hit rates in monitoring

**Expected Results**:
- First load: 2-3 seconds
- Cached load: <1 second  
- Cache hit rate: >80%
- Memory usage remains stable

### Test 14: Performance Monitoring
**Objective**: Test performance monitoring system

**Steps**:
1. Generate performance report: `php artisan performance:report`
2. Load several pages to generate metrics
3. Check monitoring dashboard in admin
4. Verify slow query detection

**Expected Results**:
- Report generates without errors
- Metrics are accurate and realistic
- Dashboard updates in real-time
- Alerts trigger for performance issues

### Test 15: Load Testing
**Objective**: Test system under concurrent load

**Setup**:
```bash
# Install Apache Bench
apt-get install apache2-utils

# Run load tests
ab -n 1000 -c 10 http://your-site.com/
ab -n 500 -c 5 http://your-site.com/api/pages
```

**Performance Targets**:
- 1000 requests in <30 seconds
- 0% error rate
- Memory usage <512MB
- CPU usage <80%

---

## 🔒 Security Testing

### Test 16: Input Validation
**Objective**: Test input sanitization and validation

**Test Cases**:
```html
<!-- XSS attempts -->
<script>alert('xss')</script>
javascript:alert('xss')

<!-- SQL injection attempts -->
'; DROP TABLE users; --
' OR '1'='1

<!-- File upload attacks -->
Upload .php file as image
Upload file with malicious headers
```

**Expected Results**:
- All malicious input is sanitized
- File uploads are validated properly
- No code execution occurs
- Proper error messages shown

### Test 17: Access Control
**Objective**: Verify tenant isolation and permissions

**Steps**:
1. Create two different tenants
2. Log in as user from Tenant A
3. Attempt to access Tenant B's data via:
   - Direct URL manipulation
   - API endpoints
   - Admin interfaces

**Expected Results**:
- No cross-tenant data access
- Proper 403/404 errors returned
- User sessions isolated correctly
- API tokens respect tenant scope

---

## 🛠️ Admin Interface Testing

### Test 18: Filament Resource Functionality
**Objective**: Test all Phase 3 admin interfaces

**Resources to Test**:
- Theme Settings Resource
- Navigation Menu Resource  
- Widget Resource
- Contact Form Resource

**Test Scenarios per Resource**:
- Create new record
- Edit existing record
- Delete record
- Bulk operations
- Search and filtering
- Validation error handling

### Test 19: File Upload System
**Objective**: Test file uploads in admin

**Steps**:
1. Upload logo in Theme Settings
2. Upload multiple files at once
3. Test file size limits
4. Test file type restrictions
5. Verify files are stored correctly

**Expected Results**:
- Files upload successfully
- Thumbnails generate properly  
- File permissions are secure
- Storage quotas enforced

---

## 📊 Integration Testing

### Test 20: Multi-Component Integration
**Objective**: Test how all Phase 3 components work together

**Scenario**: Complete website setup workflow
1. Configure theme settings
2. Build navigation menus
3. Set up widgets
4. Create contact form
5. Test frontend functionality
6. Verify API responses
7. Check performance metrics

**Success Criteria**:
- All components integrate seamlessly
- No conflicts between systems
- Data consistency maintained
- Performance targets met

---

## 🚨 Error Scenario Testing

### Test 21: Graceful Error Handling
**Objective**: Verify system handles errors gracefully

**Error Scenarios**:
- Database connection failure
- Cache server unavailable
- Missing template files
- Invalid configuration
- Memory limit exceeded

**Expected Behavior**:
- User-friendly error messages
- System continues functioning
- Logs capture error details
- Fallback mechanisms activate

---

## 📈 Performance Benchmarks

### Acceptance Criteria

| Metric | Target | Test Method |
|--------|--------|-------------|
| Page Load Time | <2s | Chrome DevTools |
| API Response Time | <500ms | Postman/curl |
| Cache Hit Rate | >85% | Performance monitoring |
| Mobile Performance | >90 | Lighthouse audit |
| Error Rate | <1% | Log analysis |
| Uptime | >99.9% | Monitoring tools |

---

## 🏁 Test Completion Checklist

### Phase 3 Testing Sign-off

- [ ] All frontend themes render correctly
- [ ] Navigation system functions properly  
- [ ] Widget system works as expected
- [ ] Contact forms submit successfully
- [ ] API endpoints respond correctly
- [ ] Performance targets achieved
- [ ] Security measures effective
- [ ] Admin interfaces functional
- [ ] Integration testing passed
- [ ] Error handling verified
- [ ] Documentation updated
- [ ] Deployment ready

### Final Testing Report

**Testing Summary**:
- Total Test Cases: 21
- Test Cases Passed: ___/21
- Critical Issues Found: ___
- Performance Issues: ___
- Security Issues: ___

**Recommendation**: 
- [ ] Ready for production deployment
- [ ] Requires additional testing
- [ ] Critical issues must be resolved

---

## 🔧 Troubleshooting Guide

### Common Issues

**Theme Not Loading**:
- Check file permissions
- Verify asset compilation
- Clear browser cache
- Check for CSS/JS errors

**API Returning 500 Errors**:
- Check database connection
- Verify authentication
- Review application logs
- Check rate limiting

**Forms Not Submitting**:
- Verify CSRF tokens
- Check validation rules
- Test reCAPTCHA configuration
- Review form action URLs

**Performance Issues**:
- Check cache configuration
- Monitor database queries
- Verify Redis connection
- Review error logs

---

*Testing Guide Version: 1.0*  
*Last Updated: December 2024*  
*Project: Dramac CMS Phase 3*