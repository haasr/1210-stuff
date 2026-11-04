"""
Acme, Inc. -- Flask edition (forms lab)

This file is the CONTROLLER. A web server needs a program that decides what
to do when a request arrives. In Flask, each "route" below is a Python
function that:

    1. is attached to a URL with @app.route(...)
    2. looks at the request (which URL? GET or POST? what data came with it?)
    3. returns a response -- here, an HTML page built from a template

The templates (in the "templates" folder) are the VIEWS: the HTML that the
browser receives. The route functions never write HTML by hand; they just
pick a template and hand it some data.

Run it with:   python app.py      then open http://127.0.0.1:5000
"""
import inspect
from pathlib import Path
from urllib.parse import urlencode

from flask import Flask, render_template, request

app = Flask(__name__)

# The form lessons, in teaching order. The index page, the "Next lesson"
# buttons, and the navigation bar are all built from this one list.
LESSONS = [
    {"endpoint": "basics", "title": "Form Basics",
     "blurb": "The <form> tag, its action and method, labels, and the name attribute."},
    {"endpoint": "textbox", "title": "Textbox Attributes",
     "blurb": "value, placeholder, size, maxlength, required, autofocus, readonly and disabled."},
    {"endpoint": "passwords", "title": "Passwords: GET vs POST",
     "blurb": "The same form sent with GET and with POST. Where does the data go?"},
    {"endpoint": "choices", "title": "Checkboxes & Radio Buttons",
     "blurb": "Choice inputs, fieldset/legend, checked, and why labels matter."},
    {"endpoint": "lists", "title": "Selects & Textareas",
     "blurb": "Drop-down lists, scrolling lists, multiple selections, and multi-line text."},
    {"endpoint": "styling", "title": "Customizing Textboxes",
     "blurb": "Make inputs look the way you want with CSS: borders, focus, placeholder, validation."},
    {"endpoint": "contact", "title": "Putting It All Together",
     "blurb": "A complete, styled, mobile-friendly contact form."},
]
LESSON_ENDPOINTS = [lesson["endpoint"] for lesson in LESSONS]


def describe_submission():
    """Summarize what the browser sent so the page can show it in a modal.

    GET forms put their data in the URL (request.args).
    POST forms put their data in the request body (request.form).
    """
    source = request.form if request.method == "POST" else request.args
    pairs = list(source.items(multi=True))  # [(name, value), ...]

    # A name can appear more than once (e.g. several checked checkboxes
    # sharing one name), so collect all of its values together.
    fields = {}
    for name, value in pairs:
        fields.setdefault(name, []).append(value)

    return {
        "method": request.method,
        "url": request.url,
        "query_string": request.query_string.decode(),
        # What a POST body looks like on the wire (url-encoded name=value pairs)
        "body": urlencode(pairs) if request.method == "POST" else "",
        "fields": fields,
    }


@app.context_processor
def inject_template_helpers():
    """Variables that every template can use without being passed explicitly."""
    endpoint = request.endpoint
    helpers = {"lessons": LESSONS, "lesson_endpoints": LESSON_ENDPOINTS}

    if endpoint in LESSON_ENDPOINTS:
        i = LESSON_ENDPOINTS.index(endpoint)
        helpers.update(
            lesson=LESSONS[i],
            lesson_number=i + 1,
            prev_lesson=LESSONS[i - 1] if i > 0 else None,
            next_lesson=LESSONS[i + 1] if i + 1 < len(LESSONS) else None,
            # Show students the real source of the route that served this page
            controller_source=inspect.getsource(app.view_functions[endpoint]),
        )
    return helpers


# ---------------------------------------------------------------------------
# Regular pages (these just demonstrate template re-use)
# ---------------------------------------------------------------------------
@app.route("/")
def index():
    return render_template("index.html")


@app.route("/mission")
def mission():
    return render_template("mission.html")


@app.route("/products")
def products():
    return render_template("products.html")


@app.route("/history")
def history():
    return render_template("history.html")


# ---------------------------------------------------------------------------
# Forms lab
# ---------------------------------------------------------------------------
@app.route("/forms")
def forms_index():
    return render_template(
        "forms/index.html",
        describe_source=inspect.getsource(describe_submission),
    )


@app.route("/forms/basics")  # only GET is allowed (the default)
def basics():
    # A GET form puts its data in the URL: /forms/basics?fname=Ada&lname=...
    # Flask exposes it as request.args. No data yet? Then this is the first
    # visit, so there is nothing to report.
    received = describe_submission() if request.args else None
    return render_template("forms/basics.html", received=received)


@app.route("/forms/textbox")
def textbox():
    received = describe_submission() if request.args else None
    return render_template("forms/textbox.html", received=received)


@app.route("/forms/passwords", methods=["GET", "POST"])
def passwords():
    # This route answers BOTH methods. The page has two forms: one sends GET
    # (data in the URL), one sends POST (data in the request body).
    if request.method == "POST" or request.args:
        received = describe_submission()
    else:
        received = None
    return render_template("forms/passwords.html", received=received)


@app.route("/forms/choices")
def choices():
    received = describe_submission() if request.args else None
    return render_template("forms/choices.html", received=received)


@app.route("/forms/lists", methods=["GET", "POST"])
def lists():
    received = describe_submission() if request.method == "POST" else None
    return render_template("forms/lists.html", received=received)


@app.route("/forms/styling", methods=["GET", "POST"])
def styling():
    received = describe_submission() if request.method == "POST" else None
    # Show the real stylesheet this page uses, so the code on screen can never
    # drift out of sync with what is actually applied.
    css_path = Path(app.static_folder) / "css" / "styling-demo.css"
    return render_template(
        "forms/styling.html",
        received=received,
        demo_css=css_path.read_text(encoding="utf-8"),
    )


@app.route("/contact", methods=["GET", "POST"])
def contact():
    received = describe_submission() if request.method == "POST" else None
    return render_template("forms/contact.html", received=received)


if __name__ == "__main__":
    app.run(debug=True)
