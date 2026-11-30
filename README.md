# Anonymous Author Labels for DokuWiki

Shows the author identifier already stored in a DokuWiki revision to readers who are signed out. This avoids profile lookups against the authentication backend when DokuWiki renders author labels, including in page footers and revision listings. Signed-in readers continue to use the wiki's regular name-display settings. The plugin uses the `COMMON_USER_LINK` event and leaves login and access control to DokuWiki.

## Install

In **Admin → Extension Manager → Manual Install**, paste this versioned archive URL.

```text
https://github.com/rboman/dokuwiki-plugin-anonymousauthors/archive/refs/tags/v1.0.0.zip
```

The extension takes effect when enabled. Sign out and open a page with a recorded author to check its label.

## Disable or remove

Disable or uninstall **Anonymous Author Labels** from Extension Manager. If the administration page is unavailable, move `lib/plugins/anonymousauthors` outside the wiki's plugin directory, then reload a page.

## License

GPL-2.0-only. See [LICENSE](LICENSE).
