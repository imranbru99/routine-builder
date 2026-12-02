# Routinestep

Routinestep orders the steps of a morning or evening routine.

![List of Routine Builder records in Routinestep](docs/screenshots/list.svg)

![New Routine form in Routinestep](docs/screenshots/form.svg)

![Pocket view of Routinestep](docs/screenshots/pocket.svg)

Routinestep is the Routine Builder for a person in Edinburgh. The only working list in the admin is **Routine**. Records live in `routine_steps`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Routinestep when they need routine written down before the day moves on. Routinestep orders the steps of a morning or evening routine. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Routine, and add a row. Each row is one routine builder entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Routinestep screens, not a shared mock. The list shows saved rows. The form shows a new routine entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Routine, Step, Step, Minutes.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Routine | `routine` | select | morning, evening |
| Step | `step_no` | int | free value |
| Step | `step` | string | free value |
| Minutes | `minutes` | int | free value |

- **Routine** (`routine`) is the select a person fills when they are working in Routinestep. On the Routine screen it is not optional decoration. Example: morning.
- **Step** (`step_no`) is the int a person fills when they are working in Routinestep. On the Routine screen it is not optional decoration. Example: 3.
- **Step** (`step`) is the string a person fills when they are working in Routinestep. On the Routine screen it is not optional decoration. Example: Step 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Routinestep. On the Routine screen it is not optional decoration. Example: 3.

## Sample entries

| Routine | Step | Step | Minutes |
| --- | --- | --- | --- |
| morning | 3 | Step 1 | 3 |
| evening | 7 | Step 2 | 7 |
| morning | 11 | Step 3 | 11 |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many routine rows exist.
3. Open **Routine**.
4. Create a row. Start with **Routine**.
5. Fill Step, Step, Minutes.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Routinestep does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on routine builder.

## Later

- Export the `routine_steps` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Step** falls due.
- Let two people share one Routinestep login without overwriting each other's last edit.
- Add a quiet weekly email that lists open routine rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

