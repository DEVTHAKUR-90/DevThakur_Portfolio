<div align="center">

<table align="center">
<tr>
<td>
<pre>
╔═════════════════════════════════════════════════════════════════════════════════════╗
║                                                                                     ║
║   ██████╗ ███████╗██╗   ██╗    ████████╗██╗  ██╗ █████╗ ██╗  ██╗██╗   ██╗██████╗    ║
║   ██╔══██╗██╔════╝██║   ██║    ╚══██╔══╝██║  ██║██╔══██╗██║ ██╔╝██║   ██║██╔══██╗   ║
║   ██║  ██║█████╗  ██║   ██║       ██║   ███████║███████║█████╔╝ ██║   ██║██████╔╝   ║
║   ██║  ██║██╔══╝  ╚██╗ ██╔╝       ██║   ██╔══██║██╔══██║██╔═██╗ ██║   ██║██╔══██╗   ║
║   ██████╔╝███████╗ ╚████╔╝        ██║   ██║  ██║██║  ██║██║  ██╗╚██████╔╝██║  ██║   ║
║   ╚═════╝ ╚══════╝  ╚═══╝         ╚═╝   ╚═╝  ╚═╝╚═╝  ╚═╝╚═╝  ╚═╝ ╚═════╝ ╚═╝  ╚═╝   ║
║                                                                                     ║
║              CYBERSECURITY  •  DATA ANALYTICS  •  SOFTWARE DEVELOPMENT              ║
║                                    devthakur.com                                    ║
║                                                                                     ║
╚═════════════════════════════════════════════════════════════════════════════════════╝
</pre>
</td>
</tr>
</table>

<p align="center">
<a href="https://devthakur.com/"><img src="https://img.shields.io/badge/Portfolio-2563EB?style=for-the-badge" alt="Portfolio"></a>
<a href="https://devthakur.com/projects"><img src="https://img.shields.io/badge/Projects-7C3AED?style=for-the-badge" alt="Projects"></a>
<a href="https://devthakur.com/experience"><img src="https://img.shields.io/badge/Experience-DB2777?style=for-the-badge" alt="Experience"></a>
<a href="https://devthakur.com/skills"><img src="https://img.shields.io/badge/Skills-EA580C?style=for-the-badge" alt="Skills"></a>
<a href="https://devthakur.com/cv"><img src="https://img.shields.io/badge/CV-16A34A?style=for-the-badge" alt="CV"></a>
<a href="https://devthakur.com/contact"><img src="https://img.shields.io/badge/Contact-0891B2?style=for-the-badge" alt="Contact"></a>
</p>
 
I’m Dev Thakur. I build software that helps people transfer files securely, spot exposed secrets and work with data. This portfolio brings together my projects, technical skills and work as a Data Analyst at Snara Vision Tech.
 
</div>


## Explore the site

- **Projects** — Search 12 projects by technology, name or feature. Combine search terms with a status filter, share the URL or open a project to read its features and visit its repository.
- **Experience** — The briefcase button opens a dedicated timeline. The CV page also shows the same work history in a dialog.
- **Skills** — Browse 37 skills across eight categories, including Kotlin at 75%. Progress bars animate as cards come into view.
- **CV and contact** — View or download the PDF, check my availability, visit my profiles or copy my public email address. If the browser blocks clipboard access, it selects the address for manual copying.
- **Navigation** — Switch between light and dark themes, navigate with the keyboard and dismiss menus or dialogs with Escape. The site follows reduced-motion preferences. Links, project filters and expandable details also work without JavaScript.

## Screenshots

[![Desktop homepage with portrait, introduction and five shortcuts](docs/screenshots/home.png)](docs/screenshots/home.png)

| Experience in dark mode | Programming languages |
| --- | --- |
| [![Data Analyst timeline at Snara Vision Tech](docs/screenshots/experience.png)](docs/screenshots/experience.png) | [![Programming languages including Kotlin](docs/screenshots/skills.png)](docs/screenshots/skills.png) |

[Mobile homepage](docs/screenshots/mobile.png) · [Filtered projects](docs/screenshots/projects.png)

## How it works

| Technology | Purpose |
| --- | --- |
| PHP 8.2+ | An explicit route table, page templates, shared components, content arrays and server-side project filtering |
| Semantic HTML and CSS | Responsive layouts, keyboard focus, native dialogs, dark mode and motion preferences |
| Vanilla JavaScript | Instant project filtering, animated controls, theme persistence and clipboard support |
| Local assets | Geist Mono, SVG icons, the WebP portrait and PDF |
| Apache or LiteSpeed | Clean URLs and file access rules through `.htaccess` |

