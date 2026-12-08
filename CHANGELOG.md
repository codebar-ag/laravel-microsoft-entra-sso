# Changelog

All notable changes to `laravel-microsoft-entra-sso` will be documented in this file.

## v15.0.1 - 2026-12-08

The restructured release. Use `^15.0.1`: the tag **v15.0.0** was created by mistake earlier the same day on the
old code (identical to v14.1.0), and Packagist keeps published versions immutable, so it cannot be replaced.

A restructuring without backwards compatibility: no shims, no deprecated aliases. Still PHP ^8.5 and Laravel 13. Upgrading from
v14.x (or v13.x): follow [UPGRADE.md](UPGRADE.md). Background and decisions: [concepts/v15.md](concepts/v15.md).

### Breaking
- User model: `HasMicrosoftSSO` / `SSOAuthenticatable` are replaced by `HasMicrosoftIdentity` / `SsoUser`; the model
  `MicrosoftSSOIdentity` is now `Models\MicrosoftIdentity` (same table).
- User creation: overriding `findOrCreateFromMicrosoft()` is replaced by a `UserProvisioner` (config `user_provisioner`, required
  with `auto_register`).
- Login gate: `LoginGate::allows(SignIn $signIn, GuardConfig $guard)` with typed `SignIn` / `EntraIdentity` / `Profile` / `Tokens`
  instead of `SSOUser` and arrays.
- Secure defaults: `email_linking` is `never`, `auto_register` is `false`, scopes are `openid profile email User.Read`;
  `email_linking = always` needs a single directory GUID as `tenant_id`.
- Configuration is validated once and throws `ConfigurationException`; `redirect_uri`, `stateless`, `id_token.validate` and
  `id_token.require` are removed; Graph keys move under `graph.*`; new `error_flash_key` and `login_route`.
- Events `SignedIn`, `UserRegistered`, `SignInDenied` (with `DenialReason`) replace `SSOUserAuthenticated`, `SSOUserRegistered`,
  `SSOLoginDenied`.
- Focused exceptions implementing `SignInFailure` replace `SSOException`, `LoginDeniedException`, `TokenExchangeException`.
- Removed: `MicrosoftEntraSSO::driver()`, `Factory`, `Provider`, the manager, `MicrosoftOAuthService`, the `HandlesMicrosoftSSO`
  controller trait, `EnsureSSOEnabled` and the error view. The `sso-button` component stays, unstyled, with the official Microsoft logo.
- Graph: `GraphProfileService` (`profile`, `groups`, `photo`, `isMemberOf`, also via the facade) with typed results replaces
  `MicrosoftGraphService`.
- Every class is `final` with `declare(strict_types=1)`; the service provider is `EntraSsoServiceProvider`.

### Security
- The id token is always required and validated (signature, nonce, `oid`); a known object id from another tenant is refused.

## v14.0.0 - 2026-12-08

Same code as v13.17.0; the version moves to v14 to align with the codebar package fleet.

### Breaking
- PHP 8.5 and Laravel 13 are required; older versions are no longer supported (PHP 8.5 has been required since v13.16.0).

### Added
- PHP 8.6 and later are supported (`require.php` `^8.5`).

### Dependencies
- `composer.lock` refreshed and GitHub Actions pinned to their current releases (shipped in v13.17.0).
