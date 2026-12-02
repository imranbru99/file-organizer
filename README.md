# Filebin

Filebin records where a file lives, the folder rule, and whether it is in the right place.

![List of File Organizer records in Filebin](docs/screenshots/list.svg)

![New Files form in Filebin](docs/screenshots/form.svg)

![Pocket view of Filebin](docs/screenshots/pocket.svg)

Filebin is the File Organizer for a person in Dhaka. The only working list in the admin is **Files**. Records live in `file_places`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Filebin when they need file written down before the day moves on. Filebin records where a file lives, the folder rule, and whether it is in the right place. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Files, and add a row. Each row is one file organizer entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Filebin screens, not a shared mock. The list shows saved rows. The form shows a new files entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: File, Folder, Rule, Right place.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| File | `file_name` | string | free value |
| Folder | `folder` | string | free value |
| Rule | `rule` | string | free value |
| Right place | `right_place` | bool | free value |

- **File** (`file_name`) is the string a person fills when they are working in Filebin. On the Files screen it is not optional decoration. Example: File 1.
- **Folder** (`folder`) is the string a person fills when they are working in Filebin. On the Files screen it is not optional decoration. Example: Folder 1.
- **Rule** (`rule`) is the string a person fills when they are working in Filebin. On the Files screen it is not optional decoration. Example: Rule 1.
- **Right place** (`right_place`) is the bool a person fills when they are working in Filebin. On the Files screen it is not optional decoration. Example: yes.

## A worked week

| File | Folder | Rule | Right place |
| --- | --- | --- | --- |
| File 1 | Folder 1 | Rule 1 | yes |
| File 2 | Folder 2 | Rule 2 | no |
| File 3 | Folder 3 | Rule 3 | yes |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many files rows exist.
3. Open **Files**.
4. Create a row. Start with **File**.
5. Fill Folder, Rule, Right place.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Filebin does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on file organizer.

## Road ahead

- Export the `file_places` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Folder** falls due.
- Let two people share one Filebin login without overwriting each other's last edit.
- Add a quiet weekly email that lists open files rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

