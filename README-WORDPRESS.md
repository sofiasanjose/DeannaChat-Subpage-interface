# Deanna Chat Interface - WordPress Installation Guide

## For Hostinger WordPress Installation

### Method 1: Using a Page Template (Recommended)

1. **Upload the Template File:**
   - Go to WordPress Dashboard → Appearance → Theme File Editor
   - Or use FTP/File Manager to access: `/wp-content/themes/YOUR-THEME/`
   - Upload `page-deanna-chat.php` to your active theme folder

2. **Upload the Logo:**
   - Create folder: `/wp-content/themes/YOUR-THEME/assets/`
   - Upload `deanna-logo.png` to this folder
   - Or use WordPress Media Library and update the image path in the template

3. **Create the Page:**
   - Go to Pages → Add New
   - Title: "Chat Interface" (or any name you want)
   - In Page Attributes, select Template: "Deanna Chat Interface"
   - Publish the page

4. **Access Your Page:**
   - Visit: `https://deanna.chat/chat-interface/` (or whatever slug you chose)

### Method 2: Using a Custom HTML Block

1. **Upload Logo to Media Library:**
   - Dashboard → Media → Add New
   - Upload `deanna-logo.png`
   - Copy the image URL

2. **Create New Page:**
   - Pages → Add New
   - Add a Custom HTML block
   - Copy the entire content from `wordpress-html-version.html`
   - Replace the logo URL with your Media Library URL
   - Publish

### Method 3: Using Hostinger File Manager

1. **Upload Files:**
   - Login to Hostinger → File Manager
   - Navigate to: `public_html/wp-content/themes/YOUR-THEME/`
   - Upload `page-deanna-chat.php`
   - Create `assets` folder and upload `deanna-logo.png`

2. **Create the WordPress Page** (same as Method 1, step 3)

## Customization

### Update Web Chat Link:
In `page-deanna-chat.php`, find:
```php
<a href="#" class="deanna-platform-card active">
```
Replace `#` with your actual web chat URL.

### Update Logo Path:
If using Media Library instead of theme assets, replace:
```php
<?php echo get_template_directory_uri(); ?>/assets/deanna-logo.png
```
With:
```php
<?php echo wp_get_attachment_url(YOUR_IMAGE_ID); ?>
```

## Files Included

- `page-deanna-chat.php` - WordPress page template
- `assets/deanna-logo.png` - Deanna logo
- `wordpress-html-version.html` - Alternative HTML version for Custom HTML block
- `README-WORDPRESS.md` - This file

## Support

For issues with:
- **Hostinger:** Contact Hostinger support
- **WordPress:** Check theme compatibility
- **Template:** Ensure you're using a child theme or custom theme that allows template files

## Notes

- The template works with full-width page layouts
- May need to disable theme header/footer for best results
- All CSS is embedded for easy portability
- Mobile responsive and works on all devices
