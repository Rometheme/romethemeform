# RTMForm Standalone

The standalone admin screen uses the React dashboard in `standalone/src` and the
REST API provided by `modules/standalone`. It does not depend on RTMKit being
installed.

## Forms

The **All Forms** tab includes:

- Search, status and date filters with paginated results.
- Create/edit form settings for the success message, entry title, login
  requirement, user confirmation email and admin notification.
- Publish, draft, trash, restore and permanent-delete actions.
- Shortcode copying, form placement links, submission counts and CSV export.
- An Elementor editor link for editing the actual form fields.

The **Submissions** tab includes:

- Search and filters for status, referral page, form and date.
- Bulk spam, restore, trash and delete actions.
- A detail drawer with submitted values, files, referral information and
  location maps when the submission contains location fields.
- CSV export for all submissions or the selected form.

## Build

The plugin enqueues `standalone/build/index.js` on its RTMForm admin page. Build
that bundle from the plugin's `standalone/` directory:

```bash
npm ci
npm run build
```

In development, run `npm run dev`. The build uses WordPress's bundled React and
API Fetch globals; the PHP bootstrap provides the REST URL and nonce.

## API

The dashboard calls the `rform/v1` routes registered in
`modules/standalone/rest-controller.php`, including form save/bulk operations,
submission list/detail/bulk operations, read status and CSV exports. Requests
use the current WordPress REST nonce and require the `manage_options`
capability.
