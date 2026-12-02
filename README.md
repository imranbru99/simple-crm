# Deskcrm

Deskcrm is a small book of accounts: who they are, the last touch, and the next one.

![List of Simple CRM records in Deskcrm](docs/screenshots/list.svg)

![New Accounts form in Deskcrm](docs/screenshots/form.svg)

![Pocket view of Deskcrm](docs/screenshots/pocket.svg)

Deskcrm is the Simple CRM for a person in Busan. The only working list in the admin is **Accounts**. Records live in `crm_accounts`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Deskcrm when they need account written down before the day moves on. Deskcrm is a small book of accounts: who they are, the last touch, and the next one. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Accounts, and add a row. Each row is one simple crm entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Deskcrm screens, not a shared mock. The list shows saved rows. The form shows a new accounts entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Account, Last touch, Next, Owner.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Account | `account` | string | free value |
| Last touch | `last_touch` | date | free value |
| Next | `next_touch` | date | free value |
| Owner | `owner` | string | free value |
| Note | `note` | text | free value |

- **Account** (`account`) is the string a person fills when they are working in Deskcrm. On the Accounts screen it is not optional decoration. Example: Account 1.
- **Last touch** (`last_touch`) is the date a person fills when they are working in Deskcrm. On the Accounts screen it is not optional decoration. Example: 2026-12-02.
- **Next** (`next_touch`) is the date a person fills when they are working in Deskcrm. On the Accounts screen it is not optional decoration. Example: 2026-12-02.
- **Owner** (`owner`) is the string a person fills when they are working in Deskcrm. On the Accounts screen it is not optional decoration. Example: Owner 1.
- **Note** (`note`) is the text a person fills when they are working in Deskcrm. On the Accounts screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Account | Last touch | Next | Owner | Note |
| --- | --- | --- | --- | --- |
| Account 1 | 2026-12-02 | 2026-12-02 | Owner 1 | Notes for note on record 1. |
| Account 2 | 2026-12-03 | 2026-12-03 | Owner 2 | Notes for note on record 2. |
| Account 3 | 2026-12-04 | 2026-12-04 | Owner 3 | Notes for note on record 3. |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many accounts rows exist.
3. Open **Accounts**.
4. Create a row. Start with **Account**.
5. Fill Last touch, Next, Owner, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Deskcrm does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on simple crm.

## What ships next

- Export the `crm_accounts` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Last touch** falls due.
- Let two people share one Deskcrm login without overwriting each other's last edit.
- Add a quiet weekly email that lists open accounts rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

