# Vivid Printz – Company Profile Website

## 1. Project Title

**Vivid Printz – Company Profile Website**

A responsive company profile website developed using Laravel MVC for a creative printing business.

---

## 2. Introduction

### What is a Company Profile Website?

A company profile website is a website that introduces a company, its services, background, and contact information to visitors. It provides customers with an easy way to learn about a business and the products or services it offers.

### Why Businesses Need One

Businesses need a company profile website to establish an online presence and provide important information to potential customers. It can also help businesses present their services in a professional and organized way.

### Purpose of the Project

The purpose of this project is to develop a responsive multi-page company profile website for **Vivid Printz**, a creative printing business. The project demonstrates the use of Laravel MVC, routing, controllers, Blade templates, reusable components, and responsive web design.

---

## 3. Objectives

The main objectives of this project are:

- To create a responsive company profile website using Laravel.
- To understand the Laravel MVC architecture.
- To create and manage Laravel routes.
- To use controllers to handle application requests.
- To create reusable Blade layouts and components.
- To develop multiple pages using Blade templates.
- To create a clean and professional website interface.
- To practice Git and GitHub version control.
- To organize the project using Laravel's recommended folder structure.
- To document the development process.

---

## 4. MVC Architecture

### What is MVC?

MVC stands for **Model-View-Controller**. It is a software architecture pattern that separates an application into different parts based on their responsibilities.

- **Model** – Handles data and database-related operations.
- **View** – Handles what the user sees on the website.
- **Controller** – Handles requests and connects the appropriate data or view.

### Why Laravel Uses MVC

Laravel uses MVC to keep the application organized and easier to maintain. Separating the application into models, views, and controllers makes it easier for developers to work on different parts of the system.

### Advantages of MVC

Some advantages of MVC are:

- Better organization of code.
- Separation of responsibilities.
- Easier maintenance.
- Reusable components.
- Easier debugging.
- Better project scalability.

### Laravel Request Flow

```text
Browser
   |
   v
Route (web.php)
   |
   v
CompanyController
   |
   v
Blade View
   |
   v
HTML Response
   |
   v
Browser
```

---

## 5. Laravel Routing

### What is Routing?

Routing determines which part of the application should respond when a user visits a specific URL.

For this project, routes are used to connect the website URLs to the appropriate controller methods.

The main pages are:

```text
/          → Home
/about     → About
/services  → Services
/contact   → Contact
```

### GET Requests

The website uses GET routes to display the different pages. A GET request is commonly used when retrieving and displaying information from a web application.

### Named Routes

Named routes allow pages to be referenced using route names instead of directly writing URLs.

For example:

```blade
<a href="{{ route('services') }}">
    Explore Our Services
</a>
```

This makes links easier to manage if the URL changes later.

### Route Definitions

The main application routes connect the website pages to the controller methods.

Example:

```php
Route::get('/', [CompanyController::class, 'home']);
Route::get('/about', [CompanyController::class, 'about']);
Route::get('/services', [CompanyController::class, 'services']);
Route::get('/contact', [CompanyController::class, 'contact']);
```

### Route Screenshot

_Add your screenshot of `routes/web.php` here._

```text
screenshots/routes.png
```

---

## 6. Controllers

### Purpose of Controllers

Controllers handle requests from users and determine which response should be returned.

In this project, the `CompanyController` is responsible for displaying the different pages of the Vivid Printz website.

### Controller Methods

The controller contains methods for the main pages:

```text
home()
about()
services()
contact()
```

Each method returns the corresponding Blade view.

Example:

```php
public function home()
{
    return view('pages.home');
}
```

### Benefits of Controllers

Using controllers helps keep the routing file organized and separates application logic from the views.

### Controller Screenshot

_Add your screenshot of `CompanyController.php` here._

```text
screenshots/company-controller.png
```

---

## 7. Blade Templating Engine

Blade is Laravel's templating engine. It allows developers to create reusable layouts and components while keeping the HTML organized.

### Blade Layout

The project uses a main layout:

```text
resources/views/layouts/app.blade.php
```

The layout contains shared elements such as:

- HTML structure
- Bootstrap CSS
- Bootstrap Icons
- Navigation
- Main content area
- Footer
- Bootstrap JavaScript

### @extends

The individual pages use `@extends` to use the main application layout.

Example:

```blade
@extends('layouts.app')
```

### @section

The `@section` directive is used to provide content for a section defined in the layout.

Example:

```blade
@section('title', 'About Us')
```

### @yield

The main layout uses `@yield` to display page-specific content.

Example:

```blade
@yield('content')
```

### @include

Reusable components such as the navigation bar and footer are included using `@include`.

Example:

```blade
@include('components.navbar')

@include('components.footer')
```

This prevents the same navigation and footer code from being duplicated on every page.

### Blade Structure

```text
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    │
    ├── components/
    │   ├── navbar.blade.php
    │   └── footer.blade.php
    │
    └── pages/
        ├── home.blade.php
        ├── about.blade.php
        ├── services.blade.php
        └── contact.blade.php
```

### Blade Screenshot

