# Anonymous Author Labels for DokuWiki

Hides editor identifiers in author labels and feed metadata for signed-out visitors. In the stock DokuWiki template, the page footer shows only the modification date. DokuWiki can render these views without looking up the hidden author in the authentication backend.

Signed-in readers use the wiki's usual rendering and access controls. The plugin covers author labels rendered through `COMMON_USER_LINK` and the built-in feed metadata. Page text, signatures and edit summaries can still contain names or identifiers. Custom templates or plugins may render their own attribution.

## Install or update

In **Admin → Extension Manager → Manual Install**, paste this versioned archive URL.

```text
https://github.com/rboman/dokuwiki-plugin-anonymousauthors/archive/refs/tags/v1.1.0.zip
```

Sign out and open a page with a recorded editor. Check the page footer and the revision list, then sign in to check the usual author display.

## Disable or remove

Disable or uninstall **Anonymous Author Labels** from Extension Manager. If the administration page is unavailable, move `lib/plugins/anonymousauthors` outside the wiki's plugin directory, then reload a page.

## License

GPL-2.0-only. See [LICENSE](LICENSE).
