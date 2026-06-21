# Publishing `ruswallet/sdk` to Packagist

A step-by-step guide to publishing the RusWallet PHP SDK on
[packagist.org](https://packagist.org) under a GitHub organization, so partners can run:

```bash
composer require ruswallet/sdk
```

Target identifiers used throughout:

| Thing | Value |
|-------|-------|
| Packagist vendor/package | `ruswallet/sdk` |
| GitHub org | `ruswallet` |
| GitHub repo | `github.com/ruswallet/php-sdk` |
| PHP support | 8.2 / 8.3 / 8.4 |
| License | MIT |

> **How Packagist works in one sentence:** Packagist does not host code — it indexes a
> public Git repo, reads its `composer.json` for the package name, and exposes each
> **SemVer git tag** (e.g. `v0.1.0`) as an installable version. Composer then downloads a
> tarball from GitHub. So "publishing" = a clean public repo + tags + a one-time submit.

---

## 0. Pre-flight checklist

Run these from the `php-package/` directory. All must pass before you publish.

```bash
composer validate --strict   # composer.json is correct
composer test                # PHPUnit green
composer analyse             # PHPStan level 8 clean
```

Confirm the repo already contains the "professional" files (added in this repo):

- [x] `LICENSE` (MIT)
- [x] `composer.json` with `name`, `description`, `license`, `keywords`, `authors`,
      `homepage`, `support.issues`, `support.source`
- [x] `.gitattributes` with `export-ignore` (keeps `tests/`, CI, docs out of the tarball)
- [x] `.github/workflows/ci.yml` (CI on PHP 8.2/8.3/8.4)
- [x] `README.md` with badges + quick start
- [x] `CHANGELOG.md` (Keep a Changelog) and `CONTRIBUTING.md`
- [x] `.gitignore` ignores `vendor/` and `composer.lock`
      (**a library must NOT commit `composer.lock`**)
- [x] No stray files (`init.repo` removed)

> ✅ The default API host in [src/Client.php](src/Client.php) and the README is the real
> production host `https://api.ruswallet.ru`, so the SDK works without an explicit `baseUrl`.
>
> ⚠️ Publishing makes the source **public**. The SDK holds no secrets (API keys are passed
> at runtime by the caller), but do a final scan before pushing the repo public.

---

## 1. Create the GitHub organization and repository

1. Create the org: GitHub → top-right **+** → **New organization** → name it `ruswallet`
   (the Free plan is fine for public repos). Add a logo and a description — it shows on the
   org page and lends credibility.
2. Create the repo inside the org:
   - **Name:** `php-sdk`
   - **Visibility:** Public
   - Do **not** initialize with README/license/.gitignore (the repo already has them).
3. After creation, set repo polish (Settings / sidebar gear on the main page):
   - **Description:** `Official PHP SDK for the RusWallet credit/installment API`
   - **Website:** your Packagist page (add after step 5): `https://packagist.org/packages/ruswallet/sdk`
   - **Topics:** `php`, `sdk`, `composer`, `pos-credit`, `installment`, `ruswallet`
   - Enable **Issues** (so `support.issues` resolves).

### 1.1 Recommended repository settings (`/settings`)

These are the right choices for a small, published-as-public SDK that only **you and
invited collaborators** may change — everyone else contributes via pull request.

| Setting | Value | Why |
|---------|-------|-----|
| Visibility | **Public** | Packagist installs from a public tarball; private needs paid Packagist + auth tokens. |
| Template repository | **Off** | It's a real package, not a scaffold. |
| **Enable release immutability** | **On** | Once `v0.1.0` is published, its tag/assets can't be silently rewritten — exactly what package consumers rely on. |
| Social preview | Upload a logo | Shows when the repo is shared; cheap credibility. |
| Wikis | **Off** | Docs live in `README.md` / `docs/`; a wiki is one more public surface to maintain. |
| Issues | **On** | Bug reports + `support.issues` link. Add issue templates (below). |
| Sponsorships | **Off** | Commercial integration SDK, not a donation project. |
| Preserve this repository (Archive Program) | **On** | Free, harmless, mild durability win. |
| Discussions | **Off** (or On later) | Start with Issues only; enable Discussions if a community forms. |
| Projects | **Off** | Overkill for one small repo. |
| **Pull requests — Allow merge commits** | **Off** | Keeps history linear. |
| **Allow squash merging** | **On** (default) | One tidy commit per PR; pairs well with Conventional Commits → easy changelog. |
| **Allow rebase merging** | **Off** | Pick one strategy; squash is enough. |
| **Automatically delete head branches** | **On** | Keeps the branch list clean after merge. |
| Allow auto-merge | Optional **On** | Lets a PR merge itself once CI is green. |
| Always suggest updating PR branches | **On** | Reminds contributors to rebase on `main`. |
| Require contributors to sign off on web commits (DCO) | Optional | Turn on only if you want a contributor licensing trail. |
| Include Git LFS objects in archives | **Off** | No LFS assets here. |

### 1.2 Lock `main` so only PRs can change it

You said: *"no one can commit except me / people I invite → only pull requests."* That is
**branch protection**, not a repo toggle. GitHub → **Settings → Rules → Rulesets → New
branch ruleset** (or the older **Branches → Add branch protection rule**):

- **Target:** branch `main` (default branch).
- ✅ **Require a pull request before merging** — blocks direct `git push` to `main`.
  - Required approvals: **1** (you can approve a collaborator's PR; for a solo repo, see note).
  - ✅ **Dismiss stale approvals when new commits are pushed.**
- ✅ **Require status checks to pass** → select the CI checks (`test (8.2)`, `test (8.3)`,
  `test (8.4)`) so nothing merges red. ✅ **Require branches to be up to date.**
- ✅ **Require linear history** (matches squash-only merging above).
- ✅ **Block force pushes** and **Restrict deletions** for `main`.
- ✅ **Require a pull request… include administrators** — optional; if on, even you must use
  PRs. Leave **off** if you want to be able to hotfix `main` directly.

> **Solo-maintainer note:** GitHub won't let you approve your own PR. Either set required
> approvals to **0** (the PR + green CI gate still blocks direct pushes and enforces checks),
> or keep it at **1** and have an invited collaborator review. Collaborators you invite get
> **Write** role (Settings → Collaborators) — that lets them open PRs and push branches, but
> the ruleset still forces their changes through review before hitting `main`.

### 1.3 Issue templates (optional polish)

Add `.github/ISSUE_TEMPLATE/bug_report.yml` and `feature_request.yml` so reports arrive
structured. GitHub's **Settings → Features → Issues → Set up templates** scaffolds these.

---

## 2. Re-point the Git remote from GitLab to GitHub

The package currently has its `origin` on GitLab
(`git@gitlab.com:ruswallet-service/php-package.git`). Move `origin` to GitHub.

```bash
cd php-package

# (optional) keep GitLab reachable under a different name for mirroring
git remote rename origin gitlab

# point origin at the new GitHub repo
git remote add origin git@github.com:ruswallet/php-sdk.git

# make sure your default branch is 'main' (Packagist's default dev branch)
git branch -M main

# stage the new distribution files, commit, and push
git add -A
git commit -m "chore: prepare package for public distribution"
git push -u origin main
```

If you skipped the rename and `origin` still points to GitLab:

```bash
git remote set-url origin git@github.com:ruswallet/php-sdk.git
git push -u origin main
```

Verify: `git remote -v` should show `origin` → `github.com/ruswallet/php-sdk`.

---

## 3. Cut the first SemVer release tag

Packagist exposes versions from **annotated git tags** that look like SemVer. Without a
stable tag, Composer can only install the `dev-main` branch.

```bash
# from main, fully pushed
git tag -a v0.1.0 -m "v0.1.0 — first public release"
git push origin v0.1.0
```

Notes:

- Tag names may be `v0.1.0` or `0.1.0` — Packagist accepts both. Stay consistent.
- `0.x` releases signal "API may still change". Reach `1.0.0` when the API is stable.
- Keep `Client::SDK_VERSION` (in `src/Client.php`) aligned with the tag — currently `0.1.0`.

---

## 4. Submit the package to Packagist

1. Go to <https://packagist.org> and **Sign in with GitHub** (this links your account and
   enables the auto-update GitHub App later).
2. Click **Submit** (<https://packagist.org/packages/submit>).
3. Paste the repo URL: `https://github.com/ruswallet/php-sdk`
4. Packagist reads `composer.json` and registers the package as **`ruswallet/sdk`**
   (from the `name` field — not the repo name). Click **Submit**.
5. You land on `https://packagist.org/packages/ruswallet/sdk`. Confirm it shows:
   - version `v0.1.0` (stable) and `dev-main`
   - description, license MIT, the PHP requirement, and the keywords

That's it — the package is now installable worldwide.

---

## 5. Enable auto-update (so new tags publish automatically)

By default Packagist only re-reads the repo when pinged. Wire it up once:

**Recommended — Packagist GitHub App:**

1. Packagist → your profile → **Settings** → connect/install the
   **Packagist** GitHub App, granting it access to the `ruswallet` org.
2. From then on, every `git push` / new tag triggers an automatic Packagist update.
   No per-repo webhook needed.

**Manual alternative — repo webhook:**

1. Get your Packagist **API token**: Packagist → Profile → **Show API Token**.
2. GitHub repo → **Settings → Webhooks → Add webhook**:
   - **Payload URL:** `https://packagist.org/api/github?username=<your-packagist-username>`
   - **Content type:** `application/json`
   - **Secret:** your Packagist API token
   - **Events:** Just the `push` event.
3. A green check on the webhook delivery means it's wired correctly.

---

## 6. README badges

The badges are already in [README.md](README.md) and start working the moment the package
exists on Packagist. For reference:

```markdown
[![Packagist Version](https://img.shields.io/packagist/v/ruswallet/sdk.svg)](https://packagist.org/packages/ruswallet/sdk)
[![Total Downloads](https://img.shields.io/packagist/dt/ruswallet/sdk.svg)](https://packagist.org/packages/ruswallet/sdk)
[![PHP Version](https://img.shields.io/packagist/php-v/ruswallet/sdk.svg)](https://packagist.org/packages/ruswallet/sdk)
[![CI](https://github.com/ruswallet/php-sdk/actions/workflows/ci.yml/badge.svg)](https://github.com/ruswallet/php-sdk/actions/workflows/ci.yml)
[![License](https://img.shields.io/packagist/l/ruswallet/sdk.svg)](LICENSE)
```

---

## 7. Verify end-to-end

In a throwaway directory (not inside this repo):

```bash
mkdir /tmp/rw-smoke && cd /tmp/rw-smoke
composer require ruswallet/sdk

php -r 'require "vendor/autoload.php";
$c = new RusWallet\Sdk\Client(apiKey: "test", baseUrl: "https://api.example");
echo get_class($c), " v", RusWallet\Sdk\Client::SDK_VERSION, PHP_EOL;'
```

Expected output:

```
RusWallet\Sdk\Client v0.1.0
```

Also confirm the published tarball is lean (run inside `php-package/`):

```bash
git archive --format=tar HEAD | tar -t
```

You should see `src/`, `composer.json`, `README.md`, `LICENSE` — **not** `tests/`,
`.github/`, or `phpunit.xml` (thanks to `.gitattributes export-ignore`).

---

## 8. Release flow going forward

For every subsequent version:

1. Make changes on a branch; open a PR; let CI go green.
2. Move the relevant `CHANGELOG.md` notes from `## [Unreleased]` into a new
   `## [x.y.z] - YYYY-MM-DD` section.
3. Bump `Client::SDK_VERSION` to match.
4. Merge to `main`, then tag and push:
   ```bash
   git tag -a vX.Y.Z -m "vX.Y.Z — <summary>"
   git push origin main --follow-tags
   ```
5. Packagist auto-updates within seconds (via the GitHub App / webhook).

Follow [SemVer](https://semver.org): patch = fixes, minor = backwards-compatible features,
major = breaking changes.

---

## 9. Packagist best practices for an integration SDK

`ruswallet/sdk` is a **client library** that every partner pulls into their app — its job
is to be small, stable, and trustworthy. The practices that matter most for this kind of
package:

**Versioning & compatibility**
- **SemVer is a contract.** A consumer who writes `"ruswallet/sdk": "^1.0"` is promising to
  accept any `1.x`. Never ship a breaking change without bumping the **major**. Renaming a
  public method, removing a DTO field, or changing a constructor signature = major.
- **Stay on `0.x` until the API is settled**, then commit to `1.0.0`. Under `0.x`, treat
  the **minor** as the breaking digit (`0.2.0` may break `0.1.0`).
- **Keep the supported PHP range honest.** `"php": "^8.2"` must match what CI tests
  (8.2/8.3/8.4). Dropping a PHP version is a breaking change → major bump.

**Dependencies (a library, not an app)**
- **Never commit `composer.lock`** (already git-ignored). Apps lock; libraries don't — the
  consumer's lockfile wins.
- **Constrain deps with caret, not exact pins:** `guzzlehttp/guzzle: ^7.5`, not `7.5.3`.
  Over-tight constraints cause "conflicting dependencies" in consumer projects.
- **Allow HTTP-client injection for testability.** The `Client` constructor accepts a
  `GuzzleHttp\ClientInterface`, so tests (and apps) can pass a mock handler. A future major
  could widen this to PSR-18 (`sendRequest()`) if broker-agnostic clients are wanted.
- **Keep `require-dev` out of the consumer's way** — PHPUnit/PHPStan/cs-fixer are dev-only
  and are excluded from the dist tarball via `.gitattributes export-ignore`.

**Distribution hygiene**
- **Ship a lean tarball.** `export-ignore` `tests/`, CI, and docs so `composer require`
  doesn't drag them in (verify with the `git archive` check in §7).
- **Tag immutably.** With "release immutability" on (§1.1), a published tag never changes —
  consumers can trust `v0.1.0` forever. Fix bugs forward with a new patch, never re-tag.
- **`composer.json` metadata is your storefront.** `description`, `keywords`, `homepage`,
  `support.issues`/`source`, and `authors` all render on the Packagist page and improve
  search ranking. Keep them current.

**Trust signals (why partners pick an "official" SDK)**
- **Green CI badge + passing tests on every supported PHP version.** This is the single
  biggest credibility marker. Branch protection (§1.2) keeps `main` always-green.
- **A real `CHANGELOG.md`** so integrators can see what changed before upgrading.
- **Clear errors.** The typed exception hierarchy (`ValidationException->errors`, etc.) is a
  feature — document it (the README already does).
- **Security contact & no secrets.** Never commit API keys/fixtures with real tokens. The
  SDK takes the key at runtime — keep it that way. Add a `SECURITY.md` with a contact if you
  want a disclosure channel.

**Operational**
- **Auto-update via the Packagist GitHub App** (§5) so a pushed tag is live in seconds.
- **Don't yank versions.** If a release is broken, publish a fixed patch and, if needed, use
  Packagist's per-version notes — abandoning/removing a version breaks anyone who pinned it.
- **Announce deprecations early** (trigger `E_USER_DEPRECATED`, note in CHANGELOG) a minor
  before you remove anything in the next major.

---

## 10. Troubleshooting

| Symptom | Cause / fix |
|---------|-------------|
| Packagist registers a different package name than expected | It uses `name` in `composer.json`, not the repo name. Ensure it is `ruswallet/sdk`. |
| `composer require ruswallet/sdk` says "could not find a version" / only `dev-main` installs | No SemVer **tag** exists, or your project's `minimum-stability` is stricter than the tag. Push a stable `v0.1.0`+ tag, or `composer require ruswallet/sdk:^0.1@dev`. |
| New tag doesn't appear on Packagist | Auto-update not configured, or webhook failing. Open the package page → **Update** to force a refresh; fix the GitHub App / webhook (step 5). |
| Webhook deliveries return 404/403 | Wrong Payload URL or the Secret isn't the Packagist API token. Recreate per step 5. |
| The dist tarball includes `tests/` and bloats installs | `.gitattributes export-ignore` rules missing or the tag predates them. Re-tag after committing `.gitattributes`. |
| "This package is already taken" on submit | The `ruswallet/*` vendor or this exact name was claimed. Sign in with the GitHub account that owns the `ruswallet` org, or pick another name and update `composer.json`. |
| Want to rename later | Submit under the new name, then use Packagist's **abandon + replacement** on the old package so existing users are pointed to the new one. |

---

## Appendix: quick command reference

```bash
# one-time publish
git remote set-url origin git@github.com:ruswallet/php-sdk.git
git branch -M main
git add -A && git commit -m "chore: prepare package for public distribution"
git push -u origin main
git tag -a v0.1.0 -m "v0.1.0 — first public release"
git push origin v0.1.0
# → then submit https://github.com/ruswallet/php-sdk at packagist.org/packages/submit

# every release after
git tag -a vX.Y.Z -m "vX.Y.Z — summary" && git push origin main --follow-tags
```
