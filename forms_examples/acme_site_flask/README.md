# Acme, Inc. — Flask Forms Lab

A Flask rewrite of `acme_site_php`. The PHP version shows template re-use (`include`) and one contact form.
This version keeps the template re-use (Jinja `extends` / `include`) and adds **seven progressive form lessons**
following `forms-and-mobile-design.md`.

## Run it

```
pip install -r requirements.txt
python app.py
```

Open <http://127.0.0.1:5000>, then click **Forms Lab**.

## Lessons

| # | URL | Teaches | Method |
|---|-----|---------|--------|
| 1 | `/forms/basics` | `<form>` `action`/`method`, `label for`/`id`, `name` (and what happens without it) | GET |
| 2 | `/forms/textbox` | `value`, `placeholder`, `size`, `maxlength`, `required`, `autofocus`, `readonly`, `disabled` | GET |
| 3 | `/forms/passwords` | `type="password"`; identical forms sent with GET vs POST | GET + POST |
| 4 | `/forms/choices` | checkbox, radio, `fieldset`/`legend`, `checked`, why labels matter | GET |
| 5 | `/forms/lists` | `select`/`option`, `selected`, `size`, `multiple`, `textarea` (`rows`, `cols`, `maxlength`, `readonly`) | POST |
| 6 | `/forms/styling` | customizing textboxes with CSS (`:focus`, `::placeholder`, `:valid`/`:invalid`) | POST |
| 7 | `/contact` | full responsive contact form with a Terms of Service modal | POST |

After every submit, a modal box shows what the server received: the method, the URL, where the data
travelled (query string vs. request body), and the name/value pairs. Each lesson also has a collapsible
**"Peek at the controller"** showing the real Python route function that served the page.

## Layout

```
app.py                  controller: routes + describe_submission()
templates/
  base.html             site-wide layout (head, banner, nav, footer)
  lesson.html           shared layout for lessons (notes, controller peek, prev/next, modal)
  partials/             banner, nav, footer, "server received" modal
  forms/                one template per lesson
static/css/             style.css (site), forms.css (forms + modals), styling-demo.css (lesson 6)
static/js/modal.js      open/close logic for both modals
```

## Differences from the PHP version

- Fixed: the first-name input was named `lastname`, and the PHP processor read `firstname`. Both are now `firstname`.
- Fixed: `processForm.php` echoed user input unescaped (an XSS hole). Jinja escapes output by default.
- Fixed: labels/inputs stacked incorrectly on phones; added the viewport meta tag and mobile CSS.
- The separate "Got it!" results page is replaced by the modal.
- Replaced the missing background SVGs with CSS gradients and dropped the W3C validator badges (they don't work from localhost).
