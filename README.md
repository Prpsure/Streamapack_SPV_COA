# Streamapac SPV COA chart pack

Installable FrontAccounting **chart** package for the Streamapac SPV chart of accounts.

| Field | Value |
|-------|--------|
| Package | `chart_en_US-Streamapac-SPV` |
| Version | `2.4.1-1` |
| Encoding | `utf-8` |
| SQL | `sql/en_US-Streamapac-SPV.sql` |
| Module folder | `modules/Streamapack_SPV_COA/` |

## What it does

After install, admins see **Streamapac SPV COA** in:

- Setup → Install/Activate Chart of Accounts (Version **2.4.1-1**, Encoding **utf-8**)
- Create/Update Companies → **Database Script** dropdown

Chart install **registers** the SQL for **new** companies only. It does **not** rewrite existing company databases. Existing SPVs should keep using the Streamapac GL Uploader.

## Install (recommended — Ankur / ops)

**No command line.**

1. Copy this folder to `modules/Streamapack_SPV_COA/`
2. Log in as **Company 0**
3. Open `/modules/Streamapack_SPV_COA/INSTALL.php`
4. Click **Install chart package**

## Build / CLI (developers)

```bash
php modules/Streamapack_SPV_COA/tools/build_pkg.php
php modules/Streamapack_SPV_COA/tools/install_chart_pkg.php
php modules/Streamapack_SPV_COA/tools/install_chart_pkg.php --build
```

Outputs: `dist/chart_en_US-Streamapac-SPV-2.4.1-1.pkg`

## Out of scope

- Auto-converting existing companies’ charts
- Publishing to the official FA remote repository
