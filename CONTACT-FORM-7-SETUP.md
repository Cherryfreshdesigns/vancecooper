# Contact Form 7 Setup for Vance Cooper Theme

## Form Fields Configuration

Copy and paste this into your Contact Form 7 form editor:

```
<label> Name *
    [text* your-name autocomplete:name class:contact-field] </label>

<label> Email *
    [email* your-email autocomplete:email class:contact-field] </label>

<label> Phone
    [tel your-phone class:contact-field] </label>

<label> I am interested in
    [select your-interest class:contact-field include_blank "Workshop" "Keynote Speech" "Leadership Training" "1-on-1 Coaching" "Consultation"] </label>

<label> Message *
    [textarea* your-message class:contact-field contact-textarea] </label>

[submit class:contact-submit "SEND MESSAGE"]
```

## Form CSS Styling

Add this CSS to your `style.css` file to match the original PHP form design:

```css
/* Contact Form 7 Styling - Matches Original Design */
#contact .wpcf7 {
    color: white;
}

#contact .wpcf7 form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

#contact .wpcf7 label {
    display: block;
    margin-bottom: 8px;
    color: white;
    font-weight: 400;
    font-size: 16px;
}

#contact .wpcf7 input[type="text"],
#contact .wpcf7 input[type="email"],
#contact .wpcf7 input[type="tel"],
#contact .wpcf7 select,
#contact .wpcf7 textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-size: 16px;
    font-family: inherit;
    background: white;
    color: #3f3d56;
}

#contact .wpcf7 select {
    cursor: pointer;
}

#contact .wpcf7 textarea {
    min-height: 120px;
    resize: vertical;
}

#contact .wpcf7 input[type="submit"] {
    background: #DB0404;
    color: white;
    padding: 16px 48px;
    border: none;
    border-radius: 30px;
    font-weight: 900;
    font-size: 16px;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.3s ease;
    font-family: 'Montserrat', sans-serif;
    align-self: flex-start;
}

#contact .wpcf7 input[type="submit"]:hover {
    background: #B00303;
}

/* Remove default CF7 margins */
#contact .wpcf7 p {
    margin: 0;
}

/* Validation error messages */
#contact .wpcf7-not-valid-tip {
    color: #ff6b6b;
    font-size: 14px;
    margin-top: 5px;
}

/* Success/Error messages */
#contact .wpcf7-response-output {
    border: none;
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
}

#contact .wpcf7-mail-sent-ok {
    background: #4CBB17;
    color: white;
}

#contact .wpcf7-validation-errors,
#contact .wpcf7-mail-sent-ng {
    background: #ff6b6b;
    color: white;
}

/* Loading spinner */
#contact .wpcf7 .ajax-loader {
    margin-left: 15px;
}
```

## Setup Instructions

1. **Install Contact Form 7** (if not already installed)
   - Go to Plugins → Add New
   - Search for "Contact Form 7"
   - Install and activate

2. **Create Your Form**
   - Go to Contact → Add New
   - Title: "Contact Form" (or any name)
   - Paste the form fields code above into the form editor
   - Click Save

3. **Configure Mail Settings**
   - Click the "Mail" tab
   - Set your email address to receive submissions
   - Default template should work, but you can customize:
     ```
     Subject: [your-subject] - New Contact Form Submission
     
     From: [your-name] <[your-email]>
     Message Body:
     Name: [your-name]
     Email: [your-email]
     Phone: [your-phone]
     Interested in: [your-interest]
     
     Message:
     [your-message]
     ```

4. **Get Your Shortcode**
   - After saving, copy the shortcode (e.g., `[contact-form-7 id="123"]`)
   
5. **Update the Pattern**
   - Replace `YOUR_FORM_ID` in `patterns/home-page-full.php` with your actual form ID

## Field Mapping

Original PHP Form → Contact Form 7:
- `name` → `your-name` (required text)
- `email` → `your-email` (required email)
- `phone` → `your-phone` (optional tel)
- `interest` (dropdown) → `your-interest` (select with options)
- `message` → `your-message` (required textarea)
- Submit button → "SEND MESSAGE"

## Additional Options

### Add reCAPTCHA (Recommended)
1. Install "Contact Form 7" reCAPTCHA integration
2. Add `[recaptcha]` before the submit button

### Customize Success Message
- Go to the "Messages" tab
- Edit "Your message was sent successfully"

### Add Auto-Reply
- Click the "Mail (2)" tab
- Enable to send automatic confirmation emails to form submitters
