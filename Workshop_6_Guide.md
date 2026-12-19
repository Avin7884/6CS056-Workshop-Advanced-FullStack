# Workshop 6: Tailwind CSS and responsive Blade views

## Goal

Style the Training Institute Management System using Tailwind CSS while retaining its Laravel routes, forms, authentication and JavaScript interactions. Work is on the `Workshop6` branch.

## What changed

- Tailwind CSS v4 and the Vite plugin were already configured in `package.json`, `vite.config.js` and `resources/css/app.css`. The shared layout now uses `@vite` to load the CSS and JavaScript entry points.
- The shared layout, navigation, footer and success alert use utility classes for a consistent background, spacing and colours. The navigation wraps on narrow screens and highlights the current section.
- Input and textarea components provide consistent labels, borders, focus states and validation messages. The course difficulty select follows the same styling.
- Course, student, login and registration forms use responsive white panels. Detail pages use responsive grids, and listing tables scroll horizontally on narrow screens. Buttons, links and error messages use consistent colours and spacing.
- The existing course-search script was restored because the working copy contained student-search code on the course page. Student search and pagination remain in the student page.

This project names the shared layout `resources/views/layouts/app.blade.php`, navigation and footer under `resources/views/partials`, and listing/detail pages `index.blade.php` and `show.blade.php`. These correspond to the differently named files in the workshop handout.

## Mobile-first utilities

An unprefixed utility applies at every width. A prefixed utility takes effect from its breakpoint upwards. For example, `grid-cols-1 sm:grid-cols-2` starts with one column and uses two on screens at least 640 pixels wide. `overflow-x-auto` lets a wide table scroll inside its panel instead of forcing the entire page wider. Focus, hover and disabled states help make controls easier to use.

## Run the project

From the project directory, with PHP, Composer, Node.js and npm installed:

```sh
composer install
npm install
php artisan migrate
npm run dev
```

In another terminal, run `php artisan serve`, then open the address it prints. Configure `.env` for your local database first. To build assets without the Vite development server, run `npm run build` instead of `npm run dev`. A Vite build or running development server is required for pages using `@vite`.

## Verify

Run `npm run build` and `php artisan test`. The completed run passed 11 tests and 62 assertions. In a browser, check the login and registration pages and, after signing in, the course and student lists, forms and detail pages at mobile, tablet and desktop widths. Try form validation, search, pagination and horizontal table scrolling.

## Screenshots

These screenshots show the built application at desktop and tablet widths:

![Desktop login page](screenshots/workshop6/desktop-login.png)

![Tablet registration page](screenshots/workshop6/tablet-register.png)

These images document the appearance of the authentication pages; they do not demonstrate form submissions or the authenticated pages. A mobile screenshot and checks of the course and student pages are still needed for the workshop's full responsive report.

## Git helper

`push-workshop.sh` pushes the currently checked-out branch to `origin` using the repository-specific credential helper. It only pushes commits; stage and commit intended files first. Run it with `./push-workshop.sh` from the repository. If no stored credential exists, it prompts for a GitHub username and personal access token.
