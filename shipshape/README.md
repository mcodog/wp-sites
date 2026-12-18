# Shipshape

A WordPress site for a fictional software studio. It serves three audiences, each with its own path and form:

- **Hire us** (`/services/`): what the studio builds, how a project runs, and a project inquiry form.
- **Refer a client** (`/referrals/`): how referrals work, who to send, and a referral form.
- **Join the team** (`/careers/`): open roles, how hiring works, and an application form with CV upload.

A portfolio piece by Mark Codog. The studio, its projects, its roles and its referral terms are made up, and the footer says so.

## What's in here

- `theme/`: the **Shipshape** block theme. Tokens live in `theme.json`, layouts in `templates/` and `parts/`, sections in `patterns/`. Every figure on the site is one canvas dot renderer (`assets/js/site.js`): the hero's path switch re-forms the figure, and the cursor scatters its dots.
- `plugin/`: **Shipshape Core**.
  - An **Open roles** content type (team, type and location fields).
  - The three forms as `[shipshape_form type="project|referral|application"]`. They have a nonce, a honeypot and server-side validation, and they keep what was typed when a send fails.
  - Submissions land under **Submissions** in the admin, filterable by form, and each one emails the site admin.
  - CVs go to a private uploads folder with random file names. Admins download them through a nonce-checked link.
- `plugin/setup.php`: builds the pages from patterns, adds three sample roles and sets the front page. `blueprint.json` runs it.

## Run it locally

Needs Node only (no PHP, no database):

```sh
./start.sh
```

That boots WordPress Playground at http://127.0.0.1:9401 with the theme and plugin mounted live from this folder, and logs you in as admin. Edits to the theme or plugin show on refresh. The database lives in memory, so every start is a fresh install.

## Put it on a real host

1. Copy `theme/` to `wp-content/themes/shipshape` and `plugin/` to `wp-content/plugins/shipshape-core`.
2. Activate both.
3. Run the setup once: `wp eval 'require WP_PLUGIN_DIR . "/shipshape-core/setup.php"; shipshape_setup();'`
4. On Nginx, deny `/wp-content/uploads/shipshape-private/`. On Apache, the `.htaccess` the plugin writes already does.
