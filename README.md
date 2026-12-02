# Homilystack

Homilystack files a preached sermon by date, biblical text, series name, and the manuscript file the pastor can find again.

![List in Homilystack](docs/screenshots/list.svg)

![Form in Homilystack](docs/screenshots/form.svg)

![Pocket view of Homilystack](docs/screenshots/pocket.svg)

Homilystack is a Christianity desk for **Pastor Sermon Archive**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Archive** and **Households**.

## Why it exists now

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Homilystack, that week is not a banner. You open **Archive** and write **Title** while the date is still true. Homilystack files a preached sermon by date, biblical text, series name, and the manuscript file the pastor can find again.

## Pictures

The three pictures are this product. The list shows saved archive rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `sermon_title` | string | written by the steward |
| Date | `preached_on` | date | written by the steward |
| Text | `scripture` | string | written by the steward |
| Series | `series_name` | string | written by the steward |
| Manuscript file | `file_name` | string | written by the steward |
| Guest preacher | `guest` | bool | written by the steward |
| Abstract | `abstract` | text | written by the steward |

**Title.** On the Archive form this is the string a steward fills for Homilystack. A saved example from the seeder looks like: Title 1.

**Date.** On the Archive form this is the date a steward fills for Homilystack. A saved example from the seeder looks like: 2026-12-02.

**Text.** On the Archive form this is the string a steward fills for Homilystack. A saved example from the seeder looks like: Text 1.

**Series.** On the Archive form this is the string a steward fills for Homilystack. A saved example from the seeder looks like: Series 1.

**Manuscript file.** On the Archive form this is the string a steward fills for Homilystack. A saved example from the seeder looks like: Manuscript file 1.

**Guest preacher.** On the Archive form this is the bool a steward fills for Homilystack. A saved example from the seeder looks like: yes.

**Abstract.** On the Archive form this is the text a steward fills for Homilystack. A saved example from the seeder looks like: Notes for abstract on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Title | Date | Text | Series | Manuscript file | Guest preacher | Abstract |
| --- | --- | --- | --- | --- | --- | --- |
| Title 1 | 2026-12-02 | Text 1 | Series 1 | Manuscript file 1 | yes | Notes for abstract on record 1. |
| Title 2 | 2026-12-03 | Text 2 | Series 2 | Manuscript file 2 | no | Notes for abstract on record 2. |
| Title 3 | 2026-12-04 | Text 3 | Series 3 | Manuscript file 3 | yes | Notes for abstract on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Archive can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts archive rows and households.
3. Open **Archive**. Edit a seeded row or create one.
4. Fill Title, Date, Text, Series, Manuscript file, Guest preacher, Abstract.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Homilystack does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `homily_files` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Homilystack row without overwriting each other’s last note.
- Keep a weekly digest that lists open archive rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

