# 🤖 Dramac CMS - AI Development Prompts Guide

**Project**: Laravel-based Multi-Tenant CMS Platform  
**Version**: 1.0  
**Last Updated**: November 2025  
**Target**: Step-by-step AI-assisted development

---

## 📋 **Project Context (Always Include This)**

```
DRAMAC CMS PROJECT CONTEXT:
- Building a Laravel-based multi-tenant CMS platform
- Target: Small businesses and agencies
- Architecture: Multi-tenant with role-based access control
- Tech Stack: Laravel 11, Filament Admin, MySQL, Tailwind CSS
- Deployment: Laravel Forge/DigitalOcean
- Key Features: Page management, user roles, subscription billing, modular extensions
- Development Approach: MVP-first, phase-by-phase expansion
```

---

## 🚀 **PHASE 1: Foundation & Core Setup**
*Timeline: Weeks 1-4*

### **1.1 Project Initialization**
```
PROMPT:
Create a new Laravel 11 project for a multi-tenant CMS called "Dramac CMS". 

Requirements:
- Use Laravel 11 with Breeze authentication
- Install Filament v3 for admin panel
- Set up Tailwind CSS
- Configure multi-tenant architecture using Stancl/Tenancy package
- Create basic folder structure: app/Models, app/Http/Controllers/Admin, resources/views/admin
- Set up environment configuration for local development
- Include basic .gitignore and README.md

Please provide complete installation commands and initial configuration files.
```

### **1.2 Database Architecture**
```
PROMPT:
Design and create the database schema for Dramac CMS multi-tenant architecture.

Context: Laravel 11 multi-tenant CMS with the following entities:
- Tenants (clients/websites)
- Users (with roles: super_admin, tenant_admin, editor)
- Pages (dynamic content pages)
- Posts (blog posts)
- Media (file uploads)
- Settings (site configuration)

Requirements:
1. Create tenant migration with: name, domain, subdomain, status, plan_type, created_at, updated_at
2. Create users table with tenant_id relationship and role enum
3. Create pages table with: title, slug, content, meta_title, meta_description, status, tenant_id
4. Create posts table similar to pages but with categories
5. Create media table for file management
6. Create settings table for tenant-specific configurations
7. Set up proper foreign key relationships and indexes
8. Include model files with relationships and scopes

Provide complete migrations, models with relationships, and seeders for testing data.
```

### **1.3 Authentication & Authorization**
```
PROMPT:
Implement authentication and role-based authorization system for Dramac CMS.

Context: Multi-tenant Laravel CMS with these user roles:
- super_admin: Platform administrator (manages all tenants)
- tenant_admin: Client administrator (full access to their tenant)
- editor: Content editor (limited access to content management)

Requirements:
1. Extend Laravel Breeze with tenant-aware authentication
2. Create middleware for tenant identification and role checking
3. Implement role-based permissions using Spatie Permission package
4. Create authorization policies for Pages, Posts, Media models
5. Set up tenant-specific user registration and login flows
6. Create admin middleware that restricts access based on roles
7. Add tenant context to all authenticated routes
8. Include password reset functionality that respects tenant boundaries

Provide complete middleware, policies, controllers, and routes with proper error handling.
```

---

## 🎨 **PHASE 2: Admin Interface & Content Management**
*Timeline: Weeks 5-8*

### **2.1 Filament Admin Setup**
```
PROMPT:
Create a comprehensive Filament v3 admin panel for Dramac CMS with tenant-aware resources.

Context: Multi-tenant CMS where tenant_admins manage their content and super_admins manage the platform.

Requirements:
1. Configure Filament with multi-tenant support
2. Create Filament resources for:
   - Pages (with rich text editor, SEO fields, status management)
   - Posts (with categories, tags, scheduling)
   - Media Library (with upload, organization, search)
   - Users (tenant-scoped user management)
   - Settings (tenant-specific configuration)

3. Implement role-based resource access:
   - Super admins see all tenants and platform settings
   - Tenant admins see only their tenant's content
   - Editors have limited access to content creation/editing

4. Add dashboard widgets showing:
   - Content statistics (pages, posts, media count)
   - Recent activity
   - Quick actions

5. Include bulk actions, search, filtering, and sorting
6. Set up proper form validation and error handling
7. Add custom styling to match brand requirements

Provide complete Filament resource files, custom components, and configuration.
```

