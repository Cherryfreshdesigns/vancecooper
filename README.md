# Vance Cooper WordPress Theme

Custom child theme for Dr. Vance Cooper based on Twenty Twenty-Five, featuring a custom Services section designed in Figma.

## Installation

1. **Activate the Theme:**
   - Go to WordPress Admin → Appearance → Themes
   - Find "Vance Cooper" theme
   - Click "Activate"

## Using the Services Section

There are three ways to use the Services section on your site:

### Method 1: Create a Services Page (Recommended)
1. Go to WordPress Admin → Pages → Add New
2. Give the page a title (e.g., "Services")
3. In the Template dropdown (right sidebar), select "Services Template"
4. Publish the page

### Method 2: Use as a Shortcode
Add the following shortcode to any page or post:
```
[services_section]
```

### Method 3: Include in Template Files
If you're comfortable with PHP, you can include the template part directly:
```php
<?php get_template_part( 'parts/services-section' ); ?>
```

## Customization

### Colors
The theme uses the following color scheme (defined in style.css):
- **Bred Red:** #DB0404 (primary color)
- **Gun Powder:** #3F3D56 (text color)
- **White:** #FFFFFF

To change colors, edit the CSS variables in `style.css`:
```css
:root {
    --color-bred: #DB0404;
    --color-gunpowder: #3F3D56;
    --color-white: #FFFFFF;
}
```

### Fonts
The theme uses:
- **Outfit** - For headings and buttons (weights: 400, 600, 800, 900)
- **Open Sans** - For body text (weights: 400, 600)

These are loaded from Google Fonts automatically.

### Button Links
To configure where the buttons link to:

1. Edit `/wp-content/themes/vancecooper/parts/services-section.php`
2. Find the button links:
   ```php
   <a href="#download" class="services-primary-button">
   <a href="#consultation" class="services-secondary-button">
   ```
3. Replace `#download` and `#consultation` with your desired URLs

### Images
The Services section uses 4 images in a grid layout. To replace them:

1. Upload your new images to `/wp-content/themes/vancecooper/assets/images/`
2. Name them: `image1.jpg`, `image2.jpg`, `image3.jpg`, `image4.jpg`
3. Or edit the file paths in `parts/services-section.php`

Images should be approximately 285x282 pixels for best results.

### Content
To edit the Services section content:

1. Edit `/wp-content/themes/vancecooper/parts/services-section.php`
2. Update the text, topics, and featured topics as needed
3. Save and refresh your page

## Responsive Design

The Services section is fully responsive and adapts to:
- **Desktop:** Full side-by-side layout (1400px+)
- **Tablet:** Stacked layout (768px - 1400px)
- **Mobile:** Single column with grid images (< 768px)
- **Small Mobile:** Single column images (< 480px)

## File Structure

```
vancecooper/
├── assets/
│   └── images/
│       ├── image1.jpg
│       ├── image2.jpg
│       ├── image3.jpg
│       └── image4.jpg
├── parts/
│   └── services-section.php
├── templates/
│   └── page-services.html
├── functions.php
├── style.css
└── README.md
```

## Support

For customization help or issues, please contact your web developer.

## Design Credits

Design based on Figma mockup from Dr. Vance Cooper branding materials.
Implements the "Services" section (Node ID: 9-197).

## Version

Current Version: 1.0.0
