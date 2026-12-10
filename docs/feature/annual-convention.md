# Annual Convention portal

The public portal is available at `/annual-convention`. Event year, edition, title, theme, dates, venue, background image and resource destinations are maintained in `config/convention.php`; update this content and clear or rebuild Laravel's configuration cache when preparing a future convention. This does not introduce a database or assume an event administration workflow.

The 2026 photowall and poster WebP files are in `public/images/annual-convention`. They were converted from the supplied PNG assets; the photowall was resized to 2400 × 1200 for the page, while the poster retains its 1920 × 1080 source dimensions. The poster resource's image path, alternative text and dimensions are configured together. Its preview opens the complete image and its download uses the same file. Replace these fields and the background path for a future convention.

The scientific program is available at `/annual-convention/scientific-program`, with links to the original full-resolution images in `public/images/annual-convention`. Replace the program images when updating the convention. The schedule is provided as images, so its detailed text is not accessible to screen readers; an accessible text version remains needed.

Evaluation and booth checker link to the existing PSA site. Registration verification and booth data remain on that site; the new portal does not collect PSA IDs. Confirm those destinations for each convention before publishing.

Future convention content, publication ownership, and any migration of the legacy verification and booth workflows require separate requirements and approval.