### **2.2 Content Management System**
```
PROMPT:
Build the core content management functionality for Dramac CMS pages and posts.

Context: Laravel multi-tenant CMS where users create and manage website content with SEO optimization.

Requirements:
1. Page Management System:
   - Rich text editor (TinyMCE or CKEditor integration)
   - SEO fields: meta title, description, OG tags, schema markup
   - Slug generation and validation
   - Page templates/layouts selection
   - Draft/Published status workflow
   - Page hierarchy (parent/child relationships)

2. Blog Post System:
   - All page features plus categories and tags
   - Featured images and galleries
   - Publishing schedule
   - Author attribution
   - Comment system (optional)

3. Media Management:
   - File upload with validation (images, PDFs, videos)
   - Automatic image optimization and resizing
   - Media organization with folders/categories
   - Alt text and descriptions for accessibility
   - Usage tracking (which content uses which media)

4. Frontend Integration:
   - API endpoints for headless use
   - Blade template rendering for traditional approach
   - SEO-optimized URLs and meta tags
   - Sitemap generation

Provide complete controllers, models, views, and API resources with proper validation and security.
```

---

## 🏗️ **PHASE 3: Frontend & Theming System**
*Timeline: Weeks 9-12*

### **3.1 Frontend Architecture**
```
PROMPT:
Create a flexible frontend system for Dramac CMS that supports both traditional and headless approaches.

Context: Multi-tenant CMS where each tenant needs their own branded website with customizable themes.

Requirements:
1. Theme System:
   - Blade-based theme structure with inheritance
   - Customizable layouts: default, home, page, post, archive
   - Theme configuration file for colors, fonts, layout options
   - Asset compilation with Vite
   - Mobile-responsive design with Tailwind CSS

2. Frontend Controllers:
   - Public website routes for each tenant
   - SEO-optimized page rendering
   - Dynamic menu generation
   - Search functionality
   - Contact forms and lead capture

3. API Layer (for headless option):
   - RESTful API for pages, posts, media
   - Authentication tokens for frontend frameworks
   - Rate limiting and caching
   - API documentation with Laravel Sanctum

4. Tenant-Specific Routing:
   - Subdomain routing (tenant.dramaccms.com)
   - Custom domain support preparation
   - SSL configuration
   - 404 and error page handling

5. Performance Optimization:
   - Page caching with Redis
   - Image optimization and CDN preparation
   - Minification and compression

Provide complete frontend architecture with sample themes, API controllers, and performance optimizations.
```

### **3.2 Customization & Settings**
```
PROMPT:
Build a comprehensive settings and customization system for Dramac CMS tenants.

Context: Each tenant needs to customize their website appearance, functionality, and configuration without code changes.

Requirements:
1. Site Settings Management:
   - Basic info: site name, description, logo, favicon
   - Contact information and social media links
   - SEO defaults: meta descriptions, keywords, analytics codes
   - Email configuration for forms and notifications
   - Theme selection and customization options

2. Theme Customizer:
   - Color scheme editor (primary, secondary, accent colors)
   - Typography options (Google Fonts integration)
   - Layout settings (sidebar position, header style)
   - Logo and branding uploads
   - Custom CSS injection option

3. Navigation Management:
   - Drag-and-drop menu builder
   - Multi-level menu support
   - Menu location assignment (header, footer, sidebar)
   - Custom link and page integration

4. Widget System:
   - Sidebar and footer widget areas
   - Built-in widgets: recent posts, contact info, social links
   - Custom HTML widget for advanced users

5. Form Builder:
   - Contact forms with custom fields
   - Lead capture forms
   - Form submission handling and email notifications
   - Anti-spam protection (reCAPTCHA integration)

Provide complete settings system with intuitive admin interface and frontend rendering.
```

---

## 💳 **PHASE 4: Subscription & Billing System**
*Timeline: Weeks 13-16*

