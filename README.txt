BOOTCAMP THEME FOR SLiMS 9 BULIAN

FOLDER STRUCTURE
bootcamp/
  index_template.inc.php        entry point (header -> page -> footer)
  tinfo.inc.php                 theme options shown in System > Theme
  style.css                     stylesheet entry stored in the theme setting
  biblio_list_template.php      search result cards (list and grid)
  detail_template.php           record detail page
  news_template.php             news list item
  visitor_template.php          visitor counter (check-in kiosk)
  login_template.inc.php        wrapper for librarian login, forgot/new password and visitor pages
  custom_frontpage_record.inc.php  extra fields shown on result cards
  citation/                     citation styles (reuse the core implementation)
  parts/
    helpers.php                 bc_* helper functions and inline icons
    header.php                  <head>, navigation, language switcher and member menu
    search.php                  search box: search-by chips, advanced search, recent searches
    home.php                    home page sections
    results.php                 search results page (filters, sort, list/grid)
    page.php                    generic content pages (information, news, help, librarian, member ...)
    modals.php                  advanced search and share modals
    footer.php                  footer, chat launcher, scripts
  assets/
    css/bootcamp.css            design tokens and base layout
    css/bootcamp-components.css components for the complete OPAC feature set
    js/bootcamp.js              navigation, search, collections, readers

INSTALLATION
1. Copy the bootcamp folder into the SLiMS template directory.
2. Open the SLiMS administrator panel.
3. Open System > Theme and select bootcamp for the OPAC theme.
4. Save the setting and reload the OPAC page.

OPAC FEATURES COVERED
- Catalogue search with search-by chips (all, author, subject, ISBN/ISSN), advanced search and recent searches
- Browse by topic (call number classes), popular subjects, popular and newly arrived collections, top readers
- Result filters, sorting, list/grid view, pagination, keyword highlight
- Record detail: availability, attachments, related records, comments, bookmark, share, citation, MARC download
- Member area: login, profile, loans, bookmarks, title basket, add to basket from any list
- Library information, help, librarian, news pages and the visitor counter
- Language switcher, chat launcher (when enabled), responsive layout

THEME OPTIONS (System > Theme)
Download App URL, hero image, topic/news/collection/subject/top reader/contact sections,
contact description, map embed link, social links, footer text and visitor log voice.
Sections without content (for example contact when nothing is filled in) are not rendered.

NOTES
The Download App link is only shown when a Download App URL is configured.
The default hero photograph is served from Unsplash and needs an internet connection;
set another image URL in the theme options to change it.
The hero photograph is by Thought Catalog:
https://unsplash.com/photos/person-holding-pile-of-books-o0Qqw21-0NI
