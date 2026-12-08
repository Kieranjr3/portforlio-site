# Portfolio site

A responsive static portfolio for Sai Sai Oo Thar, built with HTML, CSS, and vanilla JavaScript. It highlights authorized red-team practice, backend development foundations, projects, and training.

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
- The Yangon clock uses the browser's `Asia/Yangon` time-zone data.
