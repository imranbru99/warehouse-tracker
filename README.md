# Warebin

Warebin is a bin in a warehouse, the aisle, and what should be there.

![List of Warehouse Tracker records in Warebin](docs/screenshots/list.svg)

![New Warehouse form in Warebin](docs/screenshots/form.svg)

![Pocket view of Warebin](docs/screenshots/pocket.svg)

Warebin is the Warehouse Tracker for a person in Dhaka. The only working list in the admin is **Warehouse**. Records live in `ware_bins`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Warebin when they need bin written down before the day moves on. Warebin is a bin in a warehouse, the aisle, and what should be there. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Warehouse, and add a row. Each row is one warehouse tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Warebin screens, not a shared mock. The list shows saved rows. The form shows a new warehouse entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Bin, Aisle, Should hold, Checked.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Bin | `bin` | string | free value |
| Aisle | `aisle` | string | free value |
| Should hold | `should_hold` | string | free value |
| Checked | `checked` | bool | free value |

- **Bin** (`bin`) is the string a person fills when they are working in Warebin. On the Warehouse screen it is not optional decoration. Example: Bin 1.
- **Aisle** (`aisle`) is the string a person fills when they are working in Warebin. On the Warehouse screen it is not optional decoration. Example: Aisle 1.
- **Should hold** (`should_hold`) is the string a person fills when they are working in Warebin. On the Warehouse screen it is not optional decoration. Example: Should hold 1.
- **Checked** (`checked`) is the bool a person fills when they are working in Warebin. On the Warehouse screen it is not optional decoration. Example: yes.

## Sample entries

| Bin | Aisle | Should hold | Checked |
| --- | --- | --- | --- |
| Bin 1 | Aisle 1 | Should hold 1 | yes |
| Bin 2 | Aisle 2 | Should hold 2 | no |
| Bin 3 | Aisle 3 | Should hold 3 | yes |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many warehouse rows exist.
3. Open **Warehouse**.
4. Create a row. Start with **Bin**.
5. Fill Aisle, Should hold, Checked.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Warebin does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on warehouse tracker.

## Later

- Export the `ware_bins` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Aisle** falls due.
- Let two people share one Warebin login without overwriting each other's last edit.
- Add a quiet weekly email that lists open warehouse rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

