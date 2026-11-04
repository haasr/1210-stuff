# Forms and Mobile-Responsive Design

*Essentials of Web Design — CSCI 1210*

---

## Part 1: HTML Forms

### 1.1 Two-Way Communication

So far, HTML5 pages have been **one-way**: the server sends a page and the browser displays it.

**Two-way communication** lets the client send information back to the server. Examples:

- Supplying name, address, and payment information for an online purchase
- Adding your name to an online guestbook

### 1.2 Sending Data from Client to Server

- A **form** collects data from the client for transmission.
- The form gathers all the information and submits it as a single "bundle."
- Different **form field types** collect different kinds of information.
- On submission, a **server-side script** (a program on the server) must process the data and reply in whatever way it was programmed to.

### 1.3 Creating a Form

All fields must be inside **one** `<form>` element. Do not wrap each field in its own `<form>` tag.

Two required attributes:

| Attribute | Purpose |
|-----------|---------|
| `action`  | URL that receives the transmitted information |
| `method`  | How the information is transferred (`get` or `post`) |

```html
<form action="/search" method="get">
  <!-- fields go here -->
</form>
```

### 1.4 `get` vs `post`

#### `get`

- Sends form data as part of the URL, after a `?`, as variable/value pairs.
- Multiple pairs are separated by `&`.

```
https://www.google.com/search?q=dogs
https://www.google.com/search?q=dogs&gws_rd=ssl
```

**Use `get` when:**

- The user should be able to **bookmark** the resulting page and return to it without resubmitting the form.
- The data is **not sensitive**.

#### `post`

- Sends data to the server in a way that is **not visible** to the end user (not in the URL).

**Use `post` when:**

- The data is **sensitive**: Social Security numbers, usernames/passwords, credit card info, etc.

### 1.5 Form Fields Overview

| Text-like | Choice | Other |
|-----------|--------|-------|
| Single line textbox | Checkboxes | Date selector |
| Password textbox | Radio buttons | File selector |
| Multiple line textbox | Select list | Hidden fields |
| Email address | Datalists | Submit button |
| URL field | | Reset button |
| Number field | | |

This lesson covers: single-line textbox, password, checkbox, radio button, submit/reset, textarea, and select list.

### 1.6 The `<input>` Tag

- `<input>` is an **inline, standalone** (self-closing) tag.
- Two critical attributes:
  - **`name`**: needed to reference the field's value once the form is submitted.
  - **`type`**: identifies which kind of field is created (`text`, `password`, `checkbox`, `radio`, ...).

### 1.7 Single Line Textbox

By default there is **no label**. You must add descriptive text so users know what to enter.

```html
<label for="fname">First name:</label>
<input type="text" name="fname" id="fname">
```

**Attributes:**

| Attribute | Effect |
|-----------|--------|
| `value` | Default value. Submitted as-is if the user doesn't change it. |
| `placeholder` | Hint text shown in the box; disappears once the user types. |
| `size` | Width of the box, in characters. |
| `maxlength` | Maximum number of characters allowed. |
| `disabled` | Box is visible, but the user cannot fill it in. |
| `autofocus` | Element that gets focus when the page loads. |
| `required` | Field must be completed before the form can be submitted. |

```html
<input type="text" name="username" placeholder="Enter username"
       size="20" maxlength="15" autofocus required>
```

### 1.8 Password

Works like the textbox and accepts the same attributes. The only difference: input is **masked**.

```html
<label for="pw">Password:</label>
<input type="password" name="pw" id="pw">
```

> Masking only hides characters on screen. For sensitive data, still use `method="post"` (and HTTPS).

### 1.9 Checkboxes

- Lets a user select **0, 1, or many** options.
- The name/value pair is submitted **only if the box is checked**.
- `checked` attribute: box is checked by default.

```html
<input type="checkbox" name="pet" value="dog"> Dog
```

**Problem:** clicking the word doesn't toggle the box.

**Fix:** wrap the text in a `<label>`. The label's `for` value must match the input's `id`.

```html
<input type="checkbox" name="pet" id="dog" value="dog">
<label for="dog">Dog</label>
```

Now clicking the text selects the checkbox.

### 1.10 Radio Buttons

- Like checkboxes, but only **one option per group** can be selected.
- To group buttons, give them the **same `name`**.

```html
<input type="radio" name="size" id="small" value="small">
<label for="small">Small</label>

<input type="radio" name="size" id="large" value="large">
<label for="large">Large</label>
```

### 1.11 Grouping with `<fieldset>`

Radio and checkbox groups are often displayed together. Use the `<fieldset>` element (optionally with a `<legend>` title).

```html
<fieldset>
  <legend>Choose a size</legend>
  <input type="radio" name="size" id="small" value="small">
  <label for="small">Small</label>
  <input type="radio" name="size" id="large" value="large">
  <label for="large">Large</label>
</fieldset>
```

