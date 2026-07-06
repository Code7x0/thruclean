# Thru Clean CT — WordPress setup notes

**Theme install:** Upload `thruclean-ct.zip` only (theme folder). Do not zip `setup/` into the same archive — WordPress will reject it with “missing style.css”.

---

# Fix Apache 404 on nav links (localhost / production)

If clicking **Contact**, **House Washing**, etc. shows a plain Apache page:

> Not Found — The requested URL was not found on this server.

WordPress is never reached. Fix Apache rewrites + permalinks (5–10 minutes).

---

## Step 1 — Save permalinks in WordPress

1. Log in to **wp-admin**
2. Go to **Settings → Permalinks**
3. Select **Post name**
4. Click **Save Changes** (even if already selected)

---

## Step 2 — Copy `.htaccess` to WordPress root

Copy `setup/.htaccess` from this folder to the directory that contains `wp-config.php`.

Example:

```bash
cp wordpress-theme/setup/.htaccess /path/to/wordpress/.htaccess
```

**Subfolder install** (e.g. `http://localhost:8080/thruclean/`):

Edit `.htaccess` before copying:

```apache
RewriteBase /thruclean/
RewriteRule . /thruclean/index.php [L]
```

Also set **Settings → General** so both URLs include `/thruclean`.

---

## Step 3 — Enable Apache rewrites (Arch Linux)

Edit your vhost or `/etc/httpd/conf/httpd.conf`:

```apache
LoadModule rewrite_module modules/mod_rewrite.so

<Directory "/path/to/wordpress">
    AllowOverride All
    Require all granted
</Directory>
```

Restart Apache:

```bash
sudo systemctl restart httpd
```

For **port 8080**, find the vhost that listens on 8080 and set `AllowOverride All` on that `DocumentRoot`.

---

## Step 4 — Reactivate theme (creates pages + menus)

1. **Appearance → Themes**
2. Switch to another theme, then back to **Thru Clean CT**

Or confirm under **Pages** that Contact, House Washing, etc. exist.

---

## Step 5 — Test

| URL | Expected |
|-----|----------|
| `http://localhost:8080/` | Homepage |
| `http://localhost:8080/contact/` | Contact page (theme layout) |
| `http://localhost:8080/?pagename=contact` | Same page (works even without rewrites) |

If `?pagename=contact` works but `/contact/` does not → Step 2 or 3 is still wrong.

---

## Temporary workaround (no Apache config)

**Settings → Permalinks → Plain** → Save.

Links become `?page_id=123` and work without mod_rewrite. Switch back to **Post name** after fixing Apache.

---

## Contact form & map

**Appearance → Customize → Contact & Map** — add form shortcode and map URLs.