_Add your screenshot of `app.blade.php` here._

```text
screenshots/blade-layout.png
```

---

## 8. Laravel Folder Structure

The main folders used in this project are:

### app/

Contains the main application code, including controllers.

```text
app/Http/Controllers/
```

### routes/

Contains the application's route definitions.

```text
routes/web.php
```

### resources/

Contains the Blade views and other frontend resources.

```text
resources/views/
```

### public/

Contains publicly accessible files such as images.

```text
public/images/
```

### bootstrap/

Contains files related to Laravel's application bootstrapping process.

### config/

Contains the application's configuration files.

### Project Structure

```text
week03-company-profile/
│
├── app/
│   └── Http/
│       └── Controllers/
│           └── CompanyController.php
│
├── bootstrap/
│
├── config/
│
├── database/
│
├── public/
│   └── images/
│
├── resources/
│   └── views/
│       ├── layouts/
│       ├── components/
│       └── pages/
│
├── routes/
│   └── web.php
│
├── screenshots/
│
├── documentation/
│
├── README.md
└── artisan
```

---

## 9. Screenshots

The following screenshots document the completed project.

### Home Page

_Add Home page screenshot here._

```text
screenshots/home.png
```

### About Page

_Add About page screenshot here._

```text
screenshots/about.png
```

### Services Page

_Add Services page screenshot here._

```text
screenshots/services.png
```

### Contact Page

_Add Contact page screenshot here._

```text
screenshots/contact.png
```

### Navigation Bar

_Add navigation bar screenshot here._

```text
screenshots/navbar.png
```

### Footer

_Add footer screenshot here._

```text
screenshots/footer.png
```

### Laravel Routes

_Add routes screenshot here._

```text
screenshots/routes.png
```

### Company Controller

_Add controller screenshot here._

```text
screenshots/company-controller.png
```

### Blade Layout

_Add Blade layout screenshot here._

```text
screenshots/blade-layout.png
```

### VS Code Project

_Add VS Code project screenshot here._

```text
screenshots/vscode-project.png
```

### GitHub Repository

_Add GitHub repository screenshot here._

```text
screenshots/github-repository.png
```

---

## 10. Problems Encountered

### Problem 1 – GitHub Push Conflict

During the development process, a GitHub repository was initially created with a README file. This caused a conflict when pushing the Laravel project because the local repository and remote repository contained different README files.

### Problem 2 – Git Unmerged Files

Git showed an unmerged `README.md` file after attempting to pull changes from the remote repository.

### Problem 3 – Git Upstream Branch

Git initially reported that the local `main` branch did not have an upstream branch connected to the remote repository.

### Problem 4 – Website Layout Adjustments

Several adjustments were needed to make the Home, About, Services, and Contact pages fit properly on the screen while keeping the design consistent.

---

## 11. Solutions

### Solution 1 – GitHub Push Conflict

The repository was recreated without an initial README so that the Laravel project could be pushed without conflicting files.

### Solution 2 – Unmerged README

The Git repository was checked and the conflicting README was resolved before continuing with the project.

### Solution 3 – Upstream Branch

The local `main` branch was connected to the GitHub remote branch using the appropriate Git push command.

### Solution 4 – Website Layout

The CSS and Blade templates were adjusted to improve spacing, image sizes, section heights, and responsive behavior.

---

## 12. Reflection

Developing the Vivid Printz company profile website helped me understand how Laravel uses the MVC architecture to organize a web application. Before working on the project, I mainly viewed a website as pages containing HTML and CSS. Through this activity, I learned that Laravel separates different responsibilities so that the application is easier to organize and maintain. The routes determine which URL is being requested, the controller handles the request, and the Blade view displays the content to the user.

I also learned why separation of concerns is important when developing a website. Instead of putting everything in one file, Laravel allows the navigation, footer, page layouts, routes, controllers, and individual pages to be separated. This made the project easier to manage because changes could be made to one part without needing to duplicate the same code across every page. For example, the navigation bar and footer were created as reusable Blade components and included in the main layout.

Working with routes and controllers also gave me a better understanding of how a client request is processed. When a user visits a page such as `/about`, Laravel identifies the matching route and connects it to the appropriate controller method. The controller then returns the Blade view for that page, which is rendered as HTML and displayed in the browser. This helped me understand the relationship between the different parts of a Laravel application.

The project also improved my understanding of Blade templating. I learned how `@extends`, `@section`, `@yield`, and `@include` can be used to create reusable layouts. This is useful because websites often have common elements such as navigation bars and footers that should not be copied into every page.

Finally, I gained more experience using Git and GitHub to manage my project. Creating commits while developing provides a history of changes and makes it easier to track the development process. Overall, this project gave me a stronger foundation in Laravel MVC and showed me how the same architecture can be used to organize larger web applications with many pages and features.

---

## 13. References

Laravel. (n.d.). *Laravel documentation*.

PHP. (n.d.). *PHP documentation*.

MDN Web Docs. (n.d.). *Web development documentation*.

Bootstrap. (n.d.). *Bootstrap documentation*.
