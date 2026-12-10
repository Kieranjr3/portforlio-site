# Portfolio site

A responsive, job-search portfolio for Sai Sai Oo Thar, built with HTML, CSS, and vanilla JavaScript. It presents cybersecurity and backend-development foundations, selected projects, education, and direct résumé and contact links across separate pages.

## Update the site

Each main section is a standalone page in the repository root:

- `index.html` — home page
- `about.html` — background and approach
- `skills.html` — technical toolkit
- `projects.html` — project write-ups
- `education.html` — education and training
- `contact.html` — contact details

Edit the relevant HTML file to update its copy. Shared styling lives in `assets/css/style.css`, and navigation/theme behavior lives in `assets/js/main.js`.

## Publish with GitHub Pages

1. Push this repository to GitHub. For GitHub Free, the repository must be public to use Pages.
2. Open the repository's **Settings → Pages**.
3. Under **Build and deployment**, choose **Deploy from a branch**.
4. Select branch `main` and folder `/(root)`, then click **Save**.
5. Wait for the Pages deployment to finish. GitHub will show the public URL in the Pages settings.

This static version uses an email link for contact. Clicking it opens the visitor's email app; messages are not stored by the site.

## Preview locally

From this folder, run:

```sh
python3 -m http.server 8000 --bind 127.0.0.1
```

Then open <http://127.0.0.1:8000>.

## Before publishing

- Review the CV, contact email, project descriptions, and links to make sure you want them public.
- Update the project links when you have repositories to share.
