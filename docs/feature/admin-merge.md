# Admin branch conflict resolution

The `feat/Admin` integration combines the administrator and event-publishing feature with the existing public-site structure and navigation.

## Decisions

- **Routes:** The homepage uses `HomeController` to load published events, then renders `pages.home`. Admin authentication, event management, and poster routes are retained.
- **Homepage:** The database-backed events section appears immediately after the cinematic hero. The former hardcoded event cards are not displayed; administrators must publish events to populate the section.
- **Header:** The public header retains the current navigation, hover behavior, and smaller corner radii. Public and admin pages share the same theme toggle and initializer.
- **Views:** Page layouts, navigation, shared theme components, and route-level admin pages follow the feature-oriented Blade directories. The obsolete root-level homepage and header copies are removed.
- **Admin styling:** Event cards, the dashboard panel, login panel, and poster frames use the smaller card corner radius used on the public site.

## Deployment

The homepage now queries the events table. Before deploying, configure the durable database and private poster storage, back up the target database, and apply the migrations as a controlled release step. See [featured events](featured-events.md) for production requirements and [admin](admin.md) for account provisioning.