### **4.1 Subscription Management**
```
PROMPT:
Implement a complete subscription and billing system for Dramac CMS using Laravel Cashier.

Context: SaaS platform where tenants pay monthly/yearly subscriptions with different feature tiers.

Requirements:
1. Subscription Plans:
   - Basic Plan: 5 pages, 1 user, basic support
   - Professional Plan: unlimited pages, 5 users, priority support, e-commerce module
   - Enterprise Plan: everything + custom domain, white-label, API access
   - Create plan seeder with features and pricing

2. Laravel Cashier Integration:
   - Stripe integration for payment processing
   - Subscription lifecycle management (create, update, cancel, resume)
   - Prorated upgrades and downgrades
   - Failed payment handling and retry logic
   - Invoice generation and email delivery

3. Feature Gating:
   - Middleware to check subscription status and plan limits
   - Feature availability based on subscription tier
   - Usage tracking (pages created, users added, storage used)
   - Graceful degradation when limits exceeded

4. Admin Interface:
   - Subscription management in Filament admin
   - Payment history and invoice access
   - Plan upgrade/downgrade flows
   - Subscription analytics and reporting

5. Customer Portal:
   - Self-service billing management
   - Invoice downloads
   - Payment method updates
   - Subscription cancellation

Provide complete billing system with proper error handling, webhooks, and security measures.
```

### **4.2 Usage Tracking & Analytics**
```
PROMPT:
Create a comprehensive usage tracking and analytics system for Dramac CMS.

Context: SaaS platform needs to track feature usage, enforce limits, and provide insights to both tenants and platform administrators.

Requirements:
1. Usage Metrics Tracking:
   - Page views and visitor analytics
   - Content creation metrics (pages, posts, media uploads)
   - User activity and login frequency
   - Storage usage (media files, database size)
   - Bandwidth consumption

2. Subscription Limit Enforcement:
   - Real-time checking against plan limits
   - Soft limits with warnings before hard limits
   - Automatic notifications when approaching limits
   - Graceful handling when limits are exceeded

3. Analytics Dashboard:
   - Tenant dashboard with their website statistics
   - Super admin dashboard with platform-wide metrics
   - Revenue analytics and subscription trends
   - Usage patterns and popular features

4. Reporting System:
   - Automated monthly usage reports
   - Custom date range reporting
   - Export functionality (PDF, CSV)
   - Email delivery of reports

5. Performance Monitoring:
   - Page load times and performance metrics
   - Error tracking and reporting
   - Uptime monitoring
   - Database query optimization tracking

Provide complete analytics system with efficient data collection, storage, and visualization.
```

---

## 🔧 **PHASE 5: Advanced Features & Extensions**
*Timeline: Weeks 17-20*

### **5.1 E-commerce Module**
```
PROMPT:
Build a comprehensive e-commerce extension for Dramac CMS with product management and checkout.

Context: Optional paid module that transforms tenant websites into online stores with full e-commerce functionality.

Requirements:
1. Product Management:
   - Product catalog with categories and tags
   - Variable products (size, color, etc.) and product variants
   - Inventory tracking and stock management
   - Product images, galleries, and descriptions
   - SEO optimization for product pages
   - Bulk import/export functionality

2. Shopping Cart & Checkout:
   - Session-based shopping cart
   - Guest and registered user checkout
   - Multiple payment gateways (Stripe, PayPal, bank transfer)
   - Shipping calculation and tax handling
   - Coupon and discount code system
   - Order confirmation and tracking

3. Order Management:
   - Order processing workflow (pending, processing, shipped, delivered)
   - Inventory adjustment on order completion
   - Automated email notifications (order confirmation, shipping updates)
   - Order history and customer accounts
   - Refund and return handling

4. Store Settings:
   - Payment gateway configuration
   - Shipping methods and rates
   - Tax settings and calculations
   - Store policies (terms, privacy, returns)
   - Email template customization

5. Reporting:
   - Sales analytics and revenue tracking
   - Popular products and inventory reports
   - Customer analytics and lifetime value
   - Tax reporting and export functionality

Only activate for tenants with Professional+ plans. Provide complete e-commerce system with proper security and PCI compliance considerations.
```

