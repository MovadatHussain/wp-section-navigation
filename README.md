# section-navigation

Create an in-page contents list for article headings.

## Install and try

Copy this repository into `wp-content/plugins/wp-section-navigation` on a WordPress test site (PHP 7.4+). Activate it in Plugins.

Add unique HTML anchors to H2 blocks in the editor. On single posts with at least two anchored H2 headings, a contents list appears above the article. Requires PHP DOM.

## Check

From the WordPress installation root, run:

```sh
wp plugin activate wp-section-navigation
wp eval-file wp-content/plugins/wp-section-navigation/checks/smoke.php
```

The smoke check exercises the plugin in a loaded WordPress environment. Deactivate from Plugins to disable the feature.