### 1.12 Submit and Reset Buttons

- **Submit**: sends the form for processing to the location given by the `<form>` `action` attribute.
- **Reset**: clears user input and restores each field's default value.
- Use the `value` attribute to change the button text.

```html
<input type="submit" value="Send">
<input type="reset" value="Clear">
```

### 1.13 Multiple Line Textbox (`<textarea>`)

- Creates a multi-line text area.
- A default value goes **between** the opening and closing tags.

| Attribute | Effect |
|-----------|--------|
| `cols` | Visible width |
| `rows` | Number of visible rows |
| `maxlength` | Max characters |
| `readonly` | Text cannot be changed |

```html
<textarea name="comments" rows="4" cols="40">Type your comments here.</textarea>
```

### 1.14 Select List

A drop-down (or scrollable) list of predefined options.

- Each choice uses an `<option>...</option>` tag.
- Text **between** the tags is what the user **sees**.
- The option's **`value`** is what gets **submitted**.

**`<select>` attributes:**

| Attribute | Effect |
|-----------|--------|
| `disabled` | Visible, but user can't choose |
| `size` | Number of visible options |
| `multiple` | Allows selecting several options |

**`<option>` attribute:**

| Attribute | Effect |
|-----------|--------|
| `selected` | Option chosen by default on page load |

```html
<label for="state">State:</label>
<select name="state" id="state">
  <option value="TN" selected>Tennessee</option>
  <option value="VA">Virginia</option>
  <option value="NC">North Carolina</option>
</select>
```

### 1.15 Putting It Together

```html
<form action="/register" method="post">
  <fieldset>
    <legend>Sign up</legend>

    <label for="user">Username:</label>
    <input type="text" name="user" id="user" required autofocus>

    <label for="pw">Password:</label>
    <input type="password" name="pw" id="pw" required>

    <input type="checkbox" name="news" id="news" value="yes" checked>
    <label for="news">Send me the newsletter</label>

    <label for="bio">About you:</label>
    <textarea name="bio" id="bio" rows="3" cols="30"></textarea>

    <input type="submit" value="Register">
    <input type="reset" value="Clear">
  </fieldset>
</form>
```

---

## Part 2: Mobile Design

### 2.1 Mobile Technology

- The slides cite that **77% of American adults have a smartphone** (Pew Research; the figure is dated, so the real number is likely higher now).
- Texting, talking, emailing, and browsing dominate, but a majority also use phones for social networking, photos/video, and news.
- **Question to ask:** is your website mobile ready?

### 2.2 Three Mobile Design Options

1. **Separate mobile site.**
   Examples: `m.foxnews.com`, `foxnews.mobi`.
2. **Detect the device and swap CSS files.**
   Example: CNN serves one stylesheet to desktop and another to mobile phones.
3. **Responsive design.**

### 2.3 Responsive Design

Responsive design does **not** swap the CSS or the whole page. Instead, one page **scales and adapts to the viewing window**.

Typical building blocks (beyond the slides, for reference):

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

```css
img { max-width: 100%; height: auto; }

@media (max-width: 600px) {
  nav { display: none; }
}
```

### 2.4 CSS Frameworks

A **CSS framework** is a pre-built set of standardized components that lets you build dynamic, good-looking sites quickly.

Examples:

- Foundation: <http://foundation.zurb.com/>
- HTML KickStart: <http://www.99lime.com/elements/>
- HTML5 Boilerplate: <http://html5boilerplate.com>
- Bootstrap: <http://getbootstrap.com>

### 2.5 Bootstrap

- Originally created by team members at **Twitter**.
- One of the most popular front-end frameworks, with a massive user community.
- **Responsive design built in.**
- Free.

---

## Key Takeaways

- A form wraps **all** fields in one `<form>` with `action` and `method`.
- Use **`get`** for bookmarkable, non-sensitive data; **`post`** for sensitive data.
- Every `<input>` needs a **`name`** (to retrieve the value) and a **`type`**.
- Pair inputs with `<label for="...">` matching the input's `id`.
- Radio buttons share a `name`; checkboxes are independent.
- `<textarea>` and `<select>`/`<option>` cover multi-line text and drop-down choices.
- For mobile: separate site, device-specific CSS, or (preferred) **responsive design**. Frameworks like **Bootstrap** include it by default.

---

## Sources

- Gallagher, N. (Feb 2012). "About Normalize.css," NicholasGallagher.com.
- "Gestalt Principles: How Are Your Designs Perceived?" VanseoDesign.
- Levin, J. (Mar 2005). "Gestalt Principles and Web Design," UC San Diego.
- "Mobile Technology Fact Sheet," Pew Research Internet Project.
- "HTML Reference" and "HTML Forms and Input," W3Schools.
- Stephen Hendrix, ETSU Department of Computing.
- Original presentation by John Ramsey, East Tennessee State University, Department of Computing.
