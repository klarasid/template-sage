# Sage

A calm, responsive OPAC theme for **SLiMS 9 Bulian**. Sage completes the built-in OPAC features — catalogue search, member area, visitor counter and digital member card — in a soft green design system.

![Sage preview](preview.png)

## Features

- **Search** with search-by chips (all, author, subject, ISBN/ISSN), advanced search and recent searches
- **Browse** by topic (call number classes), popular subjects, popular and newly arrived collections, top readers
- **Results** with filters, sorting, list/grid view, pagination and keyword highlight
- **Record detail**: availability, attachments, related records, comments, bookmark, share, citation and MARC download
- **Member area**: login, profile, loans, bookmarks, title basket, add to basket from any list
- **Digital member card** sized like an ID card (85.6 × 54 mm) and ready to print
- **Information, help, librarian and news** pages, plus the visitor counter
- Language switcher, chat launcher (when chat is enabled), accessible navigation and a responsive layout from mobile to desktop

## Requirements

- SLiMS 9 Bulian
- The member card needs the small `membercard_template.php` hook in `lib/contents/member.inc.php`
  (a theme may ship its own card layout; otherwise the default card is used)

## Installation

1. Put the theme folder in the SLiMS template directory, for example:

   ```bash
   git clone https://github.com/klarasid/template-sage.git template/sage
   ```

2. Open the SLiMS administrator panel.
3. Go to **System > Theme** and select the theme for the OPAC.
4. Save, then reload the OPAC page.

## Theme options

Configurable from **System > Theme**:

| Option | Purpose |
| --- | --- |
| Download App URL | Shows the "Download App" menu only when filled |
| Hero image URL | Image on the home page (defaults to an Unsplash photo) |
| Browse by topic, latest news, popular collection, popular subjects, new collection, top reader | Show or hide each home section |
| Contact section, description, map embed link | Contact and map block; hidden when empty |
| Facebook, Twitter, YouTube, Instagram URL | Social icons in the footer |
| Footer about us | Text shown in the footer |
| Visitor log voice | Speak the check-in message on the visitor counter |

## Structure

```
index_template.inc.php          entry point (header -> page -> footer)
tinfo.inc.php                   theme options
biblio_list_template.php        result cards (list and grid)
detail_template.php             record detail
news_template.php               news list item
visitor_template.php            visitor counter
login_template.inc.php          wrapper for login, forgot/new password and visitor pages
membercard_template.php         digital member card
custom_frontpage_record.inc.php extra fields on result cards
citation/                       citation styles (reuse the core implementation)
parts/                          header, search, home, results, page, modals, footer, helpers
assets/css/                     design tokens and components
assets/js/                      navigation, search, collections, readers
```

## Notes

- The default hero photograph is served from Unsplash and needs an internet connection. Set another image URL in the theme options to change it.
  Photo by Thought Catalog: <https://unsplash.com/photos/person-holding-pile-of-books-o0Qqw21-0NI>
- The theme reuses core assets from `template/default/assets` (Bootstrap, Vue, jQuery, Font Awesome), so keep the default theme folder in place.