### **5.2 Booking & Appointment System**
```
PROMPT:
Create a booking and appointment scheduling module for Dramac CMS service-based businesses.

Context: Extension module for businesses that need appointment booking (salons, consultants, healthcare, etc.).

Requirements:
1. Service Management:
   - Service catalog with descriptions, duration, and pricing
   - Service categories and staff assignment
   - Service availability and scheduling rules
   - Seasonal pricing and special offers
   - Service images and detailed descriptions

2. Calendar & Scheduling:
   - Interactive booking calendar for customers
   - Staff schedule management and availability
   - Time slot configuration (15min, 30min, 1hr intervals)
   - Buffer time between appointments
   - Recurring appointment support
   - Holiday and blackout date management

3. Booking Process:
   - Customer information collection
   - Service selection and staff preference
   - Date/time selection with real-time availability
   - Payment processing (deposits or full payment)
   - Booking confirmation and calendar integration

4. Notifications & Reminders:
   - Email confirmations for bookings
   - SMS reminders (via Twilio integration)
   - Staff notifications for new bookings
   - Automated follow-up emails
   - Cancellation and rescheduling notifications

5. Admin Management:
   - Booking overview and calendar view
   - Customer database and booking history
   - Staff schedule management
   - Revenue reporting and popular services
   - Cancellation and no-show tracking

Integrate with Google Calendar and provide mobile-responsive booking interface. Include proper timezone handling and conflict prevention.
```

---

## 🤖 **PHASE 6: AI & Automation Features**
*Timeline: Weeks 21-24*

### **6.1 AI Content Generation**
```
PROMPT:
Integrate AI-powered content generation features into Dramac CMS using OpenAI GPT API.

Context: Premium feature that helps users create content faster with AI assistance for blog posts, product descriptions, and SEO optimization.

Requirements:
1. Content Generation Tools:
   - Blog post generator from topics and keywords
   - Product description generator from basic product info
   - Meta description and title optimization
   - Social media post generation from blog content
   - Email newsletter content creation

2. AI Writing Assistant:
   - Real-time writing suggestions and improvements
   - Tone adjustment (professional, casual, friendly)
   - Grammar and spell checking enhancement
   - Content expansion and summarization
   - Keyword integration for SEO optimization

3. Image Generation (Optional):
   - AI image generation for blog posts and products
   - Image alt-text generation for accessibility
   - Image optimization suggestions
   - Stock photo recommendations

4. SEO Optimization:
   - Automated meta tag generation
   - Content analysis for SEO improvements
   - Keyword density optimization
   - Readability score and suggestions
   - Schema markup generation

5. Admin Controls:
   - AI usage tracking and limits per plan
   - Custom prompts and templates for different industries
   - Content approval workflow for AI-generated content
   - API key management and cost tracking

Implement proper API rate limiting, content filtering, and cost controls. Make this a premium add-on feature with usage-based pricing.
```

### **6.2 Marketing Automation**
```
PROMPT:
Build marketing automation tools for Dramac CMS to help tenants engage customers and grow their business.

Context: Advanced feature set for Professional+ plans that automates marketing tasks and customer engagement.

Requirements:
1. Email Marketing:
   - Newsletter subscription management with double opt-in
   - Automated welcome series for new subscribers
   - Email template builder with drag-and-drop interface
   - Segmentation based on customer behavior and demographics
   - A/B testing for subject lines and content
   - Analytics tracking (open rates, click rates, conversions)

2. Lead Management:
   - Contact form submissions automatically added to CRM
   - Lead scoring based on website activity and engagement
   - Automated follow-up sequences for new leads
   - Lead assignment to sales team members
   - Activity tracking and notes system

3. Customer Journey Automation:
   - Trigger-based email sequences (abandoned cart, post-purchase)
   - Birthday and anniversary campaigns
   - Win-back campaigns for inactive customers
   - Referral program automation
   - Review request automation after purchases

4. Social Media Integration:
   - Auto-posting blog content to social platforms
   - Social media scheduling and calendar
   - Social proof widgets (testimonials, reviews)
   - Social login integration
   - Social sharing optimization

5. Analytics & Reporting:
   - Customer lifetime value tracking
   - Campaign performance analytics
   - Conversion funnel analysis
   - ROI tracking for marketing campaigns
   - Automated performance reports

Integrate with popular email services (Mailchimp, ConvertKit) and social platforms. Include GDPR compliance features and proper data handling.
```

---

## 🚀 **PHASE 7: Deployment & Production Optimization**
*Timeline: Weeks 25-28*

