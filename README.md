# GeoVerio platform examples

## Licensing

The [MIT license](LICENSE) covers these examples except the WordPress plugin in `wordpress/geoverio-address/` and its packaged copy in `geoverio-address.zip`. The plugin, including its WooCommerce shortcut, is distributed under [GNU GPL version 2 or later](wordpress/geoverio-address/LICENSE).

Developer previews for US Address Autocomplete. Each integration sends a manually submitted search to the same [endpoint](https://www.geoverio.com/docs/address-autocomplete?utm_source=platform-kit&utm_campaign=quickstart) and displays up to five labels. No order edits, tax calculations or automatic checkout changes. No marketplace publication or certification.

## Before testing

Use a disposable staging environment. Supply GEOVERIO_API_KEY from the server environment only. Never use a public client variable or store credentials in a theme. Restrict access, add per-user quotas, suppress URL and request logging, and use fictional input. Every submitted search can consume API allowance. Try “100 Main St” and check the response. A suggested address needs confirmation.

## WordPress / WooCommerce — staff plugin preview

Use PHP 8.1+. In staging, upload the included geoverio-address.zip as a plugin or copy wordpress/geoverio-address into wp-content/plugins. Activate the plugin and open Tools → Address preview. Access requires manage_options or manage_woocommerce. The WooCommerce order administration screen includes a link under the shipping address. The link opens a blank form so order details are never sent automatically. Test with an administrator, shop manager and unauthorized user. Labels are escaped before rendering.

## Laravel — web route example

Place laravel/geoverio.php under routes and include it from routes/web.php with `require __DIR__.'/geoverio.php';`. Add `'geoverio' => ['key' => env('GEOVERIO_API_KEY')],` to config/services.php and refresh configuration in staging. From an authenticated browser submit POST /address-suggestions with q, the app's CSRF token and Accept application/json. Expect a rows array. The example uses the application's web session and throttles requests.

## Next.js / React — App Router example

Requires React 19 and a Next.js app with server actions and an existing server-side auth() function returning a session from @/auth. Copy next/app/address into app/address and adapt the auth import for your application. Sign in and open /address. The React form calls a server action and renders labels. Keep the lookup helper in the server dependency tree.

## Shopify — embedded admin example

For an existing authenticated Shopify React Router app with file-based routes, copy shopify/app into the corresponding app directory. Adapt the shopify.server import to your app. Open /app/geoverio in a development store. The authenticated action makes the outbound request. No storefront scripts, checkout extension or Shopify API scopes are added.

## Magento 2 — CLI module preview

Requires Magento 2 with PHP 8.1+ and cURL. Copy magento/GeoVerio/Address to app/code/GeoVerio/Address in a development installation. Register GeoVerio_Address through your staging module deployment process. Verify the command appears in bin/magento list, then run `bin/magento geoverio:address "100 Main St"`. Use sample text only because command arguments may be stored in shell history.

## Checks and limitations

Run `node test.mjs` using Node 20+ for isolated fetch fixtures. No API key or network needed. These samples require host-specific integration testing before deployment. Verify sessions, CSRF, quota behavior, timeouts, no-match responses and permissions in your staging installation.
