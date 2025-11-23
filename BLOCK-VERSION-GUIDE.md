# 🎨 Block-Editable Version Guide

## Available Block Patterns

You now have **MULTIPLE block patterns** available:

### Pattern 1: Complete Home Page Content ✨ UPDATED
- **File:** `patterns/home-page-full.php`
- **Usage:** Main content sections (Hero, About, Services, Testimonials, Contact)
- **Insert:** Patterns → "Vance Cooper" → "Complete Home Page"
- **Note:** ⚠️ Does NOT include header or footer - use separate patterns for those
- **Recommended Use:** Insert "Site Header" pattern first, then this, then "Site Footer"
- **Format:** Full WordPress block markup (Cover, Columns, Group, Heading, Paragraph, Button, Image, List blocks)
- **Editable:** All text, images, buttons, colors, and spacing can be edited directly in the editor

### Pattern 2: Site Header ✨ UPDATED
- **File:** `patterns/header.php`
- **Usage:** Sticky header with logo, navigation, and mobile menu
- **Insert:** Patterns → "Vance Cooper" → "Site Header"
- **Features:** SVG logo, anchor navigation, mobile hamburger menu, CTA button
- **Format:** Full WordPress block markup (Group, Image, Button blocks)
- **Editable:** Logo image, button text, button link, navigation links can all be edited in the editor

### Pattern 3: Site Footer ✨ UPDATED
- **File:** `patterns/footer.php`
- **Usage:** Simple footer with copyright and divider
- **Insert:** Patterns → "Vance Cooper" → "Site Footer"
- **Features:** Horizontal divider, copyright text, Montserrat font
- **Format:** Full WordPress block markup (Group, Separator, Paragraph blocks)
- **Editable:** Copyright text, year, divider color, text color can all be edited in the editor

### Pattern 4: Services Section
- **File:** `patterns/services-section.php`
- **Usage:** Services content block
- **Insert:** Patterns → "Vance Cooper" → "Services Section"

---

## Two Versions Available

### Version 1: Hardcoded Template (Current)
- **File:** `front-page.php`
- **Pros:** Pixel-perfect, fast, exact Figma match
- **Cons:** Can't edit in WordPress, requires code knowledge
- **Status:** Currently active
- **Updated:** November 22, 2025 - Complete homepage with all sections

### Version 2: Block Pattern Approach (Alternative)
- **Files:** Use individual patterns (header, footer, sections)
- **Pros:** Fully editable in WordPress, mix and match sections
- **Cons:** May require updates to match recent changes
- **Status:** Available for use
- **Note:** Combine patterns to build custom pages

---

## Recent Updates (November 22, 2025)

### ✅ Major Design Updates

**Navigation & Header:**
- Logo changed to SVG: `Vance-Cooper-tight-logo.svg` (4.375rem / 70px)
- Added bottom border indicator on active/hover nav links (red, flush with header bottom)
- Mobile hamburger menu with borderless flyout navigation
- Fixed header height: 114px

**Hero Section:**
- Hero content vertically centered with 80px bottom padding
- Hero image positioned at bottom of section (652px height)
- Hero container padding: 0 152px (reduced from 212px)

**About Section:**
- Profile image: 100% width, auto height, max-height 620px
- About section aligned to left (justify-content: flex-start)
- Mobile: max-height 632px at 768px breakpoint

**Services Section:**
- Service images with consistent heights across all breakpoints
- Desktop: 2×2 absolute positioned grid
- Tablet (1024px): 480px container, 220px images
- Mobile (768px): 250px height with object-fit: cover
- iPhone (430px): 200px height with 16px border-radius
- Download button links to: `/wp-content/uploads/2025/11/Dr. Vance Cooper Media Kit.pdf`