The website reads its content from PHP files. It needs no database, writable content directory, package installer, API keys, environment file or frontend build. The theme choice is stored in the visitor’s browser when local storage is available.

## Repository layout

```text
devthakur-portfolio/
├── index.php                 Entry point and local development router
├── .htaccess                 Rewrites, file protection and caching
├── .gitignore                Keeps private files and generated output out of Git
├── assets/
│   ├── base.css              Typography, colors and common defaults
│   ├── components.css        Navigation and animated controls
│   ├── site.css              Page layouts and responsive rules
│   ├── motion.css            Theme, page and dialog transitions
│   ├── theme.js              Early theme selection
│   ├── main.js               Shared interactions
│   ├── projects.js           Search and status filters on Projects only
│   ├── fonts/                Geist Mono and its license
│   └── licenses/             Icon notices
├── data/                     Settings, content, metadata and SVG definitions
├── includes/                 Shared layout, navigation and components
├── pages/                    Six public pages and the 404 template
├── images/dev-pfp.webp       Portrait
├── cv.pdf                    Downloadable CV
├── favicon.ico               Browser icon
├── robots.txt                Crawler instructions
├── sitemap.xml               Public page URLs
├── docs/screenshots/         README previews, excluded from deployment
├── LICENSE
└── README.md
```

## Run locally

Install PHP 8.2 or newer with the command-line executable on your PATH. Git is optional if you have the source ZIP. Check your version with `php -v`.

