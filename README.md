# Attend

Attend marks a person present or not on a date, with a late flag.

![List of Attendance Simple records in Attend](docs/screenshots/list.svg)

![New Attendance form in Attend](docs/screenshots/form.svg)

![Pocket view of Attend](docs/screenshots/pocket.svg)

Attend is the Attendance Simple for a person in Penang. The only working list in the admin is **Attendance**. Records live in `attendance_marks`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Attend when they need person written down before the day moves on. Attend marks a person present or not on a date, with a late flag. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Attendance, and add a row. Each row is one attendance simple entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Attend screens, not a shared mock. The list shows saved rows. The form shows a new attendance entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Date, Present, Late.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Date | `for_date` | date | free value |
| Present | `present` | bool | free value |
| Late | `late` | bool | free value |

- **Person** (`person`) is the string a person fills when they are working in Attend. On the Attendance screen it is not optional decoration. Example: Person 1.
- **Date** (`for_date`) is the date a person fills when they are working in Attend. On the Attendance screen it is not optional decoration. Example: 2026-12-02.
- **Present** (`present`) is the bool a person fills when they are working in Attend. On the Attendance screen it is not optional decoration. Example: yes.
- **Late** (`late`) is the bool a person fills when they are working in Attend. On the Attendance screen it is not optional decoration. Example: yes.

## Sample entries

| Person | Date | Present | Late |
| --- | --- | --- | --- |
| Person 1 | 2026-12-02 | yes | yes |
| Person 2 | 2026-12-03 | no | no |
| Person 3 | 2026-12-04 | yes | yes |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many attendance rows exist.
3. Open **Attendance**.
4. Create a row. Start with **Person**.
5. Fill Date, Present, Late.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Attend does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on attendance simple.

## Later

- Export the `attendance_marks` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Date** falls due.
- Let two people share one Attend login without overwriting each other's last edit.
- Add a quiet weekly email that lists open attendance rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