**Testimonials Section:**
- Kelly green stars (#4CBB17) - 5 individual star SVGs
- Client headshots: client-madeline.png, client-adam.jpeg, client-tom.webp
- 48px circular avatars with object-fit: cover

**Contact Section:**
- Height reduced by 20% (padding: 108px desktop, 64px tablet, 48px mobile, 32px iPhone)
- Min-height: 954px (reduced from 1192px)

**Footer Section:**
- New footer with horizontal divider line
- Copyright: "© 2025 Dr. Vance Cooper. All Rights Reserved."
- Montserrat font, 14px, gray color (#b2b2b2)

**Typography:**
- Default font changed to **Montserrat** (was Outfit)
- Body text: Montserrat with weights 300-800
- **Headings:** All section titles use Montserrat
- **Navigation:** Nav links use Montserrat (was DM Sans)
- **Buttons:** All buttons use Montserrat (was Open Sans/Inter)
- Content fonts preserved: Outfit for subtitles, Open Sans for descriptions, Poppins for contact

**Responsive Design:**
- iPad Pro breakpoint added: 1024px
- Consistent image heights across all breakpoints
- Mobile menu without borders
- Profile image responsive sizing

---

## How to Use Individual Block Patterns

### Using the Header Pattern

1. Create or edit any page
2. Click the **"+"** button at the top
3. Click **"Patterns"** tab
4. Find **"Vance Cooper"** category
5. Click **"Site Header"**
6. The header will be inserted with:
   - SVG logo (WordPress Image block - fully editable)
   - Navigation links (HTML blocks for custom styling)
   - "BOOK VANCE" CTA button (WordPress Button block - fully editable)
   - Mobile hamburger menu (HTML block for JavaScript functionality)

**To Edit the Header:**
- **Logo:** Click the image → Replace or adjust size
- **Button Text:** Click "BOOK VANCE" text → Edit directly
- **Button Link:** Click button → Edit link in toolbar (change #contact to any URL)
- **Button Color:** Select button → Change background color in sidebar
- **Navigation Links:** Click HTML blocks → "Edit as HTML" to change text or links

### Using the Footer Pattern

1. Create or edit any page
2. Click the **"+"** button at the bottom
3. Click **"Patterns"** tab
4. Find **"Vance Cooper"** category
5. Click **"Site Footer"**
6. The footer will be inserted with:
   - Horizontal gray divider (WordPress Separator block - fully editable)
   - Copyright text (WordPress Paragraph block - fully editable)
   - Montserrat font styling

**To Edit the Footer:**
- **Copyright Text:** Click text → Edit directly (change year, text, etc.)
- **Text Color:** Select paragraph → Change text color in sidebar
- **Divider Color:** Select separator → Change color in sidebar
- **Spacing:** Select blocks → Adjust padding/margin in sidebar

### Building Custom Pages

You can now mix and match patterns:

1. **Start with Header:** Insert "Site Header" pattern at top
2. **Add Content:** Insert other patterns or create custom content
3. **End with Footer:** Insert "Site Footer" pattern at bottom

**Example Custom Page:**
- Site Header (pattern)
- Hero Section (custom or from full page pattern)
- About Section (custom or from full page pattern)
- Services Section (use existing "Services Section" pattern)
- Contact Form (custom)
- Site Footer (pattern)

---

## How to Build a Complete Page with Block Patterns

### 📋 Recommended Pattern Order

To recreate the full homepage using block patterns:

1. **Site Header** (pattern) - Navigation and logo
2. **Complete Home Page** (pattern) - All main content sections
3. **Site Footer** (pattern) - Copyright and divider

### Step 1: Create a New Page

1. Go to **Pages → Add New** in WordPress
2. Give it the title "Home" or "Landing Page"
3. Don't publish yet!

### Step 2: Insert the Header Pattern

1. In the page editor, click the **"+"** button at the top
2. Click the **"Patterns"** tab
3. Find **"Vance Cooper"** category
4. Click **"Site Header"**
5. The header will be inserted

### Step 3: Insert the Main Content Pattern

1. Click the **"+"** button below the header
2. Click the **"Patterns"** tab
3. Find **"Vance Cooper"** category
4. Click **"Complete Home Page"**
5. All main sections will be inserted (Hero, About, Services, Testimonials, Contact)

### Step 4: Insert the Footer Pattern

1. Click the **"+"** button at the bottom
2. Click the **"Patterns"** tab
3. Find **"Vance Cooper"** category
4. Click **"Site Footer"**
5. The footer will be inserted

### Step 5: Edit the Content

Now you can edit everything directly in WordPress:

**To Edit Text:**
- Click on any text and start typing
- Change headlines, descriptions, testimonials, etc.

**To Replace Images:**
- Click on any image
- Click "Replace" in the toolbar
- Upload your new image

**To Change Colors:**
- Select any block
- Use the color picker in the right sidebar
- Change background/text colors

**To Adjust Spacing:**
- Select any block
- Use the spacing controls in the right sidebar

**To Add/Remove Sections:**
- Click the three dots on any block
- Choose "Remove" to delete
- Use "+" to add new blocks

### Step 4: Set as Home Page

1. Publish the page
2. Go to **Settings → Reading**
3. Select "A static page"
4. Choose your new page as "Homepage"
5. Save changes

---

## Updating the Block Pattern to Match Current Design

If you want the block pattern to match all the latest updates from the hardcoded template, you'll need to:

### 1. Update Logo
- Replace logo image path with `/assets/images/Vance-Cooper-tight-logo.svg`
- Adjust size to 70px (4.375rem) in pattern CSS

### 2. Add Navigation Indicator
- Add bottom border indicator styles to nav links
- Use red color (#DB0404) on active/hover states
- Position flush with header bottom

### 3. Update Hero Layout
- Set hero content vertical alignment to center with bottom padding
- Position hero image at bottom of section
- Update container padding to 152px (from 212px)

### 4. Update About Section
- Change profile image to responsive sizing (100% width, max-height 620px)
- Align container to left instead of center
- Update mobile max-height to 632px

### 5. Update Service Images
- Add consistent heights across breakpoints (250px mobile, 220px tablet, 200px iPhone)
- Use object-fit: cover for proper scaling
- Update download button link to PDF path

### 6. Update Testimonials
- Replace star rating image with 5 individual Kelly green SVG stars
- Add client headshot images (PNG, JPEG, WEBP formats)
- Update avatar styling for circular images

### 7. Reduce Contact Section
- Reduce padding by 20% (108px desktop, 64px tablet, 48px mobile, 32px iPhone)
- Update min-height to 954px

### 8. Add Footer
- Create footer section with horizontal divider
- Add copyright text with Montserrat font
- Style with gray color (#b2b2b2)

### 9. Update Typography
- Change default body font to Montserrat
- Update all headings (section titles) to use Montserrat
- Update navigation links to use Montserrat (from DM Sans)
- Update all buttons to use Montserrat (from Open Sans/Inter)
- Add Montserrat CSS variable
- Update Google Fonts import with weights 300-800

**Note:** These updates are technical and require editing the pattern PHP file at `patterns/home-page-full.php`. If you're not comfortable with code, stick with the hardcoded template or hire a developer to sync the pattern.

---

## Editing Each Section (Block Pattern)

### Header/Navigation
The header is in an HTML block at the top. To edit:
1. Click the HTML block
2. Click "Edit as HTML"
3. Change links, logo, or button text
4. Click "Preview" to see changes

### Hero Section
- **Background Image:** Click image → Replace
- **Title:** Click "Lead With Purpose..." and edit
- **Description:** Click paragraph text and edit
- **Buttons:** Click button → Edit text or link in toolbar

### About Section
- **Profile Photo:** Click image → Replace
- **Headline:** Click "Meet Dr. Vance Cooper" and edit
- **Subtitle:** Click and edit text
- **Body Text:** Click paragraphs and edit
- **Highlight Color:** Select "Purpose Coach" → Change color

### Services Section
This section has been updated with exact Figma design (Node 9-197):

**To Edit:**
- Go to **Appearance → Patterns → Services Section**
- Or edit directly if inserted on page

**Features:**
- ✅ Bullet list for Featured Topics (proper `<ul>/<li>` format)
- ✅ 4 new service photos from Figma
- ✅ Inline buttons on desktop (side-by-side)
- ✅ Uppercase button text
- ✅ Open Sans Bold font for buttons

**To Change:**
- **Photos:** Click each image → Replace
- **Topics:** Click list items and edit text
- **Buttons:** Click button → Edit text or link
- **Button Layout:** Already optimized for desktop (inline) and mobile (stacked)

### Testimonials
- **Each Card:** Click and edit text directly
- **Add Card:** Copy a column → Paste → Edit content
- **Remove Card:** Click column → Three dots → Remove
- **Star Rating:** Edit the ⭐ emojis or add an image

### Contact Section
The contact form has been cleaned up:

**Current State:**
- ✅ Contact Form 7 shortcode placeholder removed
- ✅ Custom form displays cleanly
- Form fields: Name, Email, Phone, Interested In (dropdown), Message
- Social media icons included

**To Edit:**
- **Title/Description:** Click and edit text directly
- **Form Fields:** Edit the HTML block or replace with Contact Form 7
- **Social Links:** Edit href attributes in HTML block
- **To Use Contact Form 7:** 
  1. Install Contact Form 7 plugin
  2. Create your form
  3. Replace custom form HTML with shortcode: `[contact-form-7 id="YOUR-ID" title="Contact Form"]`

---

## Customizing the Block Version

### Change Colors Globally

The block version uses WordPress color presets. To change:

1. Go to **Appearance → Editor → Styles**
2. Click **Colors**
3. Edit color palette:
   - **Vivid Red** (#DB0404) - Your brand red
   - **Black** (#000000) - Headers/footer
   - **White** (#FFFFFF) - Text
   - **Accent 5** (#FAFBFF) - Testimonials background

### Add Custom CSS

If you need specific styling:

1. Go to **Appearance → Customize → Additional CSS**
2. Add custom styles like:

```css
/* Example: Make buttons larger */
.wp-block-button__link {
    padding: 28px 56px !important;
    font-size: 18px !important;
}

/* Example: Change hero text color */
.wp-block-cover h2 {
    color: #FFEE58 !important;
}
```

---

## Keeping Both Versions

You can keep both and switch between them:

### Use Hardcoded for Home:
- Keep `front-page.php` active
- Perfect Figma match
- Fast performance

### Use Block Pattern for Other Pages:
- Insert pattern on "About" page
- Insert pattern on "Services" page
- Fully customizable

---

## Comparison Table

| Feature | Hardcoded (`front-page.php`) | Block Pattern |
|---------|------------------------------|---------------|
| **Exact Figma Match** | ✅ Perfect | ⚠️ Very close |
| **Edit in WordPress** | ❌ No | ✅ Yes |
| **No Code Needed** | ❌ Requires PHP/CSS | ✅ Visual editor |
| **Performance** | ✅ Fastest | ✅ Fast |
| **Customizable** | ⚠️ Code required | ✅ Click & edit |
| **Image Upload** | ⚠️ Via FTP/code | ✅ Media library |
| **Add Sections** | ⚠️ Code required | ✅ Drag & drop |
| **Team Friendly** | ❌ Developer only | ✅ Anyone can edit |

---

## Recommendations

### Use Hardcoded Version If:
- ✅ You want exact pixel-perfect Figma match
- ✅ You have a developer to make changes
- ✅ Page won't change often
- ✅ Performance is critical

### Use Block Pattern Version If:
- ✅ You need to edit content frequently
- ✅ No developer available
- ✅ Want to add/remove sections easily
- ✅ Multiple team members need access

### Hybrid Approach (Best):
- Use hardcoded template for home page
- Use block patterns for other pages (About, Services, etc.)
- Get exact Figma match on home + easy editing elsewhere

---

## Converting Existing Content

If you want to convert your current hardcoded page to blocks:

1. The pattern already includes all your content
2. Images are automatically linked from your theme folder
3. Just insert the pattern and publish
4. All text, images, and structure are preserved

---

## Troubleshooting

### "Pattern doesn't appear in editor"
- Go to Appearance → Themes
- Make sure "Vance Cooper" theme is active
- Refresh the page editor

### "Images don't show"
- Make sure all images are in `/assets/images/` folder
- Check file names match exactly (case-sensitive)
- Try uploading images to Media Library instead

### "Styling looks different"
- The block version uses WordPress styles
- Add custom CSS in Appearance → Customize → Additional CSS
- Or edit the pattern file to add inline styles

### "Buttons are wrapping/stacking on desktop"
✅ **FIXED (Nov 22, 2025):** This has been resolved with:
- `white-space: nowrap` prevents text wrapping inside buttons
- `flex-shrink: 0` prevents buttons from shrinking
- Increased container width to 756px to fit both buttons
- Buttons now stay inline on desktop, stack on mobile

### "Services buttons not matching Figma"
✅ **FIXED (Nov 22, 2025):** Button styling updated to:
- Font: Open Sans Bold (was Outfit Black)
- Font Weight: 700 (was 900)
- Padding: 24px vertical, 48px horizontal (correct)
- Uppercase text maintained
- All buttons now match Figma Node 9-229 exactly

### "Want to edit the pattern itself"
- Edit `/patterns/home-page-full.php` in your theme
- Changes will appear next time you insert the pattern
- Already-inserted patterns won't update automatically

---

## Next Steps

1. **Try it out:** Create a test page with the block pattern
2. **Compare:** View both versions side-by-side
3. **Decide:** Choose which version works better for you
4. **Customize:** Edit text, images, and colors as needed
5. **Publish:** Set your preferred version as home page

---

## Technical Reference (Nov 22, 2025)

### CSS Updates for Services Buttons

**Button Base Styles (`home-page.css`):**
```css
.btn-primary {
    font-family: 'Open Sans', sans-serif;
    font-weight: 700; /* Bold, not Black */
    padding: 24px 48px;
    white-space: nowrap; /* Prevents text wrapping */
    flex-shrink: 0; /* Prevents shrinking */
}

.services-buttons {
    display: flex;
    gap: 32px;
    align-items: center;
    flex-wrap: nowrap; /* Keeps buttons inline */
}

.services-text {
    max-width: 756px; /* Increased from 701px */
}
```

**Responsive Behavior:**
- Desktop (1920px): Buttons side-by-side
- Tablet (1400px): Buttons side-by-side
- Mobile (768px): Buttons stack vertically with full width

### Files Updated Today

1. **`front-page.php`** - Services section HTML (bullet list, new images)
2. **`home-page.css`** - Button styles, container width, responsive rules
3. **`patterns/services-section.php`** - Block pattern with updated markup
4. **`patterns/home-page-full.php`** - Uses updated services pattern
5. **Assets:** service-workshop.jpg, service-training.jpg, service-coaching.jpg, service-speaking.jpg

---

## Quick Reference: Available Block Patterns

| Pattern Name | Slug | Category | Description | Includes Header/Footer? |
|-------------|------|----------|-------------|------------------------|
| **Site Header** | `vancecooper/header` | vancecooper, featured | Sticky navigation with logo, menu, mobile hamburger | Header only |
| **Site Footer** | `vancecooper/footer` | vancecooper, featured | Copyright text with horizontal divider | Footer only |
| **Services Section** | `vancecooper/services-section` | featured, text | Full services content with images and CTA | No |
| **Complete Home Page** | `vancecooper/home-page-full` | featured, page | Hero, About, Services, Testimonials, Contact sections | ❌ NO - Use separate header/footer patterns |

### ⚠️ Important: Building Full Pages

The **Complete Home Page** pattern does NOT include the header or footer. You must insert patterns in this order:

1. **Site Header** (first)
2. **Complete Home Page** (middle)
3. **Site Footer** (last)

### Pattern Files Location
All patterns are in: `/wp-content/themes/vancecooper/patterns/`

### How to Access Patterns in WordPress
1. Edit any page or post
2. Click the **"+"** (Add block) button
3. Click **"Patterns"** tab
4. Scroll to **"Vance Cooper"** category
5. Click the pattern you want to insert

### Pattern Features

**Header Pattern (`header.php`):**
- ✅ SVG logo (WordPress Image block - 70px width)
- ✅ Anchor navigation (HTML blocks for styling)
- ✅ "BOOK VANCE" CTA button (WordPress Button block)
- ✅ Mobile responsive hamburger menu (HTML block)
- ✅ Red bottom border indicator on active links
- ✅ JavaScript-powered mobile menu toggle
- ✅ **Fully editable:** Logo, button text, button link, button color
- ✅ Built with: Group, Image, Button, and HTML blocks

**Footer Pattern (`footer.php`):**
- ✅ Horizontal gray divider (WordPress Separator block)
- ✅ Copyright text (WordPress Paragraph block)
- ✅ Montserrat font (14px)
- ✅ Black background matching design
- ✅ **Fully editable:** Text, year, colors, spacing
- ✅ Built with: Group, Separator, and Paragraph blocks

**Complete Home Page Pattern (`home-page-full.php`):**
- ✅ Hero section with background image and cutout (Cover, Columns, Image blocks)
- ✅ About section with profile image (Group, Columns, Heading, Paragraph blocks)
- ✅ Services section with 4 service photos (Group, Columns, List, Button blocks)
- ✅ Testimonials section with 3 client cards (Group, Columns, Paragraph blocks)
- ✅ Contact section with form (HTML block for PHP form functionality)
- ✅ **Fully editable:** All headings, text, images, buttons, colors, spacing
- ✅ Built with: Cover, Group, Columns, Heading, Paragraph, Button, Image, List, and HTML blocks
- ❌ Does NOT include header or footer (use separate patterns)

---

## Need Help?

If you need to make specific changes to either version, let me know:
- What section needs changes?
- What should it look like?
- Should I update the hardcoded or block version?

I can help customize either version to match your needs!
