# Contact Form 7 — match the site design

The default CF7 form (Name, Email, Subject, Message) does **not** match this theme. Use the markup below.

## Step 1 — Edit your form

**Contact → Contact Forms → Edit**

Replace everything in the **Form** tab with:

```
<div class="thruclean-form-grid">
<p><label class="screen-reader-text">First Name</label>[text* first-name autocomplete:given-name placeholder "First Name"]</p>
<p><label class="screen-reader-text">Last Name</label>[text* last-name autocomplete:family-name placeholder "Last Name"]</p>
<p><label class="screen-reader-text">Email</label>[email* your-email autocomplete:email placeholder "Email"]</p>
<p><label class="screen-reader-text">Phone Number</label>[tel* your-phone autocomplete:tel placeholder "Phone Number"]</p>
</div>
<p class="thruclean-form-submit">[submit "GET A FREE QUOTE"]</p>
```

Click **Save**.

## Step 2 — Update the Mail tab (optional)

Map the new field names in **Mail**:

- `[first-name]` `[last-name]` `[your-email]` `[your-phone]`

## Step 3 — Confirm shortcode in Customizer

**Appearance → Customize → Contact & Map → Contact Form Shortcode**

Example: `[contact-form-7 id="abc123" title="Contact form 1"]`

## Result

- White rounded inputs in a 2-column grid (matches the original site)
- Navy **GET A FREE QUOTE** button, centered
- No visible labels (placeholders only)

Theme CSS: `assets/css/contact-forms.css` (loads automatically on the Contact page).