### **7.1 Production Deployment**
```
PROMPT:
Set up production-ready deployment for Dramac CMS with proper security, performance, and monitoring.

Context: Multi-tenant SaaS platform needs robust production environment with auto-scaling, backups, and monitoring.

Requirements:
1. Server Configuration:
   - Laravel Forge setup with DigitalOcean droplets
   - Load balancer configuration for high availability
   - Database optimization with read replicas
   - Redis caching for sessions and application cache
   - CDN integration for static assets and media files

2. Security Implementation:
   - SSL certificates for all domains (Let's Encrypt)
   - Firewall configuration and intrusion detection
   - Regular security updates and patch management
   - Database encryption and secure connections
   - API rate limiting and DDoS protection
   - Backup encryption and secure storage

3. Performance Optimization:
   - PHP OPcache and application optimization
   - Database query optimization and indexing
   - Image optimization and lazy loading
   - Gzip compression and asset minification
   - Browser caching headers and cache control

4. Monitoring & Logging:
   - Application performance monitoring (New Relic/Datadog)
   - Error tracking and alerting (Bugsnag/Sentry)
   - Server monitoring (CPU, memory, disk usage)
   - Database performance monitoring
   - Uptime monitoring with alerts

5. Backup & Recovery:
   - Automated daily database backups
   - File system backups for media uploads
   - Backup verification and integrity checks
   - Point-in-time recovery procedures
   - Disaster recovery documentation

Provide complete deployment scripts, monitoring setup, and operational procedures for production environment.
```

### **7.2 Maintenance & Support System**
```
PROMPT:
Create a comprehensive maintenance and customer support system for Dramac CMS SaaS platform.

Context: Production SaaS platform needs systematic maintenance, updates, and customer support workflows.

Requirements:
1. Update Management:
   - Automated security patch deployment
   - Feature rollout system with gradual deployment
   - Database migration management across tenants
   - Rollback procedures for failed updates
   - Testing environment mirroring production

2. Customer Support Portal:
   - Ticketing system integrated with admin panel
   - Knowledge base and FAQ system
   - Video tutorials and documentation
   - Live chat integration (optional)
   - Customer feedback and feature request tracking

3. Health Monitoring:
   - Application health checks and status page
   - Automated alerts for system issues
   - Performance degradation detection
   - Capacity planning and scaling alerts
   - SLA monitoring and reporting

4. Maintenance Workflows:
   - Scheduled maintenance windows with notifications
   - Database optimization and cleanup routines
   - Log rotation and archive management
   - Security scan automation
   - Performance audit procedures

5. Analytics & Business Intelligence:
   - Customer usage analytics and trends
   - Revenue tracking and financial reporting
   - Churn analysis and retention metrics
   - Feature adoption tracking
   - Support ticket analysis and resolution times

Include comprehensive documentation for operations team and customer onboarding materials.
```

---

## 📚 **Session Consistency Guidelines**

### **Before Starting Each Session:**
1. Always include the full project context at the beginning
2. Reference the current phase and previous work completed
3. Ask for current project status and any issues encountered
4. Review the specific requirements for the current task

### **During Development:**
1. Follow Laravel 11 best practices and conventions
2. Maintain consistent code style and documentation
3. Include proper error handling and validation
4. Write tests for critical functionality
5. Use descriptive variable and method names

### **After Each Task:**
1. Provide testing instructions and verification steps
2. Document any changes to database schema or configuration
3. Update any relevant documentation or README files
4. Suggest next steps and potential improvements

### **Code Quality Standards:**
```
- Follow PSR-12 coding standards
- Use type hints and return types
- Write comprehensive docblocks
- Implement proper exception handling
- Include unit and feature tests
- Use Laravel's built-in security features
- Optimize database queries and use indexes
- Implement proper caching strategies
```

---

## 🔄 **Phase Transition Checklist**

Before moving to the next phase, ensure:
- [ ] All requirements from current phase are completed
- [ ] Code is tested and working correctly
- [ ] Database migrations are applied and working
- [ ] Documentation is updated
- [ ] Performance is acceptable
- [ ] Security considerations are addressed
- [ ] Next phase dependencies are ready

---

*This document should be updated as the project evolves and new requirements are identified.*