1. Extract the GitHub source ZIP and open a terminal in the folder containing `index.php`. If you already have the PHP version on GitHub, you can instead clone [DEVTHAKUR-90/devthakur-portfolio](https://github.com/DEVTHAKUR-90/devthakur-portfolio) and open that folder.
2. Start the local server from that folder.

```sh
php -S 127.0.0.1:8787 index.php
```

3. Visit [127.0.0.1:8787](http://127.0.0.1:8787/) and try `/experience` and `/projects?q=python`. Stop the server with **Ctrl+C**.

Keep `index.php` at the end of the command. PHP’s local server ignores `.htaccess`, so the router handles page URLs and restricts which assets it serves. Use this server only for local development.

## Edit content by hand

Keep one local copy as your source of truth. Save as UTF-8, preserve the quotes, commas and brackets in each array, and use plain text for content. Escape an apostrophe inside a single-quoted PHP string with `\'`.

| To change | Edit | What to do |
| --- | --- | --- |
| Name or introduction | `pages/home.php` | Edit the heading, professional fields or introductory paragraph. Review the portrait alt text and metadata too. |
| Availability or profiles | `data/contact.php` | Set the badge text, email and profile links. Match the usernames to their URLs. Choose `available`, `limited` or `busy` for the tone. An empty badge string hides it. |
| Projects | `data/projects.php` | Copy one entire entry, including its trailing comma. Give it a distinct title and edit the description, stack, features and links. |
| Job history | `data/experience.php` | Edit the company, role, dates and responsibilities. Both Experience views use this file. |
| Skills | `data/skills.php` | Set an integer percentage from 0 to 100. Use an existing icon key or add a trusted SVG to `data/icons.php`. An optional `displayProficiency` replaces the visible percentage label. |
| CV or portrait | `cv.pdf`, `images/dev-pfp.webp` | Replace the corresponding file with the same filename and format. The PDF is maintained separately from the web pages. |
| Page titles and sharing text | `data/metadata.php` | Update the affected page’s title, description and social title. |
| Display options | `data/settings.php` | Toggle features using PHP booleans. Keep the production origin as `https://devthakur.com`. If it changes, update the sitemap, robots file, README and PDF links too. |

For projects, the supported statuses are `completed` and `in-progress`. Use `featured` to pin a project when `featuredFirst` is enabled. Use full HTTPS URLs for `githubUrl` and `liveUrl`. Leave optional values such as year or demo URL empty until you have them.

**Example update** — To change the availability badge, edit `data/contact.php`, run `php -l data/contact.php`, preview the homepage, then upload that file to `public_html/data/contact.php`. Keep the same relative path for every update. Upload all changed files together when a feature spans PHP, CSS and JavaScript.

## Deploy to Hostinger

1. Select **devthakur.com** in hPanel. Confirm the domain points to your hosting account, choose a supported PHP 8.2+ release, enable SSL and force HTTPS.
2. Download a private backup of the current site, including hidden files and any content stored separately. Reconcile changes that exist only on the server before switching versions.
3. In File Manager, open the domain’s `public_html`. For a full replacement, move the old portfolio files outside the public directory first. Preserve unrelated files and host-managed settings. Extract the **Hostinger deployment ZIP** directly into that directory.
4. Check that `public_html/index.php`, `public_html/.htaccess` and `public_html/data/.htaccess` exist. Enable hidden files in File Manager. Keep the folder structure intact. Normal permissions are **755 for folders and 644 for files**.
5. Delete the uploaded archive, clear any hosting cache and open the site in a private window. Check all six routes, the CV download, email copy and a direct refresh on `/experience`. A direct visit to `/data/settings.php` should return **403**.

To create a fresh deployment ZIP from a committed version, run this in the repository root. The command includes both hidden access files. It packages the current commit, so commit any changes first.

```sh
git archive --format=zip --output=../devthakur-hostinger.zip HEAD .htaccess LICENSE index.php assets data images includes pages cv.pdf favicon.ico robots.txt sitemap.xml
```

## Publishing and maintenance

The source repository is [DEVTHAKUR-90/devthakur-portfolio](https://github.com/DEVTHAKUR-90/devthakur-portfolio). GitHub stores the source. PHP runs on Hostinger. A Git push alone does not change the hosted website.

### Upload through the GitHub website

1. For a first upload, create an empty GitHub repository named `devthakur-portfolio`. Leave the README, license and .gitignore options unselected because all three files are included in the ZIP. Extract the GitHub ZIP into an empty folder and show hidden files in your file manager.
2. In the empty repository, click **uploading an existing file**. For subsequent uploads use **Add file → Upload files**. Drag **all the contents** of the extracted folder into the upload area in one selection. This puts `index.php` and `README.md` at the repository root.
3. Check the upload list for `.gitignore`, `.htaccess` and `data/.htaccess`. If your browser skips a hidden file, use **Add file → Create new file** to create its exact path with the text from the extracted copy, or use Git locally.
4. Review the files and commit the initial upload to `main`. Use a new branch for later changes that need review.

### Publish from a local clone

For an existing clone with the PHP files in place, work on a branch, check the staged changes and open a pull request.

```sh
git switch -c portfolio-update
git status --short
git add -A
git diff --cached --stat
git diff --cached --check
git commit -m "Update portfolio content and layout"
git push -u origin portfolio-update
```

Review the public contact details, CV, screenshots and all staged filenames before publishing. Keep local overrides, private records and backups outside the repository.

### Before and after each release

- Keep a dated backup outside `public_html` and Git. Record which Git commit is live.
- Run `php -l` on each changed PHP file. On macOS, Linux or Git Bash, check every PHP file with the command below.
- Preview desktop and mobile layouts. Test keyboard navigation, both themes, project filters, the CV and contact links.
- After uploading, clear the cache and refresh every changed page. To roll back, restore the complete previous backup, including its matching access rules and assets.

```sh
find . -name '*.php' -type f -exec php -l {} \;
```

## Troubleshooting

| Symptom | Check |
| --- | --- |
| PHP source appears as text | Take the site offline and confirm the PHP handler with the host before serving it again. |
| Home works but inner pages return 404 | Check the root `.htaccess`, URL rewriting and the location of `index.php`. Locally use the full router command above. |
| A page returns 500 after an edit | Run `php -l` on the changed file and check the private hosting error log. Restore the previous version if needed. |
| Old design or CV still appears | Verify the domain’s document root, purge the host’s cache and refresh in a private tab. |
| Copying email falls back to manual selection | Use HTTPS or localhost, then check browser clipboard permissions. |
| A skill shows a custom label | Check its `displayProficiency` field. Remove that optional field to display its percentage. |

## Contact and credits

[Email Dev](mailto:90dthakur@gmail.com) · [GitHub](https://github.com/DEVTHAKUR-90) · [LinkedIn](https://www.linkedin.com/in/dev-thakur90)

The source code is available under the [MIT License](LICENSE). See the [Geist Mono license](assets/fonts/OFL.txt) and [icon notices](assets/licenses/) for third-party assets. Replace personal details, the CV and portrait before adapting this portfolio for another person.